<?php

class SlotController
{
    private Slot $slots;
    private Booking $bookings;

    public function __construct(Slot $slots, Booking $bookings)
    {
        $this->slots = $slots;
        $this->bookings = $bookings;
    }

    // Tutor: working hours form, time slots and weekly calendar
    public function index(): void
    {
        requireRole(['Tutor']);
        $tutorId = $_SESSION['user']['id'];
        $errors = [];
        $old = ['days' => [], 'start_time' => '', 'end_time' => '', 'duration' => '90', 'buffer' => '15'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'days' => (array) ($_POST['days'] ?? []),
                'start_time' => trim($_POST['start_time'] ?? ''),
                'end_time' => trim($_POST['end_time'] ?? ''),
                'duration' => trim($_POST['duration'] ?? ''),
                'buffer' => trim($_POST['buffer'] ?? ''),
            ];
            $errors = $this->validate($old);

            if (!$errors) {
                $this->createSlots($tutorId, $old);
                header('Location: index.php?action=slots&success=created');
                exit;
            }
        }

        $slots = $this->slots->forTutor($tutorId);
        $week = $this->bookings->week($tutorId);
        require __DIR__ . '/../views/slots/index.php';
    }

    public function toggle(): void
    {
        requireRole(['Tutor']);
        requirePost();
        $slot = $this->findOwn();
        $this->slots->updateStatus($slot['id'], $slot['status'] === 'Available' ? 'Disabled' : 'Available');
        header('Location: index.php?action=slots&success=updated');
        exit;
    }

    public function delete(): void
    {
        requireRole(['Tutor']);
        requirePost();
        $slot = $this->findOwn();

        if ($this->slots->isBooked($slot['id'])) {
            header('Location: index.php?action=slots&error=booked');
            exit;
        }

        $this->slots->delete($slot['id']);
        header('Location: index.php?action=slots&success=deleted');
        exit;
    }

    // Student: open slots of a tutor on the chosen date
    public function openJson(): void
    {
        requireJsonRole(['Student']);
        $tutorId = (int) ($_GET['tutor_id'] ?? 0);
        $date = $_GET['date'] ?? '';
        $slots = [];

        if (date('Y-m-d', strtotime($date)) === $date && $date >= date('Y-m-d')) {
            foreach ($this->slots->availableOn($tutorId, date('l', strtotime($date))) as $slot) {
                if (!$this->bookings->isSlotTaken($slot['id'], $date, 0)) {
                    $slots[] = [
                        'id' => $slot['id'],
                        'label' => date('h:i A', strtotime($slot['start_time'])) . ' - ' . date('h:i A', strtotime($slot['end_time'])),
                    ];
                }
            }
        }

        sendJson($slots);
    }

    private function findOwn(): array
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $slot = $id ? $this->slots->find($id) : null;

        if (!$slot || $slot['tutor_id'] !== $_SESSION['user']['id']) {
            http_response_code(404);
            exit('Time slot not found.');
        }

        return $slot;
    }

    // Fills every selected day with sessions between the start and end time
    private function createSlots(int $tutorId, array $data): void
    {
        $length = (int) $data['duration'] * 60;
        $pause = (int) $data['buffer'] * 60;
        $end = strtotime($data['end_time']);

        foreach ($data['days'] as $day) {
            $start = strtotime($data['start_time']);

            while ($start + $length <= $end) {
                $from = date('H:i', $start);
                $to = date('H:i', $start + $length);

                if (!$this->slots->overlaps($tutorId, $day, $from, $to)) {
                    $this->slots->create($tutorId, $day, $from, $to);
                }

                $start = $start + $length + $pause;
            }
        }
    }

    private function validate(array $data): array
    {
        $errors = [];

        if (count($data['days']) === 0) {
            $errors['days'] = 'Select at least one day.';
        } else {
            foreach ($data['days'] as $day) {
                if (!in_array($day, Slot::DAYS)) {
                    $errors['days'] = 'Select a valid day.';
                }
            }
        }

        if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $data['start_time'])) {
            $errors['start_time'] = 'Start time is required.';
        }

        if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $data['end_time'])) {
            $errors['end_time'] = 'End time is required.';
        }

        if (!in_array($data['duration'], Slot::DURATIONS)) {
            $errors['duration'] = 'Select session duration.';
        }

        if (!in_array($data['buffer'], Slot::BUFFERS)) {
            $errors['buffer'] = 'Select buffer time.';
        }

        if (!$errors && strtotime($data['start_time']) + (int) $data['duration'] * 60 > strtotime($data['end_time'])) {
            $errors['end_time'] = 'The end time must leave room for at least one session.';
        }

        return $errors;
    }
}
