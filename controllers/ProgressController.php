<?php

class ProgressController
{
    private Progress $progress;
    private Booking $bookings;

    public function __construct(Progress $progress, Booking $bookings)
    {
        $this->progress = $progress;
        $this->bookings = $bookings;
    }

    public function index(): void
    {
        requireRole(['Tutor']);
        $logs = $this->progress->forTutor($_SESSION['user']['id']);
        $present = 0;
        $score = 0;
        $syllabus = 0;

        foreach ($logs as $log) {
            if ($log['attendance'] !== 'Absent') {
                $present++;
            }

            $score = $score + $log['score'];
            $syllabus = $syllabus + $log['syllabus'];
        }

        $total = count($logs);
        $averages = [
            'attendance' => $total > 0 ? round($present / $total * 100) : 0,
            'score' => $total > 0 ? round($score / $total) : 0,
            'syllabus' => $total > 0 ? round($syllabus / $total) : 0,
        ];
        require __DIR__ . '/../views/progress/index.php';
    }

    public function create(): void
    {
        requireRole(['Tutor']);
        $sessions = $this->bookings->withoutProgress($_SESSION['user']['id']);
        $errors = [];
        $old = ['attendance' => '', 'score' => '', 'syllabus' => '', 'notes' => ''];
        $bookingId = 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = $this->validate($old);
            $bookingId = (int) ($_POST['booking_id'] ?? 0);
            $allowed = false;

            foreach ($sessions as $session) {
                if ($session['id'] === $bookingId) {
                    $allowed = true;
                }
            }

            if (!$allowed) {
                $errors['booking_id'] = 'Select a completed session from the list.';
            }

            if (!$errors) {
                $this->progress->create($bookingId, $old);
                header('Location: index.php?action=progress&success=created');
                exit;
            }
        }

        require __DIR__ . '/../views/progress/create.php';
    }

    public function edit(): void
    {
        requireRole(['Tutor']);
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $log = $id ? $this->progress->find($id) : null;

        if (!$log || $log['tutor_id'] !== $_SESSION['user']['id']) {
            http_response_code(404);
            exit('Progress log not found.');
        }

        $errors = [];
        $old = $log;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = $this->validate($old);

            if (!$errors) {
                $this->progress->update($log['id'], $old);
                header('Location: index.php?action=progress&success=updated');
                exit;
            }
        }

        require __DIR__ . '/../views/progress/edit.php';
    }

    private function cleanInput(): array
    {
        return [
            'attendance' => trim($_POST['attendance'] ?? ''),
            'score' => trim($_POST['score'] ?? ''),
            'syllabus' => trim($_POST['syllabus'] ?? ''),
            'notes' => trim($_POST['notes'] ?? ''),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        $percent = ['options' => ['min_range' => 0, 'max_range' => 100]];

        if (!in_array($data['attendance'], Progress::ATTENDANCE)) {
            $errors['attendance'] = 'Select attendance status.';
        }

        if (filter_var($data['score'], FILTER_VALIDATE_INT, $percent) === false) {
            $errors['score'] = 'Valid test score (0-100) is required.';
        }

        if (filter_var($data['syllabus'], FILTER_VALIDATE_INT, $percent) === false) {
            $errors['syllabus'] = 'Syllabus progress (0-100) is required.';
        }

        if ($data['notes'] === '' || strlen($data['notes']) > 500) {
            $errors['notes'] = 'Remarks and feedback are required (maximum 500 characters).';
        }

        return $errors;
    }
}
