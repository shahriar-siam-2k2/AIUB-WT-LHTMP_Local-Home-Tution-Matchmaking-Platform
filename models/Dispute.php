<?php

class Dispute
{
    public const CATEGORIES = ['Payment Issue', 'Schedule Conflict', 'Tutor Conduct', 'Student Conduct', 'Teaching Quality', 'Other'];
    public const PRIORITIES = ['Low', 'Medium', 'High', 'Urgent'];
    public const STATUSES = ['Open', 'Under Review', 'Escalated', 'Resolved'];
    public const VERDICTS = ['Full Refund', 'Release Payout', 'Split 50/50', 'Formal Warning', 'Suspend Account', 'No Action'];

    private const SELECT = 'SELECT d.*, c.full_name AS complainant_name, r.full_name AS respondent_name,
        c.division AS complainant_division, r.division AS respondent_division
        FROM disputes d
        JOIN users c ON c.id = d.complainant_id
        JOIN users r ON r.id = d.respondent_id';

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // The admin sees every division ('%'), a coordinator only their own
    public function search(string $division, string $status, string $priority): array
    {
        $stmt = $this->db->prepare(
            self::SELECT . ' WHERE (c.division LIKE :complainant OR r.division LIKE :respondent)
            AND d.status LIKE :status AND d.priority LIKE :priority ORDER BY d.id DESC'
        );
        $stmt->execute([
            'complainant' => $division,
            'respondent' => $division,
            'status' => $status === '' ? '%' : $status,
            'priority' => $priority === '' ? '%' : $priority,
        ]);
        return $stmt->fetchAll();
    }

    public function countOpen(): int
    {
        return $this->db->query("SELECT COUNT(*) FROM disputes WHERE status <> 'Resolved'")->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE d.id = :id');
        $stmt->execute(['id' => $id]);
        $dispute = $stmt->fetch();
        return $dispute ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO disputes (complainant_id, respondent_id, category, priority, incident_date, description)
             VALUES (:complainant_id, :respondent_id, :category, :priority, :incident_date, :description)'
        );
        return $stmt->execute($data);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE disputes SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function resolve(int $id, string $verdict, string $notes): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE disputes SET status = 'Resolved', verdict = :verdict, ruling_notes = :notes WHERE id = :id"
        );
        return $stmt->execute(['verdict' => $verdict, 'notes' => $notes, 'id' => $id]);
    }
}
