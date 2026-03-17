<?php
require 'db.php';
require 'functions.php';

if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    redirectTo("read.php");
}

$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username  = trim($_POST['username']);
    $password = $_POST['password'];
    $email   = $_POST['email'];

    if (!validateNumber($password)) {
        $error = "password must be a non-negative number.";
    } elseif (!validateNumber($email)) {
        $error = "Quantity must be a non-negative number.";
    } elseif (empty($iusernametem)) {
        $error = "username name cannot be empty.";
       
        $sql = "UPDATE CONTACT
                SET username=:username, password=:password, email=:email
                WHERE id=:id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username'  => $username,
            ':password' => $password,
            ':email'   => $email,
            ':id'    => $id
        ]);

        redirectTo("read.php");
    }
}

$stmt = $pdo->prepare("SELECT * FROM CONTACT WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) { redirectTo("read.php"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="index.php" class="navbar-brand">PDO <span>Transactions</span></a>
        <a href="read.php" class="navbar-link">View Records</a>
    </div>
</nav>

<div class="container-sm">

    <a href="read.php" class="back-link">← Back to records</a>

    <div class="page-heading">
        <h1>Edit Transaction</h1>
        <p>Record ID: #<?= $id ?></p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            ⚠ <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="post">

            <div class="form-group">
                <label class="form-label" for="item">Item Name</label>
                <input class="form-input" type="text" id="item" name="item" required
                       value="<?= htmlspecialchars($data['item']) ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="price">Price (₱)</label>
                <input class="form-input" type="number" id="price" name="price"
                       required min="0" step="0.01"
                       value="<?= htmlspecialchars($data['price']) ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="qty">Quantity</label>
                <input class="form-input" type="number" id="qty" name="qty"
                       required min="0"
                       value="<?= htmlspecialchars($data['qty']) ?>">
            </div>

            <hr class="divider">

            <button type="submit" class="btn btn-blue btn-full">
                Update Transaction
            </button>

        </form>
    </div>

</div>
</body>
</html>
