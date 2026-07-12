<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Encryptor.php';

/**
 * DHANA YA ENCAPSULATION & REPORTING FEATURES:
 * Class hii inafunga (encapsulates) queries za ripoti mbalimbali ili kutoa takwimu 
 * za mfumo wa ClinicCare kulingana na mahitaji ya assignment (Reporting Features).
 */
class Report {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Ripoti ya idadi ya appointments kwa kila mwezi
     */
    public function appointmentsByMonth(): array {
        return $this->db->query(
            "SELECT DATE_FORMAT(date, '%Y-%m') AS month,
                    COUNT(*) AS total,
                    SUM(status='approved')  AS approved,
                    SUM(status='pending')   AS pending,
                    SUM(status='cancelled') AS cancelled,
                    SUM(status='completed') AS completed
             FROM appointments GROUP BY month ORDER BY month DESC LIMIT 12"
        )->fetchAll();
    }

    /**
     * Ripoti ya idadi ya appointments kwa kila Daktari
     */
    public function appointmentsByDoctor(): array {
        return $this->db->query(
            "SELECT d.full_name, d.specialization,
                    COUNT(a.id) AS total,
                    SUM(a.status='approved')  AS approved,
                    SUM(a.status='completed') AS completed
             FROM doctors d LEFT JOIN appointments a ON d.id = a.doctor_id
             GROUP BY d.id ORDER BY total DESC"
        )->fetchAll();
    }

    /**
     * Ripoti ya appointments za hivi karibuni (zenye decryption)
     */
    public function recentAppointments(int $limit = 20): array {
        // Alisahihisha JOIN condition: a.patient_id lazima iunganishwe na p.id (sio p.user_id)
        $stmt = $this->db->prepare(
            "SELECT a.*, d.full_name AS doctor_name, p.full_name AS patient_name
             FROM appointments a
             JOIN doctors d  ON a.doctor_id  = d.id
             JOIN patients p ON a.patient_id = p.id
             ORDER BY a.created_at DESC LIMIT ?"
        );
        $stmt->execute([$limit]);
        $rows = $stmt->fetchAll();
        
        // Decryption ya sababu na jina la mgonjwa
        foreach ($rows as &$row) {
            $row['patient_name'] = Encryptor::decrypt($row['patient_name']);
            $row['reason']       = Encryptor::decrypt($row['reason']);
        }
        return $rows;
    }

    /**
     * Ripoti ya muhtasari wa jumla wa mfumo
     */
    public function getSummary(): array {
        return [
            'patients'     => $this->db->query("SELECT COUNT(*) FROM patients")->fetchColumn(),
            'doctors'      => $this->db->query("SELECT COUNT(*) FROM doctors")->fetchColumn(),
            'appointments' => $this->db->query("SELECT COUNT(*) FROM appointments")->fetchColumn(),
            'completed'    => $this->db->query("SELECT COUNT(*) FROM appointments WHERE status='completed'")->fetchColumn(),
        ];
    }
}