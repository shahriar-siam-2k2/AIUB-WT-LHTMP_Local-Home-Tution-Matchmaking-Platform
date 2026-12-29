<?php

class MessageController
{
    private Message $messages;

    public function __construct(Message $messages)
    {
        $this->messages = $messages;
    }

    public function index(): void
    {
        requireRole(['Student', 'Tutor']);
        $contacts = $this->messages->contacts($_SESSION['user']['id']);
        $contact = $this->findContact($contacts, (int) ($_GET['user_id'] ?? 0));

        // Open the first conversation by default
        if (!$contact && $contacts) {
            $contact = $contacts[0];
        }

        require __DIR__ . '/../views/messages/index.php';
    }

    // GET returns the conversation, POST saves a new message
    public function messagesJson(): void
    {
        requireJsonRole(['Student', 'Tutor']);
        $userId = $_SESSION['user']['id'];
        $contacts = $this->messages->contacts($userId);

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $contact = $this->findContact($contacts, (int) ($_GET['user_id'] ?? 0));

            if (!$contact) {
                sendJson(['error' => 'Contact not found.'], 404);
            }

            $list = [];
            foreach ($this->messages->between($userId, $contact['id']) as $message) {
                $list[] = [
                    'body' => $message['body'],
                    'mine' => $message['sender_id'] === $userId,
                    'time' => date('d M Y, h:i A', strtotime($message['created_at'])),
                ];
            }
            sendJson($list);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            checkCsrf($data['csrf'] ?? '');
            $contact = $this->findContact($contacts, (int) ($data['user_id'] ?? 0));
            $body = trim($data['body'] ?? '');

            if (!$contact) {
                sendJson(['error' => 'Contact not found.'], 404);
            }

            if ($body === '' || strlen($body) > 1000) {
                sendJson(['error' => 'Message must contain 1 to 1000 characters.'], 400);
            }

            sendJson(['id' => $this->messages->create($userId, $contact['id'], $body)], 201);
        }

        sendJson(['error' => 'Method not allowed.'], 405);
    }

    private function findContact(array $contacts, int $id): ?array
    {
        foreach ($contacts as $contact) {
            if ($contact['id'] === $id) {
                return $contact;
            }
        }

        return null;
    }
}
