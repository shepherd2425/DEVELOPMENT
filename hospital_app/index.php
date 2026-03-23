<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/classes/person.php";
require_once __DIR__ . "/classes/patient.php";
require_once __DIR__ . "/classes/appointment.php";

$messages = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);

    if ($name === "" || $phone === "") {
        $messages[] = ['type' => 'error', 'text' => 'All fields are required.'];
    } else {
        try {
            $patient = new Patient($name, $phone);
            $patient->save($conn);

            $appointment = new Appointment($conn);
            $appointment->setDetails($patient->getId(), date('Y-m-d H:i:s'), 'Dr. Smith');
            $appointment->book();

            $messages[] = ['type' => 'success', 'text' => 'Appointment booked successfully.'];
        } catch (Exception $e) {
            $messages[] = ['type' => 'error', 'text' => $e->getMessage()];
        }
    }
}

try {
    $patients = Patient::getAll($conn);
} catch (Exception $e) {
    $messages[] = ['type' => 'error', 'text' => $e->getMessage()];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hospital Management App</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f7f8;
        margin: 0;
        padding: 0;
        color: #333;
    }

    header {
        background-color: #007bff;
        color: white;
        padding: 20px 0;
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        letter-spacing: 1px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .container {
        max-width: 900px;
        margin: 30px auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2 {
        color: #007bff;
        margin-bottom: 15px;
        border-bottom: 2px solid #007bff;
        padding-bottom: 5px;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-bottom: 30px;
    }

    form label {
        font-weight: bold;
        margin-bottom: 5px;
    }

    form input {
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 16px;
        width: 100%;
        box-sizing: border-box;
    }

    form button {
        background-color: #28a745;
        color: white;
        padding: 12px;
        border: none;
        font-size: 16px;
        cursor: pointer;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    form button:hover {
        background-color: #218838;
    }

    .messages p {
        padding: 12px;
        border-radius: 5px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .messages .success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .messages .error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    table, th, td {
        border: 1px solid #ccc;
    }

    th, td {
        padding: 12px;
        text-align: left;
    }

    th {
        background-color: #007bff;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    footer {
        text-align: center;
        padding: 20px;
        margin-top: 30px;
        font-size: 14px;
        color: #666;
    }

</style>
</head>
<body>
<header>
   UDOM Hospital Management System
</header>

<div class="container">
    <h2>Book an Appointment wth our Doctors</h2>

    <div class="messages">
        <?php if (!empty($messages)): ?>
            <?php foreach ($messages as $msg): ?>
                <p class="<?= $msg['type'] === 'error' ? 'error' : 'success' ?>">
                    <?= htmlspecialchars($msg['text']) ?>
                </p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <form method="POST">
        <label for="name">Patient Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter full name" required>

        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" placeholder="Enter phone number" required>

        <button type="submit">Book Appointment</button>
    </form>

    <h2>All Patients</h2>
    <?php if (!empty($patients)): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
            </tr>
            <?php foreach ($patients as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['id']) ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['phone']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No patients found.</p>
    <?php endif; ?>
</div>

<footer>
    &copy; <?= date("Y") ?> Hospital Management System. All Rights Reserved.
</footer>
</body>
</html>