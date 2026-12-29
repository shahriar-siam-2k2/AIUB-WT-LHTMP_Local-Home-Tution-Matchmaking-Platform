<?php

class ReviewController
{
    private Review $reviews;
    private Booking $bookings;
    private Report $reports;

    public function __construct(Review $reviews, Booking $bookings, Report $reports)
    {
        $this->reviews = $reviews;
        $this->bookings = $bookings;
        $this->reports = $reports;
    }

    // The student writes reviews, the tutor reads and answers them
    public function index(): void
    {
        requireRole(['Student', 'Tutor']);
        $userId = $_SESSION['user']['id'];

        if ($_SESSION['user']['role'] === 'Student') {
            $reviews = $this->reviews->forStudent($userId);
            require __DIR__ . '/../views/reviews/index.php';
            return;
        }

        $rating = trim($_GET['rating'] ?? '');
        $reviews = $this->reviews->forTutor($userId, $rating);
        $average = $this->reviews->averageForTutor($userId);
        $counts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];

        foreach ($this->reviews->forTutor($userId, '') as $review) {
            $counts[$review['rating']]++;
        }

        require __DIR__ . '/../views/reviews/tutor.php';
    }

    public function create(): void
    {
        requireRole(['Student']);
        $sessions = $this->bookings->withoutReview($_SESSION['user']['id']);
        $errors = [];
        $old = ['rating' => '', 'title' => '', 'comments' => ''];
        $bookingId = (int) ($_GET['booking_id'] ?? 0);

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
                $errors['booking_id'] = 'Please select a completed session from the list.';
            }

            if (!$errors) {
                $this->reviews->create($bookingId, $old);
                header('Location: index.php?action=reviews&success=created');
                exit;
            }
        }

        require __DIR__ . '/../views/reviews/create.php';
    }

    public function edit(): void
    {
        requireRole(['Student']);
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $review = $id ? $this->reviews->find($id) : null;

        if (!$review || $review['student_id'] !== $_SESSION['user']['id'] || $review['status'] !== 'Visible') {
            http_response_code(404);
            exit('Review not found.');
        }

        $errors = [];
        $old = $review;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = $this->validate($old);

            if (!$errors) {
                $this->reviews->update($review['id'], $old);
                header('Location: index.php?action=reviews&success=updated');
                exit;
            }
        }

        require __DIR__ . '/../views/reviews/edit.php';
    }

    // Tutor: answer a review

    public function reply(): void
    {
        requireRole(['Tutor']);
        $review = $this->findForTutor();
        $errors = [];
        $reply = $review['reply'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reply = trim($_POST['reply'] ?? '');

            if ($reply === '' || strlen($reply) > 1000) {
                $errors['reply'] = 'Write a reply (maximum 1000 characters).';
            }

            if (!$errors) {
                $this->reviews->updateReply($review['id'], $reply);
                header('Location: index.php?action=reviews&success=replied');
                exit;
            }
        }

        require __DIR__ . '/../views/reviews/reply.php';
    }

    // Tutor: report a review to the admin

    public function report(): void
    {
        requireRole(['Tutor']);
        $review = $this->findForTutor();
        $errors = [];
        $old = ['reason' => '', 'severity' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'reason' => trim($_POST['reason'] ?? ''),
                'severity' => trim($_POST['severity'] ?? ''),
            ];

            if ($old['reason'] === '' || strlen($old['reason']) > 300) {
                $errors['reason'] = 'Write the reason (maximum 300 characters).';
            }

            if (!in_array($old['severity'], Report::SEVERITIES)) {
                $errors['severity'] = 'Select severity.';
            }

            if (!$errors) {
                $this->reports->create($review['id'], $_SESSION['user']['id'], $old);
                header('Location: index.php?action=reviews&success=reported');
                exit;
            }
        }

        require __DIR__ . '/../views/reviews/report.php';
    }

    // Admin: content moderation

    public function moderation(): void
    {
        requireRole(['Admin']);
        $q = trim($_GET['q'] ?? '');
        $severity = trim($_GET['severity'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $reports = $this->reports->search($q, $severity, $status);
        require __DIR__ . '/../views/reviews/moderation.php';
    }

    public function closeReport(): void
    {
        requireRole(['Admin']);
        requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        $note = trim($_POST['moderator_note'] ?? '');
        $report = $id ? $this->reports->find($id) : null;

        if (!$report || $report['status'] !== 'Pending' || !in_array($status, ['Removed', 'Dismissed'])) {
            http_response_code(404);
            exit('Report not found.');
        }

        if ($note === '' || strlen($note) > 300) {
            header('Location: index.php?action=moderation&error=note');
            exit;
        }

        if ($status === 'Removed') {
            $this->reviews->updateStatus($report['review_id'], 'Removed');
        }

        $this->reports->close($report['id'], $status, $note);
        header('Location: index.php?action=moderation&success=' . strtolower($status));
        exit;
    }

    // Shared helpers

    private function findForTutor(): array
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $review = $id ? $this->reviews->find($id) : null;

        if (!$review || $review['tutor_id'] !== $_SESSION['user']['id'] || $review['status'] !== 'Visible') {
            http_response_code(404);
            exit('Review not found.');
        }

        return $review;
    }

    private function cleanInput(): array
    {
        return [
            'rating' => trim($_POST['rating'] ?? ''),
            'title' => trim($_POST['title'] ?? ''),
            'comments' => trim($_POST['comments'] ?? ''),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];

        if (filter_var($data['rating'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]) === false) {
            $errors['rating'] = 'Please select a star rating.';
        }

        if ($data['title'] === '' || strlen($data['title']) > 150) {
            $errors['title'] = 'Please provide a review headline (maximum 150 characters).';
        }

        if (strlen($data['comments']) < 10 || strlen($data['comments']) > 1000) {
            $errors['comments'] = 'Feedback must contain 10 to 1000 characters.';
        }

        return $errors;
    }
}
