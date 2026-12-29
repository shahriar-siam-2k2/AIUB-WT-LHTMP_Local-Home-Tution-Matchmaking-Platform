<?php

class BookingController
{
    private Booking $bookings;
    private Subject $subjects;
    private Slot $slots;
    private Payment $payments;
    private Progress $progress;

    public function __construct(Booking $bookings, Subject $subjects, Slot $slots, Payment $payments, Progress $progress)
    {
        $this->bookings = $bookings;
        $this->subjects = $subjects;
        $this->slots = $slots;
        $this->payments = $payments;
        $this->progress = $progress;
    }

    // Student: my sessions

    public function index(): void
    {
        requireRole(['Student']);
        $studentId = $_SESSION['user']['id'];
        $upcoming = $this->bookings->upcomingForStudent($studentId);
        $past = $this->bookings->pastForStudent($studentId);
        $logs = $this->progress->forStudent($studentId);
        require __DIR__ . '/../views/bookings/index.php';
    }

    public function schedule(): void
    {
        requireRole(['Student']);
        $week = $this->bookings->week($_SESSION['user']['id']);
        require __DIR__ . '/../views/bookings/schedule.php';
    }

    public function create(): void
    {
        requireRole(['Student']);
        $id = filter_input(INPUT_GET, 'subject_id', FILTER_VALIDATE_INT);
        $subject = $id ? $this->subjects->find($id) : null;

        if (!$subject || $subject['status'] !== 'Approved' || $subject['tutor_status'] !== 'Active') {
            http_response_code(404);
            exit('Subject not found.');
        }

        $errors = [];
        $old = ['session_date' => '', 'slot_id' => '', 'mode' => '', 'payment_method' => '', 'note' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = $this->validate($old, $subject, 0);

            if (!$errors) {
                $this->bookings->create($_SESSION['user']['id'], $subject['id'], $old);
                header('Location: index.php?action=bookings&success=created');
                exit;
            }
        }

        require __DIR__ . '/../views/bookings/create.php';
    }

    // Reschedule
    public function edit(): void
    {
        requireRole(['Student']);
        $booking = $this->findOwnOpen((int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT));
        $subject = $this->subjects->find($booking['subject_id']);
        $errors = [];
        $old = $booking;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = $this->validate($old, $subject, $booking['id']);

            if (!$errors) {
                $this->bookings->update($booking['id'], $old);
                $this->payments->deletePending($booking['id']);
                header('Location: index.php?action=bookings&success=updated');
                exit;
            }
        }

        require __DIR__ . '/../views/bookings/edit.php';
    }

    public function cancel(): void
    {
        requireRole(['Student']);
        requirePost();
        $booking = $this->findOwnOpen((int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT));
        $this->bookings->updateStatus($booking['id'], 'Cancelled');
        $this->payments->deletePending($booking['id']);
        header('Location: index.php?action=bookings&success=cancelled');
        exit;
    }

    // Tutor: booking requests

    public function requests(): void
    {
        requireRole(['Tutor']);
        $q = trim($_GET['q'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $stats = $this->countByStatus();
        $bookings = $this->bookings->forTutor($_SESSION['user']['id'], $q, $status);
        require __DIR__ . '/../views/bookings/requests.php';
    }

    public function updateStatus(): void
    {
        requireRole(['Tutor']);
        requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        $booking = $id ? $this->bookings->find($id) : null;

        if (!$booking || $booking['tutor_id'] !== $_SESSION['user']['id']) {
            http_response_code(404);
            exit('Booking not found.');
        }

        if ($status === 'Confirmed' && $booking['status'] === 'Pending') {
            if ($this->bookings->isSlotTaken($booking['slot_id'], $booking['session_date'], $booking['id'])) {
                header('Location: index.php?action=booking_requests&error=taken');
                exit;
            }

            $this->bookings->updateStatus($booking['id'], 'Confirmed');
            $this->payments->createForBooking($booking);
        } elseif ($status === 'Declined' && $booking['status'] === 'Pending') {
            $this->bookings->updateStatus($booking['id'], 'Declined');
        } elseif ($status === 'Completed' && $booking['status'] === 'Confirmed' && $booking['session_date'] <= date('Y-m-d')) {
            $this->bookings->updateStatus($booking['id'], 'Completed');
        } else {
            header('Location: index.php?action=booking_requests&error=status');
            exit;
        }

        header('Location: index.php?action=booking_requests&success=' . strtolower($status));
        exit;
    }

    // Shared helpers

    // A student can only change the own sessions that are still open
    private function findOwnOpen(int $id): array
    {
        $booking = $this->bookings->find($id);

        if (!$booking || $booking['student_id'] !== $_SESSION['user']['id']) {
            http_response_code(404);
            exit('Booking not found.');
        }

        if ($booking['status'] !== 'Pending' && $booking['status'] !== 'Confirmed') {
            http_response_code(400);
            exit('This session can no longer be changed.');
        }

        return $booking;
    }

    private function countByStatus(): array
    {
        $stats = ['Pending' => 0, 'Confirmed' => 0, 'Completed' => 0, 'Declined' => 0, 'Cancelled' => 0];

        foreach ($this->bookings->forTutor($_SESSION['user']['id'], '', '') as $booking) {
            $stats[$booking['status']]++;
        }

        return $stats;
    }

    private function cleanInput(): array
    {
        return [
            'session_date' => trim($_POST['session_date'] ?? ''),
            'slot_id' => trim($_POST['slot_id'] ?? ''),
            'mode' => trim($_POST['mode'] ?? ''),
            'payment_method' => trim($_POST['payment_method'] ?? ''),
            'note' => trim($_POST['note'] ?? ''),
        ];
    }

    private function validate(array $data, array $subject, int $exceptId): array
    {
        $errors = [];

        if (date('Y-m-d', strtotime($data['session_date'])) !== $data['session_date']) {
            $errors['session_date'] = 'Select session date.';
        } elseif ($data['session_date'] < date('Y-m-d')) {
            $errors['session_date'] = 'The session date cannot be in the past.';
        }

        if (!$errors) {
            $slot = $this->slots->find((int) $data['slot_id']);

            if (
                !$slot || $slot['tutor_id'] !== $subject['tutor_id'] || $slot['status'] !== 'Available'
                || $slot['day'] !== date('l', strtotime($data['session_date']))
            ) {
                $errors['slot_id'] = 'Select a time slot that is open on this date.';
            } elseif ($this->bookings->isSlotTaken($slot['id'], $data['session_date'], $exceptId)) {
                $errors['slot_id'] = 'This time slot is already booked.';
            }
        }

        if (!in_array($data['mode'], Booking::MODES)) {
            $errors['mode'] = 'Select tuition mode.';
        } elseif ($subject['mode'] === 'Home Tuition Only' && $data['mode'] !== 'Home Tuition') {
            $errors['mode'] = 'This tutor teaches this subject only at home.';
        } elseif ($subject['mode'] === 'Online Only' && $data['mode'] !== 'Online') {
            $errors['mode'] = 'This tutor teaches this subject only online.';
        }

        if (!in_array($data['payment_method'], Payment::METHODS)) {
            $errors['payment_method'] = 'Select payment method.';
        }

        if (strlen($data['note']) > 500) {
            $errors['note'] = 'Maximum 500 characters.';
        }

        return $errors;
    }
}
