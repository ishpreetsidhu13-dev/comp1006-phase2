<?php
require 'includes/auth.php';
require 'includes/connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT * FROM resume_data WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$userId]);
$resumes = $stmt->fetchAll();

require 'includes/header.php';
?>

<h1 class="mb-4">My Resumes</h1>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php if (empty($resumes)): ?>
    <p>No resumes found. <a href="add.php">Add your first resume</a>.</p>
<?php else: ?>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Position</th>
                <th>Email</th>
                <th>File</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resumes as $resume): ?>
                <tr>
                    <td><?= htmlspecialchars($resume['first_name'] . ' ' . $resume['last_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($resume['current_position'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($resume['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php if (!empty($resume['file_name'])): ?>
                            <a href="uploads/<?= htmlspecialchars($resume['file_name'], ENT_QUOTES, 'UTF-8') ?>" target="_blank">View File</a>
                        <?php else: ?>
                            No file
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= (int) $resume['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?= (int) $resume['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this resume?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<a href="add.php" class="btn btn-primary">Add New Resume</a>

<?php require 'includes/footer.php'; ?>
