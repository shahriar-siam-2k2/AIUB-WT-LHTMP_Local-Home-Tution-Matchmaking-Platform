<?php

class Message
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // People this user shares a booking with
    public function contacts(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT DISTINCT u.id, u.full_name, u.role, u.area, u.picture FROM users u
             JOIN bookings b
             JOIN subjects s ON s.id = b.subject_id
             WHERE (b.student_id = :student_id AND u.id = s.tutor_id) OR (s.tutor_id = :tutor_id AND u.id = b.student_id)
             ORDER BY u.full_name'
        );
        $stmt->execute(['student_id' => $userId, 'tutor_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function between(int $userId, int $contactId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, sender_id, body, created_at FROM messages
             WHERE (sender_id = :me AND receiver_id = :contact) OR (sender_id = :contact2 AND receiver_id = :me2)
             ORDER BY id'
        );
        $stmt->execute(['me' => $userId, 'contact' => $contactId, 'contact2' => $contactId, 'me2' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(int $senderId, int $receiverId, string $body): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO messages (sender_id, receiver_id, body) VALUES (:sender_id, :receiver_id, :body)'
        );
        $stmt->execute(['sender_id' => $senderId, 'receiver_id' => $receiverId, 'body' => $body]);
        return (int) $this->db->lastInsertId();
    }
}
