<?php

class User
{
    public const ROLES = ['Admin', 'Area Coordinator', 'Tutor', 'Student'];
    public const STATUSES = ['Active', 'Pending Verification', 'Suspended', 'Rejected'];
    public const GENDERS = ['Male', 'Female'];
    public const GRADES = [
        'Class-01', 'Class-02', 'Class-03', 'Class-04', 'Class-05', 'Class-06', 'Class-07', 'Class-08', 'Class-09', 'Class-10',
        'SSC', 'HSC-1st Year', 'HSC-2nd Year', 'Admission', 'Undergraduate', 'Graduate', 'PHD',
    ];
    public const AREAS = [
        'Barisal' => ['Barguna', 'Barishal', 'Bhola', 'Jhalokathi', 'Patuakhali', 'Pirojpur'],
        'Chittagong' => ['Bandarban', 'Brahmanbaria', 'Chandpur', 'Chittagong', 'Comilla', "Cox's Bazar", 'Feni', 'Khagrachhari', 'Lakshmipur', 'Noakhali', 'Rangamati'],
        'Dhaka' => ['Dhaka', 'Mirpur', 'Dhanmondi', 'Faridpur', 'Gazipur', 'Gopalganj', 'Kishoreganj', 'Madaripur', 'Manikganj', 'Munshiganj', 'Narayanganj', 'Narsingdi', 'Rajbari', 'Shariatpur', 'Tangail'],
        'Khulna' => ['Bagerhat', 'Chuadanga', 'Jashore', 'Jhenaidah', 'Khulna', 'Kushtia', 'Magura', 'Meherpur', 'Narail', 'Satkhira'],
        'Mymensingh' => ['Jamalpur', 'Mymensingh', 'Netrokona', 'Sherpur'],
        'Rajshahi' => ['Bogura', 'Joypurhat', 'Naogaon', 'Natore', 'Chapai Nawabganj', 'Pabna', 'Rajshahi', 'Sirajganj'],
        'Rangpur' => ['Dinajpur', 'Gaibandha', 'Kurigram', 'Lalmonirhat', 'Nilphamari', 'Panchagarh', 'Rangpur', 'Thakurgaon'],
        'Sylhet' => ['Habiganj', 'Moulvibazar', 'Sunamganj', 'Sylhet'],
    ];

    // Every column except the password
    private const COLUMNS = 'id, role, full_name, email, phone, dob, gender, division, area, grade, detailed_grade, picture, status, created_at';

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function search(string $q, string $role, string $status): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, role, full_name, email, phone, division, area, picture, status FROM users
             WHERE (full_name LIKE :name OR email LIKE :email OR phone LIKE :phone)
             AND role LIKE :role AND status LIKE :status
             ORDER BY id'
        );
        $stmt->execute([
            'name' => '%' . $q . '%',
            'email' => '%' . $q . '%',
            'phone' => '%' . $q . '%',
            'role' => $role === '' ? '%' : $role,
            'status' => $status === '' ? '%' : $status,
        ]);
        return $stmt->fetchAll();
    }

    // Tutors and students of one division ('%' means every division)
    public function inDivision(string $division): array
    {
        $stmt = $this->db->prepare(
            'SELECT ' . self::COLUMNS . " FROM users
             WHERE division LIKE :division AND role IN ('Tutor', 'Student')
             ORDER BY full_name"
        );
        $stmt->execute(['division' => $division]);
        return $stmt->fetchAll();
    }

    public function tutorsInDivision(string $division): array
    {
        $stmt = $this->db->prepare(
            'SELECT ' . self::COLUMNS . " FROM users
             WHERE division = :division AND role = 'Tutor'
             ORDER BY id DESC"
        );
        $stmt->execute(['division' => $division]);
        return $stmt->fetchAll();
    }

    // '%' means every role, every status or every division
    public function count(string $role, string $status, string $division): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM users WHERE role LIKE :role AND status LIKE :status AND division LIKE :division'
        );
        $stmt->execute(['role' => $role, 'status' => $status, 'division' => $division]);
        return $stmt->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT ' . self::COLUMNS . ' FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findByLogin(string $login): ?array
    {
        $stmt = $this->db->prepare('SELECT id, password, status FROM users WHERE email = :email OR phone = :phone');
        $stmt->execute(['email' => $login, 'phone' => $login]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function emailTaken(string $email, int $exceptId): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = :email AND id <> :id');
        $stmt->execute(['email' => $email, 'id' => $exceptId]);
        return $stmt->fetchColumn() > 0;
    }

    public function phoneTaken(string $phone, int $exceptId): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE phone = :phone AND id <> :id');
        $stmt->execute(['phone' => $phone, 'id' => $exceptId]);
        return $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (role, full_name, email, phone, dob, gender, division, area, grade, detailed_grade, status, password)
             VALUES (:role, :full_name, :email, :phone, :dob, :gender, :division, :area, :grade, :detailed_grade, :status, :password)'
        );
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE users SET role = :role, full_name = :full_name, email = :email, phone = :phone, dob = :dob, gender = :gender,
             division = :division, area = :area, grade = :grade, detailed_grade = :detailed_grade, status = :status WHERE id = :id'
        );
        return $stmt->execute($data);
    }

    public function updatePassword(int $id, string $hash): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
        return $stmt->execute(['password' => $hash, 'id' => $id]);
    }

    public function updatePicture(int $id, ?string $picture): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET picture = :picture WHERE id = :id');
        return $stmt->execute(['picture' => $picture, 'id' => $id]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
