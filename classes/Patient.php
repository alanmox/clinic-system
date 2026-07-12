<?php
require_once __DIR__ . '/Person.php';

/**
 * DHANA YA INHERITANCE (Kurithi):
 * Class ya Patient inarithi mali na tabia zote kutoka kwa class ya Person kwa kutumia 
 * neno 'extends'. Hii inaepusha kurudia kuandika code sawa za uunganishaji wa database 
 * na getters za mtumiaji ($id, $username, $email, $role).
 */
class Patient extends Person {
    // DHANA YA ENCAPSULATION (Ufungaji):
    // Data za mgonjwa zinalindwa kama private na kupatikana tu kwa kupitia getters maalum.
    private int    $patientId; // Primary key ya table ya patients (p.id)
    private string $fullName;  // Plain text baada ya kufanyiwa decryption
    private string $phone;     // Plain text baada ya kufanyiwa decryption
    private string $address;   // Plain text baada ya kufanyiwa decryption

    /**
     * CONSTRUCTOR:
     * Method inayojiendesha yenyewe mgonjwa anapoundwa.
     * Inapokea zote: userId (kwa ajili ya Person class) na patientId (kwa ajili ya appointments).
     */
    public function __construct(int $userId, int $patientId, string $username, string $email,
                                string $fullName, string $phone, string $address) {
        // Kuita constructor ya mzazi (Person) kwa kutumia parent::
        parent::__construct($userId, $username, $email, 'patient');
        $this->patientId = $patientId;
        
        // DHANA YA DECRYPTION (Fumbua data kulingana na maelekezo ya Assignment):
        $this->fullName = Encryptor::decrypt($fullName);
        $this->phone    = Encryptor::decrypt($phone);
        $this->address  = Encryptor::decrypt($address);
    }

    // Getters kwa ajili ya Encapsulation
    public function getPatientId(): int    { return $this->patientId; }
    public function getFullName():  string { return $this->fullName; }
    public function getPhone():     string { return $this->phone; }
    public function getAddress():   string { return $this->address; }

    /**
     * DHANA YA POLYMORPHISM (Njia Nyingi / Method Overriding):
     * Hapa tunaandika upya (override) method za getDashboardTitle na getDashboardStats
     * zilizotangazwa kwenye abstract class ya Person.
     */
    public function getDashboardTitle(): string { 
        return 'Patient Dashboard'; 
    }

    public function getDashboardStats(): array {
        // Query rahisi na iliyonyooka bila joins zisizo na lazima
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total,
                    SUM(status='pending') AS pending,
                    SUM(status='approved') AS approved,
                    SUM(status='cancelled') AS cancelled
             FROM appointments
             WHERE patient_id = ?"
        );
        $stmt->execute([$this->patientId]);
        return $stmt->fetch();
    }

    /**
     * CRUD: CREATE (Kuandikisha Appointment Mpya)
     */
    public function bookAppointment(int $doctorId, string $date, string $time, string $reason): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO appointments (patient_id, doctor_id, date, time, reason, status)
             VALUES (?, ?, ?, ?, ?, 'pending')"
        );
        // Tunahakikisha reason imesimbwa (Encrypted) kabla ya kuhifadhiwa ili kukidhi usalama wa data wa 3NF/CBE Assignment
        return $stmt->execute([$this->patientId, $doctorId, $date, $time, Encryptor::encrypt($reason)]);
    }

    /**
     * CRUD: READ (Kusoma Appointments za Mgonjwa)
     */
    public function getAppointments(): array {
        $stmt = $this->db->prepare(
            "SELECT a.*, d.full_name AS doctor_name, d.specialization
             FROM appointments a
             JOIN doctors d ON a.doctor_id = d.id
             WHERE a.patient_id = ?
             ORDER BY a.date DESC, a.time DESC"
        );
        $stmt->execute([$this->patientId]);
        $rows = $stmt->fetchAll();
        // Kufumbua sababu (Reason) iliyosimbwa kwa kila row iliyochukuliwa
        foreach ($rows as &$row) {
            $row['reason'] = Encryptor::decrypt($row['reason']);
        }
        return $rows;
    }

    /**
     * CRUD: UPDATE/DELETE (Kusitisha Appointment ambayo bado haijaidhinishwa)
     */
    public function cancelAppointment(int $appointmentId): bool {
        $stmt = $this->db->prepare(
            "UPDATE appointments SET status='cancelled'
             WHERE id=? AND patient_id=? AND status='pending'"
        );
        return $stmt->execute([$appointmentId, $this->patientId]);
    }

    /**
     * CRUD: UPDATE (Kusasisha Wasifu wa Mgonjwa)
     */
    public function updateProfile(string $fullName, string $phone, string $address): bool {
        $stmt = $this->db->prepare(
            "UPDATE patients SET full_name=?, phone=?, address=? WHERE user_id=?"
        );
        // Kusimba data kabla ya kuandika kwenye database (Encryption at Rest)
        return $stmt->execute([
            Encryptor::encrypt($fullName),
            Encryptor::encrypt($phone),
            Encryptor::encrypt($address),
            $this->id // $this->id ni user_id iliyorithiwa kutoka Person class
        ]);
    }
}