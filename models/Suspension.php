<?php

class Suspension
{
    public const VIOLATIONS = ['Repeated No-Show', 'Abusive Behaviour', 'Fake Information', 'Payment Fraud', 'Other'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function inDivision(string $division): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, u.full_name, u.role FROM suspensions s
             JOIN users u ON u.id = s.user_id
             WHERE u.division = :division
             ORDER BY s.id DESC'
        );
        $stmt->execute(['division' => $division]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO suspensions (user_id, violation, description) VALUES (:user_id, :violation, :description)'
        );
        return $stmt->execute([
            'user_id' => $userId,
            'violation' => $data['violation'],
            'description' => $data['description'],
        ]);
    }

    public function reinstate(int $userId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE suspensions SET reinstated_at = NOW() WHERE user_id = :user_id AND reinstated_at IS NULL'
        );
        return $stmt->execute(['user_id' => $userId]);
    }
}
