<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="index.php" class="navbar-brand">CONTACT <span>INFORMATION</span></a>
        <a href="index.php" class="navbar-link">+ Add New</a>
    </div>
</nav>

<div class="container">

    <div class="top-bar">
        <div class="page-heading" style="margin-bottom:0">
            <h1>Transaction Records</h1>
            <p><?= count($rows) ?> record<?= count($rows) !== 1 ? 's' : '' ?> found</p>
        </div>
        <a href="index.php" class="btn btn-primary">+ Add New</a>
    </div>

    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>username</th>
                    <th>password</th>
                    <th>email</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rows) === 0): ?>
                    <tr class="empty-row">
                        <td colspan="6">No transactions yet. <a href="index.php">Add one now</a>.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($rows as $row): ?>
                <tr>
                    <td class="td-id"><?= htmlspecialchars($row['id']) ?></td>
                    <td class="td-username"><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td>
                        <div class="action-links">
                            <a class="link-edit"
                               href="update.php?id=<?= $row['id'] ?>">Edit</a>
                            <a class="link-delete"
                               href="delete.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Delete this record?')">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
