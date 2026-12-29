<?php

class Booking
{
    public const MODES = ['Home Tuition', 'Online'];
    public const STATUSES = ['Pending', 'Confirmed', 'Completed', 'Declined', 'Cancelled'];

    // One booking with its subject, slot, student and tutor
    private const SELECT = 'SELECT b.*, s.name AS subject, s.level, s.fee, s.tutor_id, sl.day, sl.start_time, sl.end_time,
        st.full_name AS student_name, st.area AS student_area, t.full_name AS tutor_name
        FROM bookings b
        JOIN subjects s ON s.id = b.subject_id
        JOIN slots sl ON sl.id = b.slot_id
        JOIN users st ON st.id = b.student_id
        JOIN users t ON t.id = s.tutor_id';

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function upcomingForStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(
            self::SELECT . " WHERE b.student_id = :student_id AND b.status IN ('Pending', 'Confirmed')
            ORDER BY b.session_date, sl.start_time"
        );
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function pastForStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(
            self::SELECT . " WHERE b.student_id = :student_id AND b.status IN ('Completed', 'Declined', 'Cancelled')
            ORDER BY b.session_date DESC"
        );
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function forTutor(int $tutorId, string $q, string $status): array
    {
        $stmt = $this->db->prepare(
            self::SELECT . ' WHERE s.tutor_id = :tutor_id AND (st.full_name LIKE :student OR s.name LIKE :subject)
            AND b.status LIKE :status ORDER BY b.id DESC'
        );
        $stmt->execute([
            'tutor_id' => $tutorId,
            'student' => '%' . $q . '%',
            'subject' => '%' . $q . '%',
            'status' => $status === '' ? '%' : $status,
        ]);
        return $stmt->fetchAll();
    }

    // Bookings made by the students of one division ('%' means every division)
    public function inDivision(string $division): array
    {
        $stmt = $this->db->prepare(
            'SELECT b.status, u.division, u.area FROM bookings b JOIN users u ON u.id = b.student_id WHERE u.division LIKE :division'
        );
        $stmt->execute(['division' => $division]);
        return $stmt->fetchAll();
    }

    // In the count methods '%' means every status

    public function count(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM bookings WHERE status LIKE :status');
        $stmt->execute(['status' => $status]);
        return $stmt->fetchColumn();
    }

    public function countForStudent(int $studentId, string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM bookings WHERE student_id = :student_id AND status LIKE :status');
        $stmt->execute(['student_id' => $studentId, 'status' => $status]);
        return $stmt->fetchColumn();
    }

    public function countForTutor(int $tutorId, string $status): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM bookings b JOIN subjects s ON s.id = b.subject_id
             WHERE s.tutor_id = :tutor_id AND b.status LIKE :status'
        );
        $stmt->execute(['tutor_id' => $tutorId, 'status' => $status]);
        return $stmt->fetchColumn();
    }

    // This week's sessions, grouped by date from Sunday to Saturday
    public function week(int $userId): array
    {
        $sunday = strtotime('last sunday', strtotime('tomorrow'));
        $week = [];

        for ($i = 0; $i < 7; $i++) {
            $week[date('Y-m-d', strtotime("+$i days", $sunday))] = [];
        }

        $sessions = $this->between($userId, date('Y-m-d', $sunday), date('Y-m-d', strtotime('+6 days', $sunday)));
        foreach ($sessions as $session) {
            $week[$session['session_date']][] = $session;
        }

        return $week;
    }

    // Confirmed and completed sessions of a student or a tutor between two dates
    private function between(int $userId, string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            self::SELECT . " WHERE (b.student_id = :student_id OR s.tutor_id = :tutor_id)
            AND b.status IN ('Confirmed', 'Completed') AND b.session_date >= :from_date AND b.session_date <= :to_date
            ORDER BY sl.start_time"
        );
        $stmt->execute(['student_id' => $userId, 'tutor_id' => $userId, 'from_date' => $from, 'to_date' => $to]);
        return $stmt->fetchAll();
    }

    // Completed sessions the student has not reviewed yet
    public function withoutReview(int $studentId): array
    {
        $stmt = $this->db->prepare(
            self::SELECT . " WHERE b.student_id = :student_id AND b.status = 'Completed'
            AND b.id NOT IN (SELECT booking_id FROM reviews) ORDER BY b.session_date DESC"
        );
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    // Completed sessions the tutor has not logged progress for yet
    public function withoutProgress(int $tutorId): array
    {
        $stmt = $this->db->prepare(
            self::SELECT . " WHERE s.tutor_id = :tutor_id AND b.status = 'Completed'
            AND b.id NOT IN (SELECT booking_id FROM progress_logs) ORDER BY b.session_date DESC"
        );
        $stmt->execute(['tutor_id' => $tutorId]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE b.id = :id');
        $stmt->execute(['id' => $id]);
        $booking = $stmt->fetch();
        return $booking ?: null;
    }

    public function isSlotTaken(int $slotId, string $date, int $exceptId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM bookings
             WHERE slot_id = :slot_id AND session_date = :date AND status = 'Confirmed' AND id <> :id"
        );
        $stmt->execute(['slot_id' => $slotId, 'date' => $date, 'id' => $exceptId]);
        return $stmt->fetchColumn() > 0;
    }

    public function create(int $studentId, int $subjectId, array $data): bool
    {
        $data['student_id'] = $studentId;
        $data['subject_id'] = $subjectId;
        $stmt = $this->db->prepare(
            'INSERT INTO bookings (student_id, subject_id, slot_id, session_date, mode, payment_method, note)
             VALUES (:student_id, :subject_id, :slot_id, :session_date, :mode, :payment_method, :note)'
        );
        return $stmt->execute($data);
    }

    // A rescheduled session waits for the tutor again
    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            "UPDATE bookings SET slot_id = :slot_id, session_date = :session_date, mode = :mode,
             payment_method = :payment_method, note = :note, status = 'Pending' WHERE id = :id"
        );
        return $stmt->execute($data);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE bookings SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
