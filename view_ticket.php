<?php
include('config.php');

if (!isset($_GET['id'])) {
    echo "<p>No ticket selected.</p>";
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM tickets WHERE ticket_id = '$id'";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    echo "<p>Ticket not found.</p>";
    exit;
}

$ticket = $result->fetch_assoc();

// Handle Update
if (isset($_POST['update_ticket'])) {
    $status = $conn->real_escape_string($_POST['status']);
    $remarks = $conn->real_escape_string($_POST['remarks']);

    $update = "UPDATE tickets SET current_status='$status', remarks='$remarks' WHERE ticket_id='$id'";
    if ($conn->query($update)) {
        echo "<script>alert('Ticket updated successfully!'); window.location.href='view_ticket.php?id=$id';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating ticket: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Ticket #<?= htmlspecialchars($ticket['ticket_id']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        header {
            background: #0078d7;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            font-size: 22px;
            margin: 0;
        }
        nav a {
            color: white;
            margin-left: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            max-width: 900px;
            background: #fff;
            margin: 30px auto;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 25px;
        }
        h2 {
            color: #0078d7;
            border-bottom: 2px solid #0078d7;
            padding-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            width: 200px;
            background: #f1f9ff;
            color: #333;
        }
        textarea, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 5px;
            font-size: 14px;
        }
        .btn {
            background: #0078d7;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 16px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn:hover {
            background: #005bb5;
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #545b62;
        }
        .remarks-box {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<header>
    <h1>IT Ticket Dashboard</h1>
    <nav>
        <a href="index.php">🎫 Back to Tickets</a>
        <a href="quick_request.php">⚡ Quick Request</a>
    </nav>
</header>

<div class="container">
    <h2>Ticket Details #<?= htmlspecialchars($ticket['ticket_id']) ?></h2>
    <table>
        <tr><th>Requested By</th><td><?= htmlspecialchars($ticket['requested_by']) ?></td></tr>
        <tr><th>Department</th><td><?= htmlspecialchars($ticket['department']) ?></td></tr>
        <tr><th>Category</th><td><?= htmlspecialchars($ticket['category']) ?></td></tr>
        <tr><th>Priority Level</th><td><?= htmlspecialchars($ticket['priority_level']) ?></td></tr>
        <tr><th>Assigned To</th><td><?= htmlspecialchars($ticket['it_assigned_to']) ?></td></tr>
        <tr><th>Status</th><td><?= htmlspecialchars($ticket['current_status']) ?></td></tr>
        <tr><th>Date Created</th><td><?= htmlspecialchars($ticket['created_at']) ?></td></tr>
        <tr><th>Remarks</th><td><?= nl2br(htmlspecialchars($ticket['remarks'])) ?></td></tr>
    </table>

    <div class="remarks-box">
        <h3>Update Ticket</h3>
        <form method="POST" action="">
            <label>Status:</label>
            <select name="status" required>
                <option value="Open" <?= ($ticket['current_status']=='Open'?'selected':'') ?>>Open</option>
                
                <option value="Closed" <?= ($ticket['current_status']=='Closed'?'selected':'') ?>>Closed</option>
            </select><br><br>

            <label>Remarks:</label>
            <textarea name="remarks" rows="4"><?= htmlspecialchars($ticket['remarks']) ?></textarea><br><br>

            <button type="submit" name="update_ticket" class="btn">Update Ticket</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

</body>
</html>
