<?php

class Material
{
    public const SUBJECTS = ['General Mathematics', 'Higher Mathematics', 'Physics', 'Chemistry', 'Biology', 'English', 'ICT'];
    public const GRADES = ['Class 9-10 (SSC)', 'Class 11-12 (HSC)', 'Admission Test'];
    public const TYPES = ['Lecture Notes', 'Practice Worksheet', 'Formula Sheet', 'Past Exam Papers'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function forTutor(int $tutorId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM materials WHERE tutor_id = :tutor_id ORDER BY id DESC');
        $stmt->execute(['tutor_id' => $tutorId]);
        return $stmt->fetchAll();
    }

    public function search(string $q, string $subject): array
    {
        $stmt = $this->db->prepare(
            'SELECT m.id, m.title, m.subject, m.grade, m.type, m.file_size, m.created_at, u.full_name FROM materials m
             JOIN users u ON u.id = m.tutor_id
             WHERE (m.title LIKE :title OR u.full_name LIKE :tutor) AND m.subject LIKE :subject
             ORDER BY m.id DESC'
        );
        $stmt->execute([
            'title' => '%' . $q . '%',
            'tutor' => '%' . $q . '%',
            'subject' => $subject === '' ? '%' : $subject,
        ]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM materials WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $material = $stmt->fetch();
        return $material ?: null;
    }

    public function create(int $tutorId, array $data): bool
    {
        $data['tutor_id'] = $tutorId;
        $stmt = $this->db->prepare(
            'INSERT INTO materials (tutor_id, title, subject, grade, type, notes, file_name, file_size)
             VALUES (:tutor_id, :title, :subject, :grade, :type, :notes, :file_name, :file_size)'
        );
        return $stmt->execute($data);
    }

    public function addDownload(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE materials SET downloads = downloads + 1 WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM materials WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
