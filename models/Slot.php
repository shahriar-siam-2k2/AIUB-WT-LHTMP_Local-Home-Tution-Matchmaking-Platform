<?php

class Slot
{
    public const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    public const DURATIONS = ['60', '90', '120'];
    public const BUFFERS = ['0', '15', '30'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function forTutor(int $tutorId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM slots WHERE tutor_id = :tutor_id ORDER BY start_time');
        $stmt->execute(['tutor_id' => $tutorId]);
        return $stmt->fetchAll();
    }

    public function availableOn(int $tutorId, string $day): array
    {
        $stmt = $this->db->prepare(
            "SELECT id, start_time, end_time FROM slots
             WHERE tutor_id = :tutor_id AND day = :day AND status = 'Available'
             ORDER BY start_time"
        );
        $stmt->execute(['tutor_id' => $tutorId, 'day' => $day]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM slots WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $slot = $stmt->fetch();
        return $slot ?: null;
    }

    public function overlaps(int $tutorId, string $day, string $start, string $end): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM slots
             WHERE tutor_id = :tutor_id AND day = :day AND start_time < :end AND end_time > :start'
        );
        $stmt->execute(['tutor_id' => $tutorId, 'day' => $day, 'end' => $end, 'start' => $start]);
        return $stmt->fetchColumn() > 0;
    }

    public function create(int $tutorId, string $day, string $start, string $end): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO slots (tutor_id, day, start_time, end_time) VALUES (:tutor_id, :day, :start, :end)'
        );
        return $stmt->execute(['tutor_id' => $tutorId, 'day' => $day, 'start' => $start, 'end' => $end]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE slots SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function isBooked(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM bookings WHERE slot_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM slots WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
