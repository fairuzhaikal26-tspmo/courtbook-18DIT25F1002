<?php
/*
 * Full Name: Fairuz Haikal bin Haffez
 * Student Reg. Number: 18DIT25F1002
 * Class: DIT4C
 * Track & Group: Software Group 2
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

// Main use, to authenticate user
use function Courtbook\load_users;

require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 header('Location: /../../login.php');
exit;
}

$email = (string) filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = (string) filter_input(INPUT_POST, 'password');

try {
    $users = load_users('../data/users.php');
} catch (\RuntimeException $ex) {
    // Details for developers only
    error_log($ex->getMessage());
    header('Location: ../../login.php?error=system');
    exit;
}

$user = $users[$email] ?? null;
if ($user && password_verify($password, $user['hash'])) {
    session_regenerate_id(true); // New session ID
    $_SESSION['authenticated'] = true;
    $_SESSION['name'] = $user['name'];
    $_SESSION['last_activity'] = time();
    header('Location: dashboard.php');
    exit;
}header('Location: ../../login.php?error=invalid');
?>