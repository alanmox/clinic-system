<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Encryptor.php';
require_once __DIR__ . '/../config/config.php';

class Auth {
    private PDO $db;
    private array $errors = [];

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function register(array $data): bool {
        $this->errors = [];
        if (empty($data['username']) || strlen($data['username']) < 3)
            $this->errors[] = 'Username must be at least 3 characters.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))
            $this->errors[] = 'Invalid email address.';
        if (strlen($data['password']) < 6)
            $this->errors[] = 'Password must be at least 6 characters.';
        if ($data['password'] !== $data['confirm_password'])
            $this->errors[] = 'Passwords do not match.';
        if (empty($data['full_name']))
            $this->errors[] = 'Full name is required.';
        if (empty($data['phone']))
            $this->errors[] = 'Phone number is required.';
        if (!empty($this->errors)) return false;

        $stmt = $this->db->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->execute([$data['username'], $data['email']]);
        if ($stmt->fetch()) {
            $this->errors[] = 'Username or email already exists.';
            return false;
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password_hash, role) VALUES (?,?,?,'patient')"
        );
        $stmt->execute([$data['username'], $data['email'], $hashedPassword]);
        $userId = (int)$this->db->lastInsertId();

        $stmt = $this->db->prepare(
            "INSERT INTO patients (user_id, full_name, phone, address) VALUES (?,?,?,?)"
        );
        return $stmt->execute([
            $userId,
            Encryptor::encrypt($data['full_name']),
            Encryptor::encrypt($data['phone']),
            Encryptor::encrypt($data['address'] ?? ''),
        ]);
    }

    /**
     * DHANA YA ENCAPSULATION (Ufungaji):
     * Hapa tunaficha data za ndani kama $errors na kuziruhusu kupatikana tu kwa njia
     * ya method maalum (getErrors). Hii inalinda usalama wa data.
     */
    public function login(string $username, string $password): bool {
        $this->errors = [];
        if (empty($username) || empty($password)) {
            $this->errors[] = 'Username and password are required.';
            return false;
        }
        
        // Kutumia Prepared Statements (PDO) kuzuia SQL Injection
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        // Uhakiki wa password iliyohashiwa
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->errors[] = 'Invalid username or password.';
            return false;
        }
        
        // Session Management (Usimamizi wa Vikao vya Mtumiaji)
        session_regenerate_id(true);
        $_SESSION['user_id']     = $user['id'];
        $_SESSION['username']    = $user['username'];
        $_SESSION['role']        = $user['role'];
        $_SESSION['email']       = $user['email']; // Aliongezwa kwa ajili ya Admin/Patient instantiation
        $_SESSION['logged_in']   = true;
        $_SESSION['last_active'] = time();
        return true;
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . APP_URL . '/index.php');
        exit;
    }

    public static function check(): void {
        if (empty($_SESSION['logged_in'])) {
            header('Location: ' . APP_URL . '/index.php?error=login_required'); exit;
        }
        if (time() - $_SESSION['last_active'] > SESSION_TIMEOUT) {
            session_destroy();
            header('Location: ' . APP_URL . '/index.php?error=session_expired'); exit;
        }
        $_SESSION['last_active'] = time();
    }

    public static function requireAdmin(): void {
        self::check();
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . APP_URL . '/pages/patient/dashboard.php'); exit;
        }
    }

    public static function requirePatient(): void {
        self::check();
        if ($_SESSION['role'] !== 'patient') {
            header('Location: ' . APP_URL . '/pages/admin/dashboard.php'); exit;
        }
    }

    public function getErrors(): array { return $this->errors; }
}