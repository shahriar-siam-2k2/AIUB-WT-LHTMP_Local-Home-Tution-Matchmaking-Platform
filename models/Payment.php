<?php

class Payment
{
    public const METHODS = ['bKash', 'Nagad', 'Rocket', 'UCB'];
    public const STATUSES = ['Pending', 'Completed', 'Refunded'];
    public const COMMISSION = 0.10; // 10% platform fee

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function search(string $q, string $method, string $status): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, s.name AS subject, st.full_name AS student_name, t.full_name AS tutor_name FROM payments p
             JOIN bookings b ON b.id = p.booking_id
             JOIN subjects s ON s.id = b.subject_id
             JOIN users st ON st.id = b.student_id
             JOIN users t ON t.id = s.tutor_id
             WHERE (st.full_name LIKE :student OR t.full_name LIKE :tutor)
             AND p.method LIKE :method AND p.status LIKE :status
             ORDER BY p.id DESC'
        );
        $stmt->execute([
            'student' => '%' . $q . '%',
            'tutor' => '%' . $q . '%',
            'method' => $method === '' ? '%' : $method,
            'status' => $status === '' ? '%' : $status,
        ]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM payments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $payment = $stmt->fetch();
        return $payment ?: null;
    }

    // Called when the tutor confirms a booking. A rescheduled booking keeps its old payment.
    public function createForBooking(array $booking): bool
    {
        $stmt = $this->db->prepare(
            'INSERT IGNORE INTO payments (booking_id, amount, commission, method) VALUES (:booking_id, :amount, :commission, :method)'
        );
        return $stmt->execute([
            'booking_id' => $booking['id'],
            'amount' => $booking['fee'],
            'commission' => (int) round($booking['fee'] * self::COMMISSION),
            'method' => $booking['payment_method'],
        ]);
    }

    // An unpaid payment is dropped when its booking is declined or cancelled
    public function deletePending(int $bookingId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM payments WHERE booking_id = :booking_id AND status = 'Pending'");
        return $stmt->execute(['booking_id' => $bookingId]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE payments SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    // Adds up the payments of one status. '%' means every tutor or every method.
    public function sum(string $tutorId, string $status, string $method = '%'): array
    {
        $stmt = $this->db->prepare(
            'SELECT SUM(p.amount) AS amount, SUM(p.commission) AS commission FROM payments p
             JOIN bookings b ON b.id = p.booking_id
             JOIN subjects s ON s.id = b.subject_id
             WHERE s.tutor_id LIKE :tutor_id AND p.status = :status AND p.method LIKE :method'
        );
        $stmt->execute(['tutor_id' => $tutorId, 'status' => $status, 'method' => $method]);
        $row = $stmt->fetch();
        return ['amount' => (int) $row['amount'], 'commission' => (int) $row['commission']];
    }

    // Completed payments of every month. '%' means every tutor.
    public function months(string $tutorId): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.amount, p.commission, p.created_at FROM payments p
             JOIN bookings b ON b.id = p.booking_id
             JOIN subjects s ON s.id = b.subject_id
             WHERE s.tutor_id LIKE :tutor_id AND p.status = 'Completed'
             ORDER BY p.created_at DESC"
        );
        $stmt->execute(['tutor_id' => $tutorId]);
        $months = [];

        foreach ($stmt->fetchAll() as $payment) {
            $month = date('F Y', strtotime($payment['created_at']));

            if (!isset($months[$month])) {
                $months[$month] = ['payments' => 0, 'amount' => 0, 'commission' => 0];
            }

            $months[$month]['payments']++;
            $months[$month]['amount'] = $months[$month]['amount'] + $payment['amount'];
            $months[$month]['commission'] = $months[$month]['commission'] + $payment['commission'];
        }

        return $months;
    }
}
