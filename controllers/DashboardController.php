<?php

class DashboardController
{
    private User $users;
    private Booking $bookings;
    private Payment $payments;
    private Dispute $disputes;
    private Report $reports;
    private Review $reviews;
    private Material $materials;

    public function __construct(
        User $users,
        Booking $bookings,
        Payment $payments,
        Dispute $disputes,
        Report $reports,
        Review $reviews,
        Material $materials
    ) {
        $this->users = $users;
        $this->bookings = $bookings;
        $this->payments = $payments;
        $this->disputes = $disputes;
        $this->reports = $reports;
        $this->reviews = $reviews;
        $this->materials = $materials;
    }

    // Every role has its own dashboard
    public function index(): void
    {
        requireLogin();

        switch ($_SESSION['user']['role']) {
            case 'Admin':
                $this->admin();
                break;
            case 'Area Coordinator':
                $this->coordinator();
                break;
            case 'Tutor':
                $this->tutor();
                break;
            default:
                $this->student();
                break;
        }
    }

    // Admin: analytics

    public function analytics(): void
    {
        requireRole(['Admin']);
        $stats = [
            'users' => $this->users->count('%', '%', '%'),
            'bookings' => $this->bookings->count('%'),
            'completed' => $this->bookings->count('Completed'),
            'commission' => $this->payments->sum('%', 'Completed')['commission'],
        ];
        $months = $this->payments->months('%');
        $divisions = $this->countRows('division', array_keys(User::AREAS), '%');
        require __DIR__ . '/../views/dashboard/analytics.php';
    }

    // Coordinator: area reports

    public function areaReports(): void
    {
        requireRole(['Area Coordinator']);
        $division = $_SESSION['user']['division'];
        $areas = $this->countRows('area', User::AREAS[$division], $division);
        require __DIR__ . '/../views/dashboard/area-reports.php';
    }

    private function admin(): void
    {
        $stats = [
            'users' => $this->users->count('%', '%', '%'),
            'tutors' => $this->users->count('Tutor', 'Active', '%'),
            'students' => $this->users->count('Student', 'Active', '%'),
            'pending' => $this->users->count('%', 'Pending Verification', '%'),
            'bookings' => $this->bookings->count('%'),
            'commission' => $this->payments->sum('%', 'Completed')['commission'],
            'disputes' => $this->disputes->countOpen(),
            'reports' => $this->reports->countPending(),
        ];
        $disputes = $this->disputes->search('%', 'Escalated', '');
        require __DIR__ . '/../views/dashboard/admin.php';
    }

    private function coordinator(): void
    {
        $division = $_SESSION['user']['division'];
        $stats = [
            'tutors' => $this->users->count('Tutor', 'Active', $division),
            'students' => $this->users->count('Student', 'Active', $division),
            'pending' => $this->users->count('Tutor', 'Pending Verification', $division),
            'suspended' => $this->users->count('%', 'Suspended', $division),
        ];
        $tutors = $this->users->tutorsInDivision($division);
        $disputes = $this->disputes->search($division, 'Open', '');
        require __DIR__ . '/../views/dashboard/coordinator.php';
    }

    private function tutor(): void
    {
        $id = $_SESSION['user']['id'];
        $earned = $this->payments->sum((string) $id, 'Completed');
        $stats = [
            'pending' => $this->bookings->countForTutor($id, 'Pending'),
            'confirmed' => $this->bookings->countForTutor($id, 'Confirmed'),
            'completed' => $this->bookings->countForTutor($id, 'Completed'),
            'earned' => $earned['amount'] - $earned['commission'],
        ];
        $rating = $this->reviews->averageForTutor($id);
        $bookings = $this->bookings->forTutor($id, '', 'Pending');
        require __DIR__ . '/../views/dashboard/tutor.php';
    }

    private function student(): void
    {
        $id = $_SESSION['user']['id'];
        $materials = $this->materials->search('', '');
        $stats = [
            'confirmed' => $this->bookings->countForStudent($id, 'Confirmed'),
            'pending' => $this->bookings->countForStudent($id, 'Pending'),
            'completed' => $this->bookings->countForStudent($id, 'Completed'),
            'materials' => count($materials),
        ];
        $bookings = $this->bookings->upcomingForStudent($id);
        require __DIR__ . '/../views/dashboard/student.php';
    }

    // Tutors, students and bookings of every division or of every area
    private function countRows(string $column, array $names, string $division): array
    {
        $rows = [];

        foreach ($names as $name) {
            $rows[$name] = ['tutors' => 0, 'students' => 0, 'bookings' => 0, 'completed' => 0];
        }

        foreach ($this->users->inDivision($division) as $user) {
            if ($user['role'] === 'Tutor') {
                $rows[$user[$column]]['tutors']++;
            } else {
                $rows[$user[$column]]['students']++;
            }
        }

        foreach ($this->bookings->inDivision($division) as $booking) {
            $rows[$booking[$column]]['bookings']++;

            if ($booking['status'] === 'Completed') {
                $rows[$booking[$column]]['completed']++;
            }
        }

        return $rows;
    }
}
