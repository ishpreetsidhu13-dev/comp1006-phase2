<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Builder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Resume Builder</a>

        <div class="ms-auto">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php" class="btn btn-light btn-sm me-2">Home</a>
                <a href="add.php" class="btn btn-light btn-sm me-2">Add Resume</a>
                <a href="account.php" class="btn btn-light btn-sm me-2">My Account</a>
                <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-light btn-sm me-2">Login</a>
                <a href="register.php" class="btn btn-light btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container mt-4">
