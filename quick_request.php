<?php
include('config.php');

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $problem_description = $_POST['problem_description'];
    $requested_by = $_POST['requested_by'];
    $department = $_POST['department'];
    $priority_level = $_POST['priority_level'];

    // Generate ticket ID format: IT25-###
    $year = date('y');
    $result = $conn->query("SELECT COUNT(*) AS count FROM tickets");
    $row = $result->fetch_assoc();
    $count = $row['count'] + 1;
    $ticket_id = "IT$year-" . $count;

    $sql = "INSERT INTO tickets (ticket_id, problem_description, requested_by, department, category, current_status, priority_level)
            VALUES ('$ticket_id', '$problem_description', '$requested_by', '$department', 'General', 'Open', '$priority_level')";

    if ($conn->query($sql) === TRUE) {
        $message = "✅ Ticket successfully created! Your Ticket ID: $ticket_id";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quick IT Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 p-4 bg-white shadow rounded" style="max-width:600px;">
    <h3 class="mb-3 text-center">Quick IT Request</h3>

    <?php if ($message): ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" name="requested_by" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department" class="form-select" required>
                <option value="">-- Select Department --</option>
                <option value="HR">HR</option>
                <option value="ENGOPS">Engineering</option>
                <option value="ENGSUPP">Engineering Support</option>
                <option value="ACCTG&ADMIN">Accounting & Admin</option>
                <option value="PROC">Procurement</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Problem Description</label>
            <textarea name="problem_description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Priority Level</label>
            <select name="priority_level" class="form-select" required>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
                <option value="Critical">Critical</option>
            </select>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Submit Request</button>
        </div>
    </form>

    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-outline-secondary btn-sm">Back to IT Dashboard</a>
    </div>
</div>

</body>
</html>
