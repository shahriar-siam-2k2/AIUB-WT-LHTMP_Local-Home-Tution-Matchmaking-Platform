<?php

class Alert
{
    public const CATEGORIES = ['Global', 'Academic', 'Finance', 'Policy'];
    public const PRIORITIES = ['Normal', 'Important', 'Urgent'];
    public const AUDIENCES = ['All Users', 'Student', 'Tutor', 'Area Coordinator'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT a.*, u.full_name FROM alerts a JOIN users u ON u.id = a.sender_id ORDER BY a.id DESC'
        )->fetchAll();
    }

    public function fromSender(int $senderId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.full_name FROM alerts a JOIN users u ON u.id = a.sender_id
             WHERE a.sender_id = :sender_id ORDER BY a.id DESC'
        );
        $stmt->execute(['sender_id' => $senderId]);
        return $stmt->fetchAll();
    }

    // Active alerts for the bell. An empty division means every division.
    public function forUser(string $role, string $division): array
    {
        $stmt = $this->db->prepare(
            "SELECT title, message, priority, created_at FROM alerts
             WHERE status = 'Active' AND (audience = 'All Users' OR audience = :role)
             AND (division = '' OR division = :division)
             ORDER BY id DESC LIMIT 10"
        );
        $stmt->execute(['role' => $role, 'division' => $division]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM alerts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $alert = $stmt->fetch();
        return $alert ?: null;
    }

    public function create(int $senderId, string $division, array $data): bool
    {
        $data['sender_id'] = $senderId;
        $data['division'] = $division;
        $stmt = $this->db->prepare(
            'INSERT INTO alerts (sender_id, title, category, priority, audience, division, message)
             VALUES (:sender_id, :title, :category, :priority, :audience, :division, :message)'
        );
        return $stmt->execute($data);
    }

    public function revoke(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE alerts SET status = 'Revoked' WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
