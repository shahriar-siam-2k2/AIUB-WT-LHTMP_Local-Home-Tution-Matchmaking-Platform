<?php

class Payout
{
    public const METHODS = ['bKash', 'Nagad', 'Rocket', 'UCB'];
    public const MINIMUM = 1000;

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT p.*, u.full_name FROM payouts p JOIN users u ON u.id = p.tutor_id ORDER BY p.id DESC'
        )->fetchAll();
    }

    public function forTutor(int $tutorId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM payouts WHERE tutor_id = :tutor_id ORDER BY id DESC');
        $stmt->execute(['tutor_id' => $tutorId]);
        return $stmt->fetchAll();
    }

    // Money already withdrawn or waiting to be withdrawn
    public function requestedTotal(int $tutorId): int
    {
        $stmt = $this->db->prepare(
            "SELECT SUM(amount) FROM payouts WHERE tutor_id = :tutor_id AND status <> 'Rejected'"
        );
        $stmt->execute(['tutor_id' => $tutorId]);
        return (int) $stmt->fetchColumn();
    }

    public function create(int $tutorId, array $data): bool
    {
        $data['tutor_id'] = $tutorId;
        $stmt = $this->db->prepare(
            'INSERT INTO payouts (tutor_id, amount, method, account_number, account_name, note)
             VALUES (:tutor_id, :amount, :method, :account_number, :account_name, :note)'
        );
        return $stmt->execute($data);
    }

    // Only a payout that is still pending can change
    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE payouts SET status = :status WHERE id = :id AND status = 'Pending'");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function disburseAll(): bool
    {
        $stmt = $this->db->prepare("UPDATE payouts SET status = 'Disbursed' WHERE status = 'Pending'");
        return $stmt->execute();
    }
}
