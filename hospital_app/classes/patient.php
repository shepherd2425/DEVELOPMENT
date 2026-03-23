<?php
require_once __DIR__ . "/person.php";

class Patient extends Person {
    private $id;

    public function __construct(string $name, string $phone) {
        parent::__construct($name, $phone);
    }

    // Save patient to DB
    public function save(PDO $conn): bool {
        try {
            $query = "INSERT INTO patients (name, phone) VALUES (:name, :phone)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(":name", $this->name, PDO::PARAM_STR);
            $stmt->bindParam(":phone", $this->phone, PDO::PARAM_STR);

            if ($stmt->execute()) {
                $this->id = $conn->lastInsertId();
                return true;
            }
            return false;
        } catch (PDOException $e) {
            throw new Exception("Failed to save patient: " . $e->getMessage());
        }
    }

    public function getId(): ?int {
        return $this->id;
    }

    // Display functions
    public function displayDetails(): string {
        return "Patient: {$this->name}, Phone: {$this->phone}";
    }

    public function displayAdminView(): string {
        return "ADMIN VIEW → ID: {$this->id}, Name: {$this->name}, Phone: {$this->phone}";
    }

    public function displayReceptionView(): string {
        return "RECEPTION VIEW → Name: {$this->name}";
    }

    // Fetch all patients
    public static function getAll(PDO $conn): array {
        try {
            $query = "SELECT * FROM patients";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Failed to fetch patients: " . $e->getMessage());
        }
    }
}
?>