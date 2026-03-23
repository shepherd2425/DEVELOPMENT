<?php
class Appointment {
    private $conn;           // PDO connection
    private $patient_id;
    private $appointment_date;
    private $doctor_name;

    // Constructor expects PDO object
    public function __construct(PDO $dbConnection) {
        $this->conn = $dbConnection;
    }

    // Set the details of the appointment
    public function setDetails($patient_id, $appointment_date, $doctor_name) {
        $this->patient_id = $patient_id;
        $this->appointment_date = $appointment_date;
        $this->doctor_name = $doctor_name;
    }

    // Book the appointment
    public function book() {
        if (!($this->conn instanceof PDO)) {
            throw new Exception("Invalid database connection");
        }

        $query = "INSERT INTO appointments (patient_id, appointment_date, doctor_name)
                  VALUES (:patient_id, :appointment_date, :doctor_name)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":patient_id", $this->patient_id);
        $stmt->bindParam(":appointment_date", $this->appointment_date);
        $stmt->bindParam(":doctor_name", $this->doctor_name);

        return $stmt->execute();
    }
}
?>