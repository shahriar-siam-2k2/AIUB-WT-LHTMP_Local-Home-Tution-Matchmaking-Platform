<?php

class SubjectController
{
    private Subject $subjects;

    public function __construct(Subject $subjects)
    {
        $this->subjects = $subjects;
    }

    // Tutor: manage subject offerings

    public function index(): void
    {
        requireRole(['Tutor']);
        $subjects = $this->subjects->forTutor($_SESSION['user']['id']);
        require __DIR__ . '/../views/subjects/index.php';
    }

    public function create(): void
    {
        requireRole(['Tutor']);
        $errors = [];
        $old = ['name' => '', 'level' => '', 'curriculum' => '', 'fee' => '', 'mode' => '', 'description' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = $this->validate($old);

            if (!$errors) {
                $this->subjects->create($_SESSION['user']['id'], $old);
                header('Location: index.php?action=subjects&success=created');
                exit;
            }
        }

        require __DIR__ . '/../views/subjects/create.php';
    }

    public function edit(): void
    {
        requireRole(['Tutor']);
        $subject = $this->findOwn((int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT));
        $errors = [];
        $old = $subject;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = $this->validate($old);

            if (!$errors) {
                $this->subjects->update($subject['id'], $old);
                header('Location: index.php?action=subjects&success=updated');
                exit;
            }
        }

        require __DIR__ . '/../views/subjects/edit.php';
    }

    public function delete(): void
    {
        requireRole(['Tutor']);
        requirePost();
        $subject = $this->findOwn((int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT));

        if ($this->subjects->isBooked($subject['id'])) {
            header('Location: index.php?action=subjects&error=booked');
            exit;
        }

        $this->subjects->delete($subject['id']);
        header('Location: index.php?action=subjects&success=deleted');
        exit;
    }

    // Coordinator: approve the offerings of the own division

    public function approvals(): void
    {
        requireRole(['Area Coordinator']);
        $subjects = $this->subjects->inDivision($_SESSION['user']['division']);
        require __DIR__ . '/../views/subjects/approvals.php';
    }

    public function updateApproval(): void
    {
        requireRole(['Area Coordinator']);
        requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        $subject = $id ? $this->subjects->find($id) : null;

        if (!$subject || $subject['division'] !== $_SESSION['user']['division']) {
            http_response_code(404);
            exit('Subject not found.');
        }

        if (!in_array($status, ['Approved', 'Revision Needed'])) {
            http_response_code(400);
            exit('Invalid status.');
        }

        $this->subjects->updateStatus($subject['id'], $status);
        header('Location: index.php?action=approve_subjects&success=' . ($status === 'Approved' ? 'approved' : 'revision'));
        exit;
    }

    // A tutor can only open the own offerings
    private function findOwn(int $id): array
    {
        $subject = $this->subjects->find($id);

        if (!$subject || $subject['tutor_id'] !== $_SESSION['user']['id']) {
            http_response_code(404);
            exit('Subject not found.');
        }

        return $subject;
    }

    private function cleanInput(): array
    {
        return [
            'name' => trim($_POST['name'] ?? ''),
            'level' => trim($_POST['level'] ?? ''),
            'curriculum' => trim($_POST['curriculum'] ?? ''),
            'fee' => trim($_POST['fee'] ?? ''),
            'mode' => trim($_POST['mode'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['name'] === '' || strlen($data['name']) > 100) {
            $errors['name'] = 'Subject name is required (maximum 100 characters).';
        }

        if (!in_array($data['level'], Subject::LEVELS)) {
            $errors['level'] = 'Select target class.';
        }

        if (!in_array($data['curriculum'], Subject::CURRICULUMS)) {
            $errors['curriculum'] = 'Select curriculum.';
        }

        if (filter_var($data['fee'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => 25000]]) === false) {
            $errors['fee'] = 'Tuition fee must be from 1000 to 25000 tk / month.';
        }

        if (!in_array($data['mode'], Subject::MODES)) {
            $errors['mode'] = 'Select teaching mode.';
        }

        if (strlen($data['description']) > 500) {
            $errors['description'] = 'Maximum 500 characters.';
        }

        return $errors;
    }
}
