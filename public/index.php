<?php

date_default_timezone_set('Asia/Dhaka');
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/Slot.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Payout.php';
require_once __DIR__ . '/../models/Material.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Report.php';
require_once __DIR__ . '/../models/Progress.php';
require_once __DIR__ . '/../models/Dispute.php';
require_once __DIR__ . '/../models/Suspension.php';
require_once __DIR__ . '/../models/Alert.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/DashboardController.php';
require_once __DIR__ . '/../controllers/TutorController.php';
require_once __DIR__ . '/../controllers/SubjectController.php';
require_once __DIR__ . '/../controllers/SlotController.php';
require_once __DIR__ . '/../controllers/BookingController.php';
require_once __DIR__ . '/../controllers/MaterialController.php';
require_once __DIR__ . '/../controllers/ReviewController.php';
require_once __DIR__ . '/../controllers/ProgressController.php';
require_once __DIR__ . '/../controllers/PaymentController.php';
require_once __DIR__ . '/../controllers/DisputeController.php';
require_once __DIR__ . '/../controllers/SuspensionController.php';
require_once __DIR__ . '/../controllers/AlertController.php';
require_once __DIR__ . '/../controllers/MessageController.php';
require_once __DIR__ . '/../views/partials/helpers.php';

$users = new User($pdo);
$subjects = new Subject($pdo);
$slots = new Slot($pdo);
$bookings = new Booking($pdo);
$payments = new Payment($pdo);
$payouts = new Payout($pdo);
$materials = new Material($pdo);
$reviews = new Review($pdo);
$reports = new Report($pdo);
$progress = new Progress($pdo);
$disputes = new Dispute($pdo);
$suspensions = new Suspension($pdo);
$alerts = new Alert($pdo);
$messages = new Message($pdo);

$authController = new AuthController($users);
$userController = new UserController($users);
$dashboardController = new DashboardController($users, $bookings, $payments, $disputes, $reports, $reviews, $materials);
$tutorController = new TutorController($users, $subjects, $reviews, $bookings);
$subjectController = new SubjectController($subjects);
$slotController = new SlotController($slots, $bookings);
$bookingController = new BookingController($bookings, $subjects, $slots, $payments, $progress);
$materialController = new MaterialController($materials);
$reviewController = new ReviewController($reviews, $bookings, $reports);
$progressController = new ProgressController($progress, $bookings);
$paymentController = new PaymentController($payments, $payouts);
$disputeController = new DisputeController($disputes, $users);
$suspensionController = new SuspensionController($suspensions, $users);
$alertController = new AlertController($alerts);
$messageController = new MessageController($messages);

$action = $_GET['action'] ?? 'index';

// Read the logged-in user again, so that a suspended account is logged out at once
if (isset($_SESSION['user'])) {
    $_SESSION['user'] = $users->find($_SESSION['user']['id']);

    if (!$_SESSION['user'] || $_SESSION['user']['status'] !== 'Active') {
        unset($_SESSION['user']);
    }
}

if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Every POST form must send the token. JSON actions check the token inside their JSON body.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !str_contains($action, '_json')) {
    checkCsrf($_POST['csrf'] ?? '');
}

switch ($action) {
    // Login, registration and profile
    case 'login':
        $authController->login();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'register':
        $userController->register();
        break;
    case 'profile':
        $userController->profile();
        break;
    case 'profile_edit':
        $userController->editProfile();
        break;
    case 'areas_json':
        $userController->areasJson();
        break;
    case 'taken_json':
        $userController->takenJson();
        break;

    // Admin: users and analytics
    case 'users':
        $userController->index();
        break;
    case 'user_create':
        $userController->create();
        break;
    case 'user_edit':
        $userController->edit();
        break;
    case 'users_json':
        $userController->usersJson();
        break;
    case 'user_status_json':
        $userController->statusJson();
        break;
    case 'analytics':
        $dashboardController->analytics();
        break;

    // Tutors
    case 'tutors':
        $tutorController->index();
        break;
    case 'tutors_json':
        $tutorController->searchJson();
        break;
    case 'tutor_show':
        $tutorController->show();
        break;
    case 'verify_tutors':
        $tutorController->verify();
        break;
    case 'tutor_verify':
        $tutorController->updateVerification();
        break;
    case 'tutor_quality':
        $tutorController->quality();
        break;

    // Subject offerings
    case 'subjects':
        $subjectController->index();
        break;
    case 'subject_create':
        $subjectController->create();
        break;
    case 'subject_edit':
        $subjectController->edit();
        break;
    case 'subject_delete':
        $subjectController->delete();
        break;
    case 'approve_subjects':
        $subjectController->approvals();
        break;
    case 'subject_approve':
        $subjectController->updateApproval();
        break;

    // Time slots
    case 'slots':
        $slotController->index();
        break;
    case 'slot_toggle':
        $slotController->toggle();
        break;
    case 'slot_delete':
        $slotController->delete();
        break;
    case 'slots_json':
        $slotController->openJson();
        break;

    // Bookings
    case 'bookings':
        $bookingController->index();
        break;
    case 'schedule':
        $bookingController->schedule();
        break;
    case 'booking_create':
        $bookingController->create();
        break;
    case 'booking_edit':
        $bookingController->edit();
        break;
    case 'booking_cancel':
        $bookingController->cancel();
        break;
    case 'booking_requests':
        $bookingController->requests();
        break;
    case 'booking_status':
        $bookingController->updateStatus();
        break;

    // Study materials
    case 'materials':
        $materialController->index();
        break;
    case 'materials_json':
        $materialController->searchJson();
        break;
    case 'material_create':
        $materialController->create();
        break;
    case 'material_download':
        $materialController->download();
        break;
    case 'material_delete':
        $materialController->delete();
        break;

    // Reviews and content moderation
    case 'reviews':
        $reviewController->index();
        break;
    case 'review_create':
        $reviewController->create();
        break;
    case 'review_edit':
        $reviewController->edit();
        break;
    case 'review_reply':
        $reviewController->reply();
        break;
    case 'review_report':
        $reviewController->report();
        break;
    case 'moderation':
        $reviewController->moderation();
        break;
    case 'report_close':
        $reviewController->closeReport();
        break;

    // Student progress
    case 'progress':
        $progressController->index();
        break;
    case 'progress_create':
        $progressController->create();
        break;
    case 'progress_edit':
        $progressController->edit();
        break;

    // Payments and payouts
    case 'payments':
        $paymentController->index();
        break;
    case 'payment_status':
        $paymentController->updateStatus();
        break;
    case 'payout_status':
        $paymentController->updatePayout();
        break;
    case 'payouts_disburse':
        $paymentController->disburseAll();
        break;
    case 'earnings':
        $paymentController->earnings();
        break;

    // Disputes, suspensions and reports
    case 'disputes':
        $disputeController->index();
        break;
    case 'dispute_create':
        $disputeController->create();
        break;
    case 'dispute_status':
        $disputeController->updateStatus();
        break;
    case 'dispute_resolve':
        $disputeController->resolve();
        break;
    case 'suspensions':
        $suspensionController->index();
        break;
    case 'user_reinstate':
        $suspensionController->reinstate();
        break;
    case 'area_reports':
        $dashboardController->areaReports();
        break;

    // Alerts and messages
    case 'alerts':
        $alertController->index();
        break;
    case 'alert_revoke':
        $alertController->revoke();
        break;
    case 'alerts_json':
        $alertController->forUserJson();
        break;
    case 'messages':
        $messageController->index();
        break;
    case 'messages_json':
        $messageController->messagesJson();
        break;

    case 'index':
    default:
        $dashboardController->index();
        break;
}
