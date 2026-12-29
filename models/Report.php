<?php

class Report
{
    public const SEVERITIES = ['Low', 'Medium', 'High'];
    public const STATUSES = ['Pending', 'Removed', 'Dismissed'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function search(string $q, string $severity, string $status): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, r.title, r.comments, r.rating, u.full_name AS reporter_name, st.full_name AS author_name FROM reports p
             JOIN reviews r ON r.id = p.review_id
             JOIN users u ON u.id = p.reporter_id
             JOIN bookings b ON b.id = r.booking_id
             JOIN users st ON st.id = b.student_id
             WHERE (r.title LIKE :title OR u.full_name LIKE :reporter)
             AND p.severity LIKE :severity AND p.status LIKE :status
             ORDER BY p.id DESC'
        );
        $stmt->execute([
            'title' => '%' . $q . '%',
            'reporter' => '%' . $q . '%',
            'severity' => $severity === '' ? '%' : $severity,
            'status' => $status === '' ? '%' : $status,
        ]);
        return $stmt->fetchAll();
    }

    public function countPending(): int
    {
        return $this->db->query("SELECT COUNT(*) FROM reports WHERE status = 'Pending'")->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM reports WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $report = $stmt->fetch();
        return $report ?: null;
    }

    public function create(int $reviewId, int $reporterId, array $data): bool
    {
        $data['review_id'] = $reviewId;
        $data['reporter_id'] = $reporterId;
        $stmt = $this->db->prepare(
            'INSERT INTO reports (review_id, reporter_id, reason, severity) VALUES (:review_id, :reporter_id, :reason, :severity)'
        );
        return $stmt->execute($data);
    }

    public function close(int $id, string $status, string $note): bool
    {
        $stmt = $this->db->prepare('UPDATE reports SET status = :status, moderator_note = :note WHERE id = :id');
        return $stmt->execute(['status' => $status, 'note' => $note, 'id' => $id]);
    }
}
