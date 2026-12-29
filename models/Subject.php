<?php

class Subject
{
    public const LEVELS = ['Class 6-8', 'Class 9-10 (SSC)', 'Class 11-12 (HSC)', 'O-Level', 'A-Level', 'University Admission'];
    public const CURRICULUMS = ['Bangla Medium', 'English Version', 'English Medium', 'Both Bangla & English'];
    public const MODES = ['Home & Online', 'Home Tuition Only', 'Online Only'];
    public const FILTERS = ['Mathematics', 'Physics', 'Chemistry', 'Biology', 'English', 'ICT'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function forTutor(int $tutorId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM subjects WHERE tutor_id = :tutor_id ORDER BY id DESC');
        $stmt->execute(['tutor_id' => $tutorId]);
        return $stmt->fetchAll();
    }

    // Subject offerings of one division, for the coordinator to approve
    public function inDivision(string $division): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, u.full_name, u.area, u.detailed_grade FROM subjects s
             JOIN users u ON u.id = s.tutor_id
             WHERE u.division = :division
             ORDER BY s.id DESC'
        );
        $stmt->execute(['division' => $division]);
        return $stmt->fetchAll();
    }

    // Approved offerings of active tutors, for the student search
    public function search(string $q, string $subject, int $minFee, int $maxFee): array
    {
        $stmt = $this->db->prepare(
            "SELECT s.id, s.tutor_id, s.name, s.level, s.fee, s.mode, u.full_name, u.detailed_grade, u.division, u.area, u.picture
             FROM subjects s
             JOIN users u ON u.id = s.tutor_id
             WHERE s.status = 'Approved' AND u.status = 'Active'
             AND (s.name LIKE :name OR u.full_name LIKE :tutor OR u.area LIKE :area OR u.division LIKE :division)
             AND s.name LIKE :subject AND s.fee >= :min_fee AND s.fee <= :max_fee
             ORDER BY s.id"
        );
        $stmt->execute([
            'name' => '%' . $q . '%',
            'tutor' => '%' . $q . '%',
            'area' => '%' . $q . '%',
            'division' => '%' . $q . '%',
            'subject' => '%' . $subject . '%',
            'min_fee' => $minFee,
            'max_fee' => $maxFee,
        ]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, u.full_name, u.division, u.status AS tutor_status FROM subjects s
             JOIN users u ON u.id = s.tutor_id
             WHERE s.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $subject = $stmt->fetch();
        return $subject ?: null;
    }

    public function create(int $tutorId, array $data): bool
    {
        $data['tutor_id'] = $tutorId;
        $stmt = $this->db->prepare(
            'INSERT INTO subjects (tutor_id, name, level, curriculum, fee, mode, description)
             VALUES (:tutor_id, :name, :level, :curriculum, :fee, :mode, :description)'
        );
        return $stmt->execute($data);
    }

    // An edited offering goes back to the coordinator for approval
    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            "UPDATE subjects SET name = :name, level = :level, curriculum = :curriculum, fee = :fee, mode = :mode,
             description = :description, status = 'Pending' WHERE id = :id"
        );
        return $stmt->execute($data);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE subjects SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function isBooked(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM bookings WHERE subject_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM subjects WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
