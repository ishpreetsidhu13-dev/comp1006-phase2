<?php
session_start();
require 'includes/auth.php';
require 'includes/connect.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$errors = [];

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    die('User not found.');
}

$fullName = $user['full_name'];
$email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }

    if (empty($errors)) {
        $update = $pdo->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
        $update->execute([$fullName, $email, $userId]);

        $_SESSION['user_name'] = $fullName;
        $_SESSION['message'] = 'Account updated successfully.';
        header('Location: account.php');
        exit;
    }
}

require 'includes/header.php';
?>

<h2 class="mb-4">My Account</h2>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Account</button>
    <a href="delete_account.php" class="btn btn-danger" onclick="return confirm('Delete your account? This will also delete your resumes.')">Delete Account</a>
</form>

<?php require 'includes/footer.php'; ?>
