<?php

class Progress
{
    public const ATTENDANCE = ['Present', 'Late', 'Absent'];

    private const SELECT = 'SELECT p.*, b.session_date, b.student_id, s.name AS subject, s.level, s.tutor_id, st.full_name AS student_name
        FROM progress_logs p
        JOIN bookings b ON b.id = p.booking_id
        JOIN subjects s ON s.id = b.subject_id
        JOIN users st ON st.id = b.student_id';

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function forTutor(int $tutorId): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE s.tutor_id = :tutor_id ORDER BY b.session_date DESC');
        $stmt->execute(['tutor_id' => $tutorId]);
        return $stmt->fetchAll();
    }

    public function forStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE b.student_id = :student_id ORDER BY b.session_date DESC');
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE p.id = :id');
        $stmt->execute(['id' => $id]);
        $log = $stmt->fetch();
        return $log ?: null;
    }

    public function create(int $bookingId, array $data): bool
    {
        $data['booking_id'] = $bookingId;
        $stmt = $this->db->prepare(
            'INSERT INTO progress_logs (booking_id, attendance, score, syllabus, notes)
             VALUES (:booking_id, :attendance, :score, :syllabus, :notes)'
        );
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE progress_logs SET attendance = :attendance, score = :score, syllabus = :syllabus, notes = :notes WHERE id = :id'
        );
        return $stmt->execute($data);
    }
}
