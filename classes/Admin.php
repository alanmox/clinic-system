<?php
require_once __DIR__ . '/Person.php';

/**
 * DHANA YA INHERITANCE (Kurithi):
 * Class ya Admin inarithi kutoka kwa Person kwa kutumia neno la kipekee 'extends'.
 * Inapata uwezo wote wa kusoma users table na kufanya kazi na database.
 */
class Admin extends Person {

    /**
     * CONSTRUCTOR:
     * Inapokea maelezo ya Admin na kuyatuma kwa parent constructor (Person).
     */
    public function __construct(int $id, string $username, string $email) {
        parent::__construct($id, $username, $email, 'admin');
    }

    /**
     * DHANA YA POLYMORPHISM (Method Overriding):
     * Kuandika upya method ya getDashboardTitle iliyopo kwenye mzazi (Person).
     */
    public function getDashboardTitle(): string { 
        return 'Admin Dashboard'; 
    }

    /**
     * DHANA YA POLYMORPHISM:
     * Kuandika upya method ya getDashboardStats kwa kurejesha takwimu za Admin.
     */
    public function getDashboardStats(): array {
        $stats = [];
        $queries = [
            'total_patients'     => "SELECT COUNT(*) FROM patients",
            'total_doctors'      => "SELECT COUNT(*) FROM doctors",
            'total_appointments' => "SELECT COUNT(*) FROM appointments",
            'pending'            => "SELECT COUNT(*) FROM appointments WHERE status='pending'",
            'approved'           => "SELECT COUNT(*) FROM appointments WHERE status='approved'",
            'cancelled'          => "SELECT COUNT(*) FROM appointments WHERE status='cancelled'",
        ];
        foreach ($queries as $key => $sql) {
            $stats[$key] = $this->db->query($sql)->fetchColumn();
        }
        return $stats;
    }

    /**
     * CRUD: CREATE (Kuongeza Daktari Mpya)
     */
    public function addDoctor(string $name, string $spec, string $days, string $phone): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO doctors (full_name, specialization, available_days, phone) VALUES (?,?,?,?)"
        );
        return $stmt->execute([$name, $spec, $days, $phone]);
    }

    /**
     * CRUD: UPDATE (Kuhariri Taarifa za Daktari)
     */
    public function updateDoctor(int $id, string $name, string $spec, string $days, string $phone): bool {
        $stmt = $this->db->prepare(
            "UPDATE doctors SET full_name=?, specialization=?, available_days=?, phone=? WHERE id=?"
        );
        return $stmt->execute([$name, $spec, $days, $phone, $id]);
    }

    /**
     * CRUD: DELETE (Kufuta Daktari)
     */
    public function deleteDoctor(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM doctors WHERE id=?");
        return $stmt->execute([$id]);
    }

    /**
     * CRUD: READ (Kusoma Madaktari Wote)
     */
    public function getAllDoctors(): array {
        return $this->db->query("SELECT * FROM doctors ORDER BY full_name")->fetchAll();
    }

    /**
     * CRUD: READ (Kusoma na Kufumbua Appointments Zote)
     */
    public function getAllAppointments(string $filter = ''): array {
        $sql = "SELECT a.*, d.full_name AS doctor_name, d.specialization,
                       p.full_name AS patient_name, u.username
                FROM appointments a
                JOIN doctors d  ON a.doctor_id  = d.id
                JOIN patients p ON a.patient_id = p.id
                JOIN users u ON p.user_id = u.id
                WHERE 1=1";
        $params = [];
        if (!empty($filter)) { 
            $sql .= " AND a.status = ?"; 
            $params[] = $filter; 
        }
        $sql .= " ORDER BY a.date DESC, a.time DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        
        // DHANA YA DECRYPTION (Kufungua taarifa zilizosimbwa kabla ya kuzionyesha kwa Admin aliyeidhinishwa)
        foreach ($rows as &$row) {
            $row['reason']       = Encryptor::decrypt($row['reason']);
            $row['patient_name'] = Encryptor::decrypt($row['patient_name']);
        }
        return $rows;
    }

    /**
     * CRUD: UPDATE (Kuidhinisha au Kusitisha Appointment kama Admin)
     */
    public function updateAppointmentStatus(int $id, string $status): bool {
        $allowed = ['pending','approved','cancelled','completed'];
        if (!in_array($status, $allowed)) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    /**
     * CRUD: READ (Kusoma na Kufumbua Wagonjwa Wote)
     */
    public function getAllPatients(): array {
        $stmt = $this->db->query(
            "SELECT p.*, u.username, u.email, u.created_at
             FROM patients p JOIN users u ON p.user_id = u.id
             ORDER BY u.created_at DESC"
        );
        $rows = $stmt->fetchAll();
        
        // Decrypt kila row ili kumruhusu Admin aliyeidhinishwa kusoma wasifu wa wagonjwa
        foreach ($rows as &$row) {
            $row['full_name'] = Encryptor::decrypt($row['full_name']);
            $row['phone']     = Encryptor::decrypt($row['phone']);
            $row['address']   = Encryptor::decrypt($row['address']);
        }
        return $rows;
    }
}