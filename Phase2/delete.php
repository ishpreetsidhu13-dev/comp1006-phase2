<?php
session_start();
require 'includes/connect.php';
require 'includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die('Invalid resume ID.');
}

$stmt = $pdo->prepare('DELETE FROM resume_data WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);

$_SESSION['message'] = 'Resume deleted successfully.';
header('Location: index.php');
exit;
