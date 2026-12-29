<?php

class DisputeController
{
    private Dispute $disputes;
    private User $users;

    public function __construct(Dispute $disputes, User $users)
    {
        $this->disputes = $disputes;
        $this->users = $users;
    }

    public function index(): void
    {
        requireRole(['Admin', 'Area Coordinator']);
        $status = trim($_GET['status'] ?? '');
        $priority = trim($_GET['priority'] ?? '');
        $disputes = $this->disputes->search($this->division(), $status, $priority);
        require __DIR__ . '/../views/disputes/index.php';
    }

    public function create(): void
    {
        requireRole(['Admin', 'Area Coordinator']);
        $people = $this->users->inDivision($this->division());
        $errors = [];
        $old = [
            'complainant_id' => '', 'respondent_id' => '', 'category' => '',
            'priority' => '', 'incident_date' => '', 'description' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'complainant_id' => trim($_POST['complainant_id'] ?? ''),
                'respondent_id' => trim($_POST['respondent_id'] ?? ''),
                'category' => trim($_POST['category'] ?? ''),
                'priority' => trim($_POST['priority'] ?? ''),
                'incident_date' => trim($_POST['incident_date'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];
            $errors = $this->validate($old, $people);

            if (!$errors) {
                $this->disputes->create($old);
                header('Location: index.php?action=disputes&success=created');
                exit;
            }
        }

        require __DIR__ . '/../views/disputes/create.php';
    }

    // Move a dispute to "Under Review" or "Escalated"
    public function updateStatus(): void
    {
        requireRole(['Area Coordinator']);
        requirePost();
        $dispute = $this->findOpen((int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT));
        $status = $_POST['status'] ?? '';

        if (!in_array($status, ['Under Review', 'Escalated'])) {
            http_response_code(400);
            exit('Invalid status.');
        }

        $this->disputes->updateStatus($dispute['id'], $status);
        header('Location: index.php?action=disputes&success=updated');
        exit;
    }

    // Final ruling of the admin or the coordinator
    public function resolve(): void
    {
        requireRole(['Admin', 'Area Coordinator']);
        $dispute = $this->findOpen((int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT));
        $errors = [];
        $old = ['verdict' => '', 'ruling_notes' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'verdict' => trim($_POST['verdict'] ?? ''),
                'ruling_notes' => trim($_POST['ruling_notes'] ?? ''),
            ];

            if (!in_array($old['verdict'], Dispute::VERDICTS)) {
                $errors['verdict'] = 'Select a verdict.';
            }

            if ($old['ruling_notes'] === '' || strlen($old['ruling_notes']) > 1000) {
                $errors['ruling_notes'] = 'Ruling notes are required (maximum 1000 characters).';
            }

            if (!$errors) {
                $this->disputes->resolve($dispute['id'], $old['verdict'], $old['ruling_notes']);
                header('Location: index.php?action=disputes&success=resolved');
                exit;
            }
        }

        require __DIR__ . '/../views/disputes/resolve.php';
    }

    // '%' matches every division for the admin
    private function division(): string
    {
        return $_SESSION['user']['role'] === 'Admin' ? '%' : $_SESSION['user']['division'];
    }

    private function findOpen(int $id): array
    {
        $dispute = $this->disputes->find($id);
        $division = $_SESSION['user']['division'];

        if (!$dispute || $dispute['status'] === 'Resolved') {
            http_response_code(404);
            exit('Open dispute not found.');
        }

        if (
            $_SESSION['user']['role'] === 'Area Coordinator'
            && $dispute['complainant_division'] !== $division && $dispute['respondent_division'] !== $division
        ) {
            http_response_code(403);
            exit('This dispute belongs to another division.');
        }

        return $dispute;
    }

    private function validate(array $data, array $people): array
    {
        $errors = [];
        $ids = [];

        foreach ($people as $person) {
            $ids[] = (string) $person['id'];
        }

        if (!in_array($data['complainant_id'], $ids)) {
            $errors['complainant_id'] = 'Select the complainant.';
        }

        if (!in_array($data['respondent_id'], $ids)) {
            $errors['respondent_id'] = 'Select the respondent.';
        } elseif ($data['respondent_id'] === $data['complainant_id']) {
            $errors['respondent_id'] = 'The respondent must be another person.';
        }

        if (!in_array($data['category'], Dispute::CATEGORIES)) {
            $errors['category'] = 'Select a category.';
        }

        if (!in_array($data['priority'], Dispute::PRIORITIES)) {
            $errors['priority'] = 'Select a priority.';
        }

        if (date('Y-m-d', strtotime($data['incident_date'])) !== $data['incident_date'] || $data['incident_date'] > date('Y-m-d')) {
            $errors['incident_date'] = 'Select the incident date (not in the future).';
        }

        if (strlen($data['description']) < 10 || strlen($data['description']) > 1000) {
            $errors['description'] = 'Description must contain 10 to 1000 characters.';
        }

        return $errors;
    }
}
