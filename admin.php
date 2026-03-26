<?php
require_once 'db.php';

// Fetch Enquiries
$enquiriesStmt = $pdo->query("SELECT * FROM enquiries ORDER BY id DESC");
$enquiries = $enquiriesStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Notices
$noticesStmt = $pdo->query("SELECT * FROM notices ORDER BY id DESC");
$notices = $noticesStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KRCT Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background: #f4f6f9; margin: 0; padding: 0; color: #333; }
        .header { background: #0b0f18; color: #00eaff; padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 1.5rem; }
        .header a { color: #fff; text-decoration: none; font-size: 0.9rem; }
        .container { padding: 40px 5%; max-width: 1200px; margin: auto; }
        .card { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 40px; }
        
        h2 { margin-top: 0; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; color: #222; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; font-weight: 600; }
        tr:hover { background-color: #fcfcfc; }
        
        .form-group { margin-bottom: 15px; display: flex; gap: 10px; }
        input[type="text"] { flex: 1; padding: 10px 15px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; font-weight: 600; }
        .btn-primary { background: #00eaff; color: #0b0f18; }
        .btn-primary:hover { background: #00bcd4; }
        .btn-danger { background: #ff4d4f; color: #fff; }
        .btn-danger:hover { background: #d9363e; }
        .empty-state { text-align: center; color: #888; padding: 20px; }
    </style>
</head>
<body>

<div class="header">
    <h1>KRCT Admin Panel</h1>
    <a href="index.html">← Back to Website</a>
</div>

<div class="container">
    
    <!-- Enquiries Section -->
    <div class="card">
        <h2>Admission Enquiries (<?= count($enquiries) ?>)</h2>
        <?php if (count($enquiries) > 0): ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Message</th>
                            <th>Date Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($enquiries as $row): ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['fname']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><strong><?= htmlspecialchars($row['department']) ?></strong></td>
                            <td><?= htmlspecialchars($row['message'] ?: '-') ?></td>
                            <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-state">No enquiries submitted yet.</p>
        <?php endif; ?>
    </div>

    <!-- Notices Section -->
    <div class="card">
        <h2>Manage Notices (Marquee)</h2>
        
        <!-- Add Notice Form -->
        <form action="api/manage_notices.php" method="POST" class="form-group">
            <input type="hidden" name="action" value="add">
            <input type="text" name="message" placeholder="Type a new notice (e.g., Exam dates announced...)" required>
            <button type="submit" class="btn btn-primary">Add Notice</button>
        </form>

        <?php if (count($notices) > 0): ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Notice Message</th>
                            <th>Posted On</th>
                            <th style="width: 100px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($notices as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['message']) ?></td>
                            <td><?= date('M d, Y h:i A', strtotime($row['created_at'])) ?></td>
                            <td>
                                <form action="api/manage_notices.php" method="POST" style="margin:0;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this notice?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-state">No active notices.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
