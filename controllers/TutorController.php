<?php

class TutorController
{
    private User $users;
    private Subject $subjects;
    private Review $reviews;
    private Booking $bookings;

    public function __construct(User $users, Subject $subjects, Review $reviews, Booking $bookings)
    {
        $this->users = $users;
        $this->subjects = $subjects;
        $this->reviews = $reviews;
        $this->bookings = $bookings;
    }

    // Student: search tutors

    public function index(): void
    {
        requireRole(['Student']);
        require __DIR__ . '/../views/tutors/index.php';
    }

    public function searchJson(): void
    {
        requireJsonRole(['Student']);
        $q = trim($_GET['q'] ?? '');
        $subject = trim($_GET['subject'] ?? '');

        switch ($_GET['rate'] ?? '') {
            case 'low':
                $minFee = 0;
                $maxFee = 2499;
                break;
            case 'mid':
                $minFee = 2500;
                $maxFee = 3500;
                break;
            case 'high':
                $minFee = 3501;
                $maxFee = 100000;
                break;
            default:
                $minFee = 0;
                $maxFee = 100000;
                break;
        }

        $tutors = [];

        foreach ($this->subjects->search($q, $subject, $minFee, $maxFee) as $tutor) {
            $average = $this->reviews->averageForTutor($tutor['tutor_id']);
            $tutor['rating'] = $average['rating'];
            $tutor['reviews'] = $average['reviews'];
            $tutors[] = $tutor;
        }

        sendJson($tutors);
    }

    public function show(): void
    {
        requireRole(['Student']);
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $tutor = $id ? $this->users->find($id) : null;

        if (!$tutor || $tutor['role'] !== 'Tutor' || $tutor['status'] !== 'Active') {
            http_response_code(404);
            exit('Tutor not found.');
        }

        $subjects = $this->subjects->forTutor($tutor['id']);
        $average = $this->reviews->averageForTutor($tutor['id']);
        $reviews = $this->reviews->forTutor($tutor['id'], '');
        require __DIR__ . '/../views/tutors/show.php';
    }

    // Coordinator: verify new tutors and watch their quality

    public function verify(): void
    {
        requireRole(['Area Coordinator']);
        $tutors = $this->users->tutorsInDivision($_SESSION['user']['division']);
        require __DIR__ . '/../views/tutors/verify.php';
    }

    public function updateVerification(): void
    {
        requireRole(['Area Coordinator']);
        requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        $tutor = $id ? $this->users->find($id) : null;

        if (!$tutor || $tutor['role'] !== 'Tutor' || $tutor['division'] !== $_SESSION['user']['division']) {
            http_response_code(404);
            exit('Tutor not found.');
        }

        if ($tutor['status'] !== 'Pending Verification' || !in_array($status, ['Active', 'Rejected'])) {
            http_response_code(400);
            exit('This tutor is not waiting for verification.');
        }

        $this->users->updateStatus($tutor['id'], $status);
        header('Location: index.php?action=verify_tutors&success=' . ($status === 'Active' ? 'verified' : 'rejected'));
        exit;
    }

    public function quality(): void
    {
        requireRole(['Area Coordinator']);
        $tutors = [];

        foreach ($this->users->tutorsInDivision($_SESSION['user']['division']) as $tutor) {
            $average = $this->reviews->averageForTutor($tutor['id']);
            $tutor['rating'] = $average['rating'];
            $tutor['reviews'] = $average['reviews'];
            $tutor['bookings'] = $this->bookings->countForTutor($tutor['id'], '%');
            $tutor['completed'] = $this->bookings->countForTutor($tutor['id'], 'Completed');
            $tutors[] = $tutor;
        }

        require __DIR__ . '/../views/tutors/quality.php';
    }
}
