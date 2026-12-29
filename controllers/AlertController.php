<?php

class AlertController
{
    private Alert $alerts;

    public function __construct(Alert $alerts)
    {
        $this->alerts = $alerts;
    }

    public function index(): void
    {
        requireRole(['Admin', 'Area Coordinator']);
        $user = $_SESSION['user'];
        $errors = [];
        $old = ['title' => '', 'category' => '', 'priority' => '', 'audience' => '', 'message' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'title' => trim($_POST['title'] ?? ''),
                'category' => trim($_POST['category'] ?? ''),
                'priority' => trim($_POST['priority'] ?? ''),
                'audience' => trim($_POST['audience'] ?? ''),
                'message' => trim($_POST['message'] ?? ''),
            ];
            $errors = $this->validate($old);

            if (!$errors) {
                // An admin alert goes to every division, a coordinator alert only to the own division
                $division = $user['role'] === 'Admin' ? '' : $user['division'];
                $this->alerts->create($user['id'], $division, $old);
                header('Location: index.php?action=alerts&success=created');
                exit;
            }
        }

        $alerts = $user['role'] === 'Admin' ? $this->alerts->all() : $this->alerts->fromSender($user['id']);
        require __DIR__ . '/../views/alerts/index.php';
    }

    public function revoke(): void
    {
        requireRole(['Admin', 'Area Coordinator']);
        requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $alert = $id ? $this->alerts->find($id) : null;

        if (!$alert || ($_SESSION['user']['role'] !== 'Admin' && $alert['sender_id'] !== $_SESSION['user']['id'])) {
            http_response_code(404);
            exit('Alert not found.');
        }

        $this->alerts->revoke($alert['id']);
        header('Location: index.php?action=alerts&success=revoked');
        exit;
    }

    // Notifications behind the bell, for every role
    public function forUserJson(): void
    {
        requireJsonRole(User::ROLES);
        sendJson($this->alerts->forUser($_SESSION['user']['role'], $_SESSION['user']['division']));
    }

    private function validate(array $data): array
    {
        $errors = [];

        if (strlen($data['title']) < 5 || strlen($data['title']) > 150) {
            $errors['title'] = 'Title must contain 5 to 150 characters.';
        }

        if (!in_array($data['category'], Alert::CATEGORIES)) {
            $errors['category'] = 'Select a category.';
        }

        if (!in_array($data['priority'], Alert::PRIORITIES)) {
            $errors['priority'] = 'Select a priority.';
        }

        if (!in_array($data['audience'], Alert::AUDIENCES)) {
            $errors['audience'] = 'Select an audience.';
        }

        if (strlen($data['message']) < 15 || strlen($data['message']) > 1000) {
            $errors['message'] = 'Message must contain 15 to 1000 characters.';
        }

        return $errors;
    }
}
