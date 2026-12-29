<?php

class Review
{
    public const RATINGS = [5 => 'Excellent', 4 => 'Very Good', 3 => 'Good', 2 => 'Fair', 1 => 'Poor'];

    // One review with its session, student and tutor
    private const SELECT = 'SELECT r.*, b.student_id, b.session_date, s.name AS subject, s.tutor_id,
        st.full_name AS student_name, st.grade AS student_grade, t.full_name AS tutor_name
        FROM reviews r
        JOIN bookings b ON b.id = r.booking_id
        JOIN subjects s ON s.id = b.subject_id
        JOIN users st ON st.id = b.student_id
        JOIN users t ON t.id = s.tutor_id';

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function forStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE b.student_id = :student_id ORDER BY r.id DESC');
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function forTutor(int $tutorId, string $rating): array
    {
        $stmt = $this->db->prepare(
            self::SELECT . " WHERE s.tutor_id = :tutor_id AND r.status = 'Visible' AND r.rating LIKE :rating ORDER BY r.id DESC"
        );
        $stmt->execute(['tutor_id' => $tutorId, 'rating' => $rating === '' ? '%' : $rating]);
        return $stmt->fetchAll();
    }

    public function averageForTutor(int $tutorId): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total, AVG(r.rating) AS rating FROM reviews r
             JOIN bookings b ON b.id = r.booking_id
             JOIN subjects s ON s.id = b.subject_id
             WHERE s.tutor_id = :tutor_id AND r.status = 'Visible'"
        );
        $stmt->execute(['tutor_id' => $tutorId]);
        $row = $stmt->fetch();
        return ['reviews' => $row['total'], 'rating' => round((float) $row['rating'], 1)];
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE r.id = :id');
        $stmt->execute(['id' => $id]);
        $review = $stmt->fetch();
        return $review ?: null;
    }

    public function create(int $bookingId, array $data): bool
    {
        $data['booking_id'] = $bookingId;
        $stmt = $this->db->prepare(
            'INSERT INTO reviews (booking_id, rating, title, comments) VALUES (:booking_id, :rating, :title, :comments)'
        );
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare('UPDATE reviews SET rating = :rating, title = :title, comments = :comments WHERE id = :id');
        return $stmt->execute($data);
    }

    public function updateReply(int $id, string $reply): bool
    {
        $stmt = $this->db->prepare('UPDATE reviews SET reply = :reply WHERE id = :id');
        return $stmt->execute(['reply' => $reply, 'id' => $id]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE reviews SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
