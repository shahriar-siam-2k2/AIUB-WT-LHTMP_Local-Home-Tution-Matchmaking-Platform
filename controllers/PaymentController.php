<?php

class PaymentController
{
    private Payment $payments;
    private Payout $payouts;

    public function __construct(Payment $payments, Payout $payouts)
    {
        $this->payments = $payments;
        $this->payouts = $payouts;
    }

    // Admin: payment gateway

    public function index(): void
    {
        requireRole(['Admin']);
        $q = trim($_GET['q'] ?? '');
        $method = trim($_GET['method'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $completed = $this->payments->sum('%', 'Completed');
        $pending = $this->payments->sum('%', 'Pending');
        $refunded = $this->payments->sum('%', 'Refunded');
        $payments = $this->payments->search($q, $method, $status);
        $payouts = $this->payouts->all();
        $gateways = [];

        foreach (Payment::METHODS as $name) {
            $gateways[$name] = $this->payments->sum('%', 'Completed', $name)['amount'];
        }

        require __DIR__ . '/../views/payments/index.php';
    }

    public function updateStatus(): void
    {
        requireRole(['Admin']);
        requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        $payment = $id ? $this->payments->find($id) : null;

        if (!$payment) {
            http_response_code(404);
            exit('Payment not found.');
        }

        // Pending -> Completed -> Refunded
        if (
            ($status === 'Completed' && $payment['status'] === 'Pending')
            || ($status === 'Refunded' && $payment['status'] === 'Completed')
        ) {
            $this->payments->updateStatus($payment['id'], $status);
            header('Location: index.php?action=payments&success=' . strtolower($status));
            exit;
        }

        header('Location: index.php?action=payments&error=status');
        exit;
    }

    public function updatePayout(): void
    {
        requireRole(['Admin']);
        requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';

        if (!$id || !in_array($status, ['Disbursed', 'Rejected'])) {
            http_response_code(400);
            exit('Invalid payout request.');
        }

        $this->payouts->updateStatus($id, $status);
        header('Location: index.php?action=payments&success=' . strtolower($status));
        exit;
    }

    public function disburseAll(): void
    {
        requireRole(['Admin']);
        requirePost();
        $this->payouts->disburseAll();
        header('Location: index.php?action=payments&success=disbursed');
        exit;
    }

    // Tutor: earnings and payout request

    public function earnings(): void
    {
        requireRole(['Tutor']);
        $tutorId = $_SESSION['user']['id'];
        $completed = $this->payments->sum((string) $tutorId, 'Completed');
        $pending = $this->payments->sum((string) $tutorId, 'Pending');
        $available = $completed['amount'] - $completed['commission'] - $this->payouts->requestedTotal($tutorId);
        $errors = [];
        $old = [
            'amount' => '',
            'method' => '',
            'account_number' => $_SESSION['user']['phone'],
            'account_name' => $_SESSION['user']['full_name'],
            'note' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'amount' => trim($_POST['amount'] ?? ''),
                'method' => trim($_POST['method'] ?? ''),
                'account_number' => trim($_POST['account_number'] ?? ''),
                'account_name' => trim($_POST['account_name'] ?? ''),
                'note' => trim($_POST['note'] ?? ''),
            ];
            $errors = $this->validate($old, $available);

            if (!$errors) {
                $this->payouts->create($tutorId, $old);
                header('Location: index.php?action=earnings&success=requested');
                exit;
            }
        }

        $months = $this->payments->months((string) $tutorId);
        $payouts = $this->payouts->forTutor($tutorId);
        require __DIR__ . '/../views/payments/earnings.php';
    }

    private function validate(array $data, int $available): array
    {
        $errors = [];

        if (filter_var($data['amount'], FILTER_VALIDATE_INT) === false || $data['amount'] < Payout::MINIMUM) {
            $errors['amount'] = 'Minimum payout amount is ' . Payout::MINIMUM . ' taka.';
        } elseif ($data['amount'] > $available) {
            $errors['amount'] = 'You can withdraw at most ' . $available . ' taka.';
        }

        if (!in_array($data['method'], Payout::METHODS)) {
            $errors['method'] = 'Please select payout method.';
        }

        if (!preg_match('/^[0-9]{11,20}$/', $data['account_number'])) {
            $errors['account_number'] = 'Account number must be 11 to 20 digits.';
        }

        if ($data['account_name'] === '' || strlen($data['account_name']) > 100) {
            $errors['account_name'] = 'Account holder name is required (maximum 100 characters).';
        }

        if (strlen($data['note']) > 200) {
            $errors['note'] = 'Maximum 200 characters.';
        }

        return $errors;
    }
}
