<?php

class UserController
{
    private User $users;

    public function __construct(User $users)
    {
        $this->users = $users;
    }

    // Public registration page
    public function register(): void
    {
        $errors = [];
        $old = $this->emptyInput();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            // A student can start at once. Every other role must be verified first.
            $old['status'] = $old['role'] === 'Student' ? 'Active' : 'Pending Verification';
            $errors = array_merge($this->validate($old, 0), $this->validatePassword(true));

            if (!$errors) {
                $this->save($old);
                $success = $old['status'] === 'Active' ? 'registered' : 'pending';
                header('Location: index.php?action=login&success=' . $success);
                exit;
            }
        }

        require __DIR__ . '/../views/auth/register.php';
    }

    // Admin: list, create, edit and suspend users

    public function index(): void
    {
        requireRole(['Admin']);
        require __DIR__ . '/../views/users/index.php';
    }

    public function create(): void
    {
        requireRole(['Admin']);
        $errors = [];
        $old = $this->emptyInput();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = array_merge($this->validate($old, 0), $this->validatePassword(true));

            if (!$errors) {
                $this->save($old);
                header('Location: index.php?action=users&success=created');
                exit;
            }
        }

        require __DIR__ . '/../views/users/create.php';
    }

    public function edit(): void
    {
        requireRole(['Admin']);
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $user = $id ? $this->users->find($id) : null;

        if (!$user) {
            http_response_code(404);
            exit('User not found.');
        }

        // An admin changes the own account on the profile page, where role and status are locked
        if ($user['id'] === $_SESSION['user']['id']) {
            header('Location: index.php?action=profile_edit');
            exit;
        }

        $errors = [];
        $old = $user;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            $errors = array_merge($this->validate($old, $user['id']), $this->validatePassword(false));

            if (!$errors) {
                $this->saveChanges($user['id'], $old);
                header('Location: index.php?action=users&success=updated');
                exit;
            }
        }

        require __DIR__ . '/../views/users/edit.php';
    }

    // Profile of the logged-in user, for all four roles

    public function profile(): void
    {
        requireLogin();
        $user = $_SESSION['user'];
        require __DIR__ . '/../views/users/profile.php';
    }

    public function editProfile(): void
    {
        requireLogin();
        $user = $_SESSION['user'];
        $errors = [];
        $old = $user;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->cleanInput();
            // Locked fields always come from the session, never from the form
            $old['role'] = $user['role'];
            $old['status'] = $user['status'];

            if ($user['role'] === 'Area Coordinator') {
                $old['division'] = $user['division'];
                $old['area'] = $user['area'];
            }

            $errors = array_merge($this->validate($old, $user['id']), $this->validatePassword(false));

            if (!$errors) {
                $this->saveChanges($user['id'], $old);
                header('Location: index.php?action=profile&success=updated');
                exit;
            }
        }

        require __DIR__ . '/../views/users/edit-profile.php';
    }

    // JSON endpoints

    public function usersJson(): void
    {
        requireJsonRole(['Admin']);
        $q = trim($_GET['q'] ?? '');
        $role = trim($_GET['role'] ?? '');
        $status = trim($_GET['status'] ?? '');
        sendJson($this->users->search($q, $role, $status));
    }

    public function statusJson(): void
    {
        requireJsonRole(['Admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendJson(['error' => 'Method not allowed.'], 405);
        }

        $data = json_decode(file_get_contents('php://input'), true);
        checkCsrf($data['csrf'] ?? '');
        $id = (int) ($data['id'] ?? 0);
        $status = $data['status'] ?? '';

        if (!in_array($status, ['Active', 'Suspended']) || $id === $_SESSION['user']['id']) {
            sendJson(['error' => 'This status change is not allowed.'], 400);
        }

        if (!$this->users->find($id)) {
            sendJson(['error' => 'User not found.'], 404);
        }

        $this->users->updateStatus($id, $status);
        sendJson(['ok' => true]);
    }

    public function areasJson(): void
    {
        sendJson(User::AREAS[$_GET['division'] ?? ''] ?? []);
    }

    public function takenJson(): void
    {
        $value = trim($_GET['value'] ?? '');
        $id = $_SESSION['user']['id'] ?? 0;

        // The admin checks the account that is being edited
        if ($id && $_SESSION['user']['role'] === 'Admin') {
            $id = (int) ($_GET['id'] ?? 0);
        }

        if (($_GET['field'] ?? '') === 'phone') {
            sendJson(['taken' => $this->users->phoneTaken($value, $id)]);
        }

        sendJson(['taken' => $this->users->emailTaken($value, $id)]);
    }

    // Shared helpers

    private function emptyInput(): array
    {
        return [
            'role' => '', 'full_name' => '', 'email' => '', 'phone' => '', 'dob' => '', 'gender' => '', 'division' => '',
            'area' => '', 'grade' => '', 'detailed_grade' => '', 'status' => 'Active', 'picture' => null,
        ];
    }

    private function cleanInput(): array
    {
        $data = [
            'role' => trim($_POST['role'] ?? ''),
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'dob' => trim($_POST['dob'] ?? ''),
            'gender' => trim($_POST['gender'] ?? ''),
            'division' => trim($_POST['division'] ?? ''),
            'area' => trim($_POST['area'] ?? ''),
            'grade' => trim($_POST['grade'] ?? ''),
            'detailed_grade' => trim($_POST['detailed_grade'] ?? ''),
            'status' => trim($_POST['status'] ?? ''),
        ];

        return $data;
    }

    private function validate(array $data, int $id): array
    {
        $errors = [];

        if (!in_array($data['role'], User::ROLES)) {
            $errors['role'] = 'Select user type.';
        }

        if ($data['full_name'] === '') {
            $errors['full_name'] = 'Enter full name.';
        } elseif (!preg_match("/^[a-zA-Z-'. ]*$/", $data['full_name']) || strlen($data['full_name']) > 100) {
            $errors['full_name'] = 'Only letters and white space allowed (maximum 100 characters).';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Enter email address.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 150) {
            $errors['email'] = 'Enter a valid email address.';
        } elseif ($this->users->emailTaken($data['email'], $id)) {
            $errors['email'] = 'This email address is already used by another account.';
        }

        if ($data['phone'] === '') {
            $errors['phone'] = 'Enter phone number.';
        } elseif (!preg_match('/^[0-9]{11}$/', $data['phone'])) {
            $errors['phone'] = 'Phone number must be 11 digits and contain only numbers.';
        } elseif ($this->users->phoneTaken($data['phone'], $id)) {
            $errors['phone'] = 'This phone number is already used by another account.';
        }

        if (date('Y-m-d', strtotime($data['dob'])) !== $data['dob']) {
            $errors['dob'] = 'Select date of birth.';
        } elseif ($data['dob'] > date('Y-m-d', strtotime('-5 years')) || $data['dob'] < date('Y-m-d', strtotime('-80 years'))) {
            $errors['dob'] = 'Age should be from 5 years to 80 years.';
        }

        if (!in_array($data['gender'], User::GENDERS)) {
            $errors['gender'] = 'Select gender.';
        }

        if (!isset(User::AREAS[$data['division']])) {
            $errors['division'] = 'Select division.';
        }

        if (!in_array($data['area'], User::AREAS[$data['division']] ?? [])) {
            $errors['area'] = 'Select area.';
        }

        if ($data['role'] === 'Tutor' || $data['role'] === 'Student') {
            if (!in_array($data['grade'], User::GRADES)) {
                $errors['grade'] = 'Select grade.';
            }

            if ($data['detailed_grade'] === '' || strlen($data['detailed_grade']) > 150) {
                $errors['detailed_grade'] = 'Enter detailed grade (maximum 150 characters).';
            }
        }

        if (!in_array($data['status'], User::STATUSES)) {
            $errors['status'] = 'Select account status.';
        }

        $pictureError = $this->pictureError();
        if ($pictureError !== '') {
            $errors['picture'] = $pictureError;
        }

        return $errors;
    }

    private function validatePassword(bool $required): array
    {
        $errors = [];
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        // On an edit form an empty password keeps the old one
        if (!$required && $password === '' && $confirm === '') {
            return $errors;
        }

        if ($password === '') {
            $errors['password'] = 'Enter password.';
        } elseif (strlen($password) < 8 || !preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Password needs at least 8 characters and 1 digit.';
        }

        if ($confirm === '') {
            $errors['confirm_password'] = 'Enter confirm password.';
        } elseif ($password !== $confirm) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        return $errors;
    }

    private function pictureError(): string
    {
        $file = $_FILES['picture'] ?? null;

        // The picture is optional
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return 'Upload failed, error code ' . $file['error'] . '.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            return 'The file is larger than 2 MB.';
        } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            return 'Only JPG, PNG and GIF files are allowed.';
        } elseif (getimagesize($file['tmp_name']) === false) {
            return 'The file is not a real image.';
        }

        return '';
    }

    // Saves a new picture, or clears the saved one when the Remove button was used
    private function savePicture(int $id): void
    {
        $file = $_FILES['picture'] ?? null;

        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $newName = uniqid('pic_') . '.' . strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../public/uploads/pictures/' . $newName)) {
                $this->users->updatePicture($id, $newName);
            }
        } elseif (($_POST['remove_picture'] ?? '') === '1') {
            $this->users->updatePicture($id, null);
        }
    }

    // Admins and coordinators have no grade
    private function withoutUnusedGrade(array $data): array
    {
        if ($data['role'] !== 'Tutor' && $data['role'] !== 'Student') {
            $data['grade'] = '';
            $data['detailed_grade'] = '';
        }

        return $data;
    }

    private function save(array $data): void
    {
        $data = $this->withoutUnusedGrade($data);
        $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $id = $this->users->create($data);
        $this->savePicture($id);
    }

    private function saveChanges(int $id, array $data): void
    {
        $this->users->update($id, $this->withoutUnusedGrade($data));

        if (($_POST['password'] ?? '') !== '') {
            $this->users->updatePassword($id, password_hash($_POST['password'], PASSWORD_DEFAULT));
        }

        $this->savePicture($id);
    }
}
