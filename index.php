<?php
include('config.php');

// Filters
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_department = isset($_GET['department']) ? $_GET['department'] : '';
$filter_priority = isset($_GET['priority']) ? $_GET['priority'] : '';
$filter_category = isset($_GET['category']) ? $_GET['category'] : '';
$filter_assigned = isset($_GET['assigned']) ? $_GET['assigned'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'created_at DESC';

// Base query
$query = "SELECT * FROM tickets WHERE 1=1";

// Apply filters
if ($filter_status != '') $query .= " AND current_status='$filter_status'";
if ($filter_department != '') $query .= " AND department='$filter_department'";
if ($filter_priority != '') $query .= " AND priority_level='$filter_priority'";
if ($filter_category != '') $query .= " AND category='$filter_category'";
if ($filter_assigned != '') $query .= " AND it_assigned_to='$filter_assigned'";

// Sorting
$query .= " ORDER BY $sort";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Ticket Dashboard</title>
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
        .filters {
            background: #fff;
            margin: 20px;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .filters select, .filters input {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        table {
            width: calc(100% - 40px);
            margin: 0 20px 40px;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #0078d7;
            color: white;
            cursor: pointer;
        }
        tr:hover {
            background: #f1f9ff;
        }
        .status-open {
            color: #008000;
            font-weight: bold;
        }
        .status-closed {
            color: #d9534f;
            font-weight: bold;
        }
        .add-btn {
            background: #28a745;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px;
            display: inline-block;
        }
        .btn-view {
            background: #0078d7;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }
        .btn-view:hover {
            background: #005bb5;
        }
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            th { display: none; }
            td {
                padding: 10px;
                border: none;
                border-bottom: 1px solid #eee;
            }
            td::before {
                content: attr(data-label);
                font-weight: bold;
                display: block;
                color: #333;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>IT Ticket Dashboard</h1>
    <nav>
        <a href="http://192.168.10.1/">🏠 IT Dashboard</a>
        <a href="http://192.168.10.1/it-ticket/">🎫 IT Ticket Dashboard</a>
        <a href="quick_request.php" class="btn btn-success btn-sm">Quick IT Request</a>
    </nav>
</header>

<div class="filters">
    <form method="GET" action="index.php">
        <label>Status:</label>
        <select name="status">
            <option value="">All</option>
            <option value="Open" <?= ($filter_status=='Open'?'selected':'') ?>>Open</option>
            <option value="Closed" <?= ($filter_status=='Closed'?'selected':'') ?>>Closed</option>
        </select>

        <label>Department:</label>
        <select name="department">
            <option value="">All</option>
            <option value="HR" <?= ($filter_department=='HR'?'selected':'') ?>>HR</option>
            <option value="ENGOPS" <?= ($filter_department=='ENGOPS'?'selected':'') ?>>ENGOPS</option>
            <option value="ENGSUPP" <?= ($filter_department=='ENGSUPP'?'selected':'') ?>>ENGSUPP</option>
            <option value="ACCTNG&ADMIN" <?= ($filter_department=='ACCTNG&ADMIN'?'selected':'') ?>>ACCTNG & ADMIN</option>
            <option value="PROCUREMENT" <?= ($filter_department=='PROCUREMENT'?'selected':'') ?>>PROCUREMENT</option>
        </select>

        <label>Priority:</label>
        <select name="priority">
            <option value="">All</option>
            <option value="Low" <?= ($filter_priority=='Low'?'selected':'') ?>>Low</option>
            <option value="Medium" <?= ($filter_priority=='Medium'?'selected':'') ?>>Medium</option>
            <option value="High" <?= ($filter_priority=='High'?'selected':'') ?>>High</option>
            <option value="Critical" <?= ($filter_priority=='Critical'?'selected':'') ?>>Critical</option>
        </select>

        <label>Category:</label>
        <input type="text" name="category" value="<?= htmlspecialchars($filter_category) ?>">

        <label>Assigned To:</label>
        <select name="assigned">
            <option value="">All</option>
            <option value="Erjo" <?= ($filter_assigned=='Erjo'?'selected':'') ?>>Erjo</option>
            <option value="Josie" <?= ($filter_assigned=='Josie'?'selected':'') ?>>Josie</option>
        </select>

        <button type="submit">Apply Filters</button>
        <a href="index.php" style="margin-left:10px;">Reset</a>
    </form>
</div>

<a href="create_ticket.php" class="add-btn">+ Create New Ticket</a>

<table>
    <thead>
        <tr>
            <th><a href="?sort=ticket_id ASC">Ticket ID</a></th>
            <th><a href="?sort=requested_by ASC">Requested By</a></th>
            <th><a href="?sort=department ASC">Department</a></th>
            <th><a href="?sort=category ASC">Category</a></th>
            <th><a href="?sort=priority_level ASC">Priority</a></th>
            <th><a href="?sort=it_assigned_to ASC">Assigned To</a></th>
            <th><a href="?sort=current_status ASC">Status</a></th>
            <th><a href="?sort=created_at DESC">Created At</a></th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="Ticket ID"><?= htmlspecialchars($row['ticket_id']) ?></td>
                    <td data-label="Requested By"><?= htmlspecialchars($row['requested_by']) ?></td>
                    <td data-label="Department"><?= htmlspecialchars($row['department']) ?></td>
                    <td data-label="Category"><?= htmlspecialchars($row['category']) ?></td>
                    <td data-label="Priority"><?= htmlspecialchars($row['priority_level']) ?></td>
                    <td data-label="Assigned To"><?= htmlspecialchars($row['it_assigned_to']) ?></td>
                    <td data-label="Status" class="status-<?= strtolower($row['current_status']) ?>"><?= htmlspecialchars($row['current_status']) ?></td>
                    <td data-label="Created At"><?= htmlspecialchars($row['created_at']) ?></td>
                    <td data-label="Action">
                        <a href="view_ticket.php?id=<?= urlencode($row['ticket_id']) ?>" class="btn-view">View</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9" style="text-align:center;">No tickets found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
