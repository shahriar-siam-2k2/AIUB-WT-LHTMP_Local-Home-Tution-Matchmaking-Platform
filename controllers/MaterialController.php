<?php

class MaterialController
{
    private Material $materials;

    public function __construct(Material $materials)
    {
        $this->materials = $materials;
    }

    // The tutor manages the own files, the student searches all files
    public function index(): void
    {
        requireRole(['Tutor', 'Student']);

        if ($_SESSION['user']['role'] === 'Student') {
            require __DIR__ . '/../views/materials/search.php';
            return;
        }

        $materials = $this->materials->forTutor($_SESSION['user']['id']);
        require __DIR__ . '/../views/materials/index.php';
    }

    public function searchJson(): void
    {
        requireJsonRole(['Student']);
        $q = trim($_GET['q'] ?? '');
        $subject = trim($_GET['subject'] ?? '');
        sendJson($this->materials->search($q, $subject));
    }

    public function create(): void
    {
        requireRole(['Tutor']);
        $errors = [];
        $old = ['title' => '', 'subject' => '', 'grade' => '', 'type' => '', 'notes' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'title' => trim($_POST['title'] ?? ''),
                'subject' => trim($_POST['subject'] ?? ''),
                'grade' => trim($_POST['grade'] ?? ''),
                'type' => trim($_POST['type'] ?? ''),
                'notes' => trim($_POST['notes'] ?? ''),
            ];
            $errors = $this->validate($old);

            if (!$errors) {
                $file = $_FILES['file'];
                $newName = uniqid('mat_') . '.' . strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../public/uploads/materials/' . $newName)) {
                    $data = $old;
                    $data['file_name'] = $newName;
                    $data['file_size'] = $file['size'];
                    $this->materials->create($_SESSION['user']['id'], $data);
                    header('Location: index.php?action=materials&success=created');
                    exit;
                }

                $errors['file'] = 'Sorry, there was an error uploading your file.';
            }
        }

        require __DIR__ . '/../views/materials/create.php';
    }

    public function download(): void
    {
        requireRole(['Tutor', 'Student']);
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $material = $id ? $this->materials->find($id) : null;

        if (!$material) {
            http_response_code(404);
            exit('Study material not found.');
        }

        if ($_SESSION['user']['role'] === 'Student') {
            $this->materials->addDownload($material['id']);
        }

        header('Location: uploads/materials/' . $material['file_name']);
        exit;
    }

    public function delete(): void
    {
        requireRole(['Tutor']);
        requirePost();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $material = $id ? $this->materials->find($id) : null;

        if (!$material || $material['tutor_id'] !== $_SESSION['user']['id']) {
            http_response_code(404);
            exit('Study material not found.');
        }

        $this->materials->delete($material['id']);
        header('Location: index.php?action=materials&success=deleted');
        exit;
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['title'] === '' || strlen($data['title']) > 150) {
            $errors['title'] = 'Material title is required (maximum 150 characters).';
        }

        if (!in_array($data['subject'], Material::SUBJECTS)) {
            $errors['subject'] = 'Subject is required.';
        }

        if (!in_array($data['grade'], Material::GRADES)) {
            $errors['grade'] = 'Target grade is required.';
        }

        if (!in_array($data['type'], Material::TYPES)) {
            $errors['type'] = 'Category is required.';
        }

        if ($data['notes'] === '' || strlen($data['notes']) > 500) {
            $errors['notes'] = 'Description is required (maximum 500 characters).';
        }

        $file = $_FILES['file'] ?? null;

        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            $errors['file'] = 'Choose a file to upload.';
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $errors['file'] = 'Upload failed, error code ' . $file['error'] . '.';
        } elseif ($file['size'] > 10 * 1024 * 1024) {
            $errors['file'] = 'The file is larger than 10 MB.';
        } elseif (!in_array(strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)), ['pdf', 'docx', 'pptx', 'zip'])) {
            $errors['file'] = 'Only PDF, DOCX, PPTX and ZIP files are allowed.';
        }

        return $errors;
    }
}
