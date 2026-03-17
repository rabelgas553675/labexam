<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="index.php" class="navbar-brand">LOGIN <span>INFORMATION</span></a>
        <a href="read.php" class="navbar-link">View Records</a>
    </div>
</nav>

<div class="container-sm">

    <a href="read.php" class="back-link">← Back to records</a>

    <div class="page-heading">
        <h1>Add New CONTACT</h1>
        <p>Enter the details below.</p>
    </div>

    <?php if (!empty($_GET['error'])): ?>
        <div class="alert alert-error">
            ⚠ <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="post" action="create.php">

            <div class="form-group">
                <label class="form-label" for="username">USERNAME</label>
                <input class="form-input" type="text" id="username" name="username"
                       required placeholder="username">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">password</label>
                <input class="form-input" type="password" id="password" name="password"
                required placeholder="password">
            </div>

            <div class="form-group">
                <label class="form-label" for="username">Email</label>
                <input class="form-input" type="text" id="email" name="email"
                       required placeholder="email">
            </div>

            <hr class="divider">

            <button type="submit" class="btn btn-primary btn-full">
                Save CONTACT
            </button>

        </form>
    </div>

</div>
</body>
</html>
