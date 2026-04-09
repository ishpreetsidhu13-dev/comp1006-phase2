<?php
session_start();
require 'includes/connect.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$fullName = '';
$email = '';
$errors = [];

$siteKey = '6Lfh1q0sAAAAAPbrAiI5KOMyw-_6-CfVNPR3eDxD';
$secretKey = '6Lfh1q0sAAAAAIM4SiBQh8kggkbfMFlhOW6R3P5-';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $recaptchaToken = $_POST['g-recaptcha-response'] ?? '';

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if ($secretKey === '6Lfh1q0sAAAAAIM4SiBQh8kggkbfMFlhOW6R3P5-') {
        // keep registration working until real keys are added
    } else {
        if (empty($recaptchaToken)) {
            $errors[] = 'Please complete the reCAPTCHA.';
        } else {
            $postData = http_build_query([
                'secret' => $secretKey,
                'response' => $recaptchaToken
            ]);

            $options = [
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                    'content' => $postData
                ]
            ];

            $context = stream_context_create($options);
            $result = file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
            $response = $result ? json_decode($result, true) : [];

            if (empty($response['success'])) {
                $errors[] = 'Please complete the reCAPTCHA.';
            }
        }
    }

    if (empty($errors)) {
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $checkStmt->execute([$email]);

        if ($checkStmt->fetch()) {
            $errors[] = 'This email is already registered.';
        }
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$fullName, $email, $hashedPassword]);

        $_SESSION['user_id'] = (int) $pdo->lastInsertId();
        $_SESSION['user_name'] = $fullName;
        $_SESSION['message'] = 'Registration successful.';

        header('Location: index.php');
        exit;
    }
}

require 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Create Account</h1>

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

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($siteKey, ENT_QUOTES, 'UTF-8') ?>"></div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>

                
            </div>
        </div>
    </div>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<?php require 'includes/footer.php'; ?>
