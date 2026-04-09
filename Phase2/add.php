<?php
require 'includes/auth.php';
require 'includes/connect.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$firstName = '';
$lastName = '';
$position = '';
$skills = '';
$email = '';
$phone = '';
$bio = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    if ($firstName === '') $errors[] = 'First name is required.';
    if ($lastName === '') $errors[] = 'Last name is required.';
    if ($position === '') $errors[] = 'Current position is required.';
    if ($skills === '') $errors[] = 'Skills are required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($phone === '') $errors[] = 'Phone is required.';
    if ($bio === '') $errors[] = 'Bio is required.';

    $resumeFile = null;

    if (!empty($_FILES['resume_file']['name'])) {
        $fileName = basename($_FILES['resume_file']['name']);
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx'];

        if (!in_array($extension, $allowed)) {
            $errors[] = 'Only PDF, DOC, and DOCX files are allowed.';
        } else {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            $resumeFile = time() . '_' . $fileName;
            $targetPath = 'uploads/' . $resumeFile;

            if (!move_uploaded_file($_FILES['resume_file']['tmp_name'], $targetPath)) {
                $errors[] = 'File upload failed.';
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO resume_data (user_id, first_name, last_name, current_position, skills, email, phone, bio, file_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $_SESSION['user_id'],
            $firstName,
            $lastName,
            $position,
            $skills,
            $email,
            $phone,
            $bio,
            $resumeFile
        ]);

        $_SESSION['message'] = 'Resume added successfully.';
        header('Location: index.php');
        exit;
    }
}

require 'includes/header.php';
?>

<h2 class="mb-4">Add Resume</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">First Name</label>
        <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Current Position</label>
        <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($position, ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Skills</label>
        <input type="text" name="skills" class="form-control" value="<?= htmlspecialchars($skills, ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="4" required><?= htmlspecialchars($bio, ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Resume File</label>
        <input type="file" name="resume_file" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Add Resume</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require 'includes/footer.php'; ?>
