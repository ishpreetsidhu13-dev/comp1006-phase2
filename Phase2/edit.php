<?php
require 'includes/auth.php';
require 'includes/connect.php';
require 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die('Invalid resume ID.');
}

$stmt = $pdo->prepare('SELECT * FROM resume_data WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$resume = $stmt->fetch();

if (!$resume) {
    die('Resume not found.');
}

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

    $resumeFile = $resume['file_name'];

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
        $update = $pdo->prepare('UPDATE resume_data SET first_name = ?, last_name = ?, current_position = ?, skills = ?, email = ?, phone = ?, bio = ?, file_name = ? WHERE id = ? AND user_id = ?');
        $update->execute([
            $firstName,
            $lastName,
            $position,
            $skills,
            $email,
            $phone,
            $bio,
            $resumeFile,
            $id,
            $_SESSION['user_id']
        ]);

        $_SESSION['message'] = 'Resume updated successfully.';
        header('Location: index.php');
        exit;
    }

    $resume['first_name'] = $firstName;
    $resume['last_name'] = $lastName;
    $resume['current_position'] = $position;
    $resume['skills'] = $skills;
    $resume['email'] = $email;
    $resume['phone'] = $phone;
    $resume['bio'] = $bio;
    $resume['file_name'] = $resumeFile;
}

require 'includes/header.php';
?>

<h2 class="mb-4">Edit Resume</h2>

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
        <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($resume['first_name'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($resume['last_name'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Current Position</label>
        <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($resume['current_position'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Skills</label>
        <input type="text" name="skills" class="form-control" value="<?= htmlspecialchars($resume['skills'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($resume['email'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($resume['phone'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="4" required><?= htmlspecialchars($resume['bio'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Resume File</label>
        <input type="file" name="resume_file" class="form-control">
        <?php if (!empty($resume['file_name'])): ?>
            <small>Current file: <?= htmlspecialchars($resume['file_name'], ENT_QUOTES, 'UTF-8') ?></small>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-success">Update Resume</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require 'includes/footer.php'; ?>
