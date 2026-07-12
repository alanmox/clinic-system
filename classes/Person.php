<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Encryptor.php';

/**
 * DHANA YA ABSTRACTION (Utoaji Mkuu):
 * Class hii imetangazwa kama 'abstract'. Hii inamaanisha huwezi kuitengeneza kama 
 * object ya moja kwa moja ($person = new Person() itafeli).
 * Lengo lake ni kuwa mzazi (Template) kwa class zingine kama Patient na Admin.
 * 
 * DHANA YA ENCAPSULATION (Ufungaji):
 * Properties zote hapa ($id, $username, $email, $role) ziko na access modifier ya 
 * 'protected' ili kulinda zisibadilishwe kiholela nje ya class, bali zipatikane tu 
 * kupitia method za kipekee (getters).
 */
abstract class Person {
    protected int    $id;          // Hii ni user_id kutoka kwenye table ya users
    protected string $username;
    protected string $email;
    protected string $role;
    protected PDO    $db;          // Database connection object iliyofungwa ndani ya class

    public function __construct(int $id, string $username, string $email, string $role) {
        $this->id       = $id;
        $this->username = $username;
        $this->email    = $email;
        $this->role     = $role;
        // Inapata connection ya database kupitia Singleton pattern ya Database class
        $this->db       = Database::getInstance()->getConnection();
    }

    // Getters: Kuruhusu kusoma data (Encapsulation)
    public function getId():       int    { return $this->id; }
    public function getUsername(): string { return $this->username; }
    public function getEmail():    string { return $this->email; }
    public function getRole():     string { return $this->role; }

    /**
     * DHANA YA POLYMORPHISM & ABSTRACTION:
     * Hapa tunafafanua 'abstract methods'. Class yoyote inayorithi kutoka kwa Person 
     * (kama vile Admin na Patient) NI LAZIMA iandike upya (override) method hizi mbili 
     * na kutoa utendaji wake maalum.
     */
    abstract public function getDashboardTitle(): string;
    abstract public function getDashboardStats(): array;

    public function updateEmail(string $newEmail): bool {
        $stmt = $this->db->prepare("UPDATE users SET email = ? WHERE id = ?");
        return $stmt->execute([$newEmail, $this->id]);
    }
}