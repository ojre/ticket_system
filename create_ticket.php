<?php
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data safely
    $problem_description = trim($_POST['problem_description']);
    $requested_by = trim($_POST['requested_by']);
    $department = $_POST['department'];
    $category = trim($_POST['category']);
    $subcategory = trim($_POST['subcategory']);
    $priority_level = $_POST['priority_level'];
    $it_assigned_to = $_POST['it_assigned_to'];
    $remarks = trim($_POST['remarks']);

    // Prevent empty submission
    if (empty($problem_description) || empty($requested_by)) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit;
    }

    // Generate unique Ticket ID
    $year = date("y");
    $result = $conn->query("SELECT AUTO_INCREMENT FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tickets'");
    $row = $result->fetch_assoc();
    $next_id = $row['AUTO_INCREMENT'];
    $ticket_id = "IT{$year}-" . str_pad($next_id, 4, "0", STR_PAD_LEFT);

    // Insert record
    $sql = "INSERT INTO tickets 
    (ticket_id, problem_description, requested_by, department, category, subcategory, priority_level, current_status, it_assigned_to, created_at, remarks)
    VALUES 
    ('$ticket_id', '$problem_description', '$requested_by', '$department', '$category', '$subcategory', '$priority_level', 'Open', '$it_assigned_to', NOW(), '$remarks')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
            alert('Ticket created successfully! Ticket ID: $ticket_id');
            window.location.href='index.php';
        </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f8fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            background: #fff;
            margin: 30px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            font-weight: bold;
            margin-top: 15px;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }
        button {
            margin-top: 20px;
            background: #0078d7;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background: #005fa3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Create New IT Ticket</h2>
        <form action="create_ticket.php" method="POST">
            <label>Problem Description *</label>
            <textarea name="problem_description" required></textarea>

            <label>Requested By *</label>
            <input type="text" name="requested_by" required>

            <label>Department</label>
            <select name="department">
                <option value="HR">HR</option>
                <option value="ENGOPS">ENGOPS</option>
                <option value="ENGSUPP">ENGSUPP</option>
                <option value="ACCTNG&ADMIN">ACCTNG & ADMIN</option>
                <option value="PROCUREMENT">PROCUREMENT</option>
            </select>

            <label>Category</label>
            <input type="text" name="category">

            <label>Subcategory</label>
            <input type="text" name="subcategory">

            <label>Priority Level</label>
            <select name="priority_level">
                <option value="Low">Low</option>
                <option value="Medium" selected>Medium</option>
                <option value="High">High</option>
                <option value="Critical">Critical</option>
            </select>

            <label>IT Assigned To</label>
            <select name="it_assigned_to">
                <option value="Erjo">Erjo</option>
                <option value="Josie">Josie</option>
            </select>

            <label>Remarks</label>
            <textarea name="remarks"></textarea>

            <button type="submit">Submit Ticket</button>
        </form>
    </div>
</body>
</html>
