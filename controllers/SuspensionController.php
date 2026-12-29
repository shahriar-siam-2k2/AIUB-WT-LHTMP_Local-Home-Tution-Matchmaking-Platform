<?php

class SuspensionController
{
    private Suspension $suspensions;
    private User $users;

    public function __construct(Suspension $suspensions, User $users)
    {
        $this->suspensions = $suspensions;
        $this->users = $users;
    }

    public function index(): void
    {
        requireRole(['Area Coordinator']);
        $division = $_SESSION['user']['division'];
        $people = $this->users->inDivision($division);
        $errors = [];
        $old = ['user_id' => '', 'violation' => '', 'description' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'user_id' => trim($_POST['user_id'] ?? ''),
                'violation' => trim($_POST['violation'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];
            $errors = $this->validate($old, $people);

            if (!$errors) {
                $this->suspensions->create((int) $old['user_id'], $old);
                $this->users->updateStatus((int) $old['user_id'], 'Suspended');
                header('Location: index.php?action=suspensions&success=suspended');
                exit;
            }
        }

        $history = $this->suspensions->inDivision($division);
        require __DIR__ . '/../views/suspensions/index.php';
    }

    public function reinstate(): void
    {
        requireRole(['Area Coordinator']);
        requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $user = $id ? $this->users->find($id) : null;

        if (
            !$user || $user['status'] !== 'Suspended' || $user['division'] !== $_SESSION['user']['division']
            || !in_array($user['role'], ['Tutor', 'Student'])
        ) {
            http_response_code(404);
            exit('Suspended user not found.');
        }

        $this->suspensions->reinstate($user['id']);
        $this->users->updateStatus($user['id'], 'Active');
        header('Location: index.php?action=suspensions&success=reinstated');
        exit;
    }

    private function validate(array $data, array $people): array
    {
        $errors = [];
        $allowed = false;

        foreach ($people as $person) {
            if ((string) $person['id'] === $data['user_id'] && $person['status'] === 'Active') {
                $allowed = true;
            }
        }

        if (!$allowed) {
            $errors['user_id'] = 'Select an active user.';
        }

        if (!in_array($data['violation'], Suspension::VIOLATIONS)) {
            $errors['violation'] = 'Select a violation.';
        }

        if ($data['description'] === '' || strlen($data['description']) > 500) {
            $errors['description'] = 'Description is required (maximum 500 characters).';
        }

        return $errors;
    }
}
