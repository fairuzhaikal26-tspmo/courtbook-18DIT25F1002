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
namespace Courtbook_auth;

// Main use, to authenticate user
const TIMEOUT = 15; // This is set to 15 seconds for testing reasons
date_default_timezone_set('Asia/Kuala_Lumpur');

require_once __DIR__ . '/config.php';
use function Courtbook_conf\load_users;

// Secure session cookie creation
if (session_status() === PHP_SESSION_NONE) {
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);
    session_start();
}


// The Helper Functions
function end_session(): void
{
    session_unset();
    setcookie(session_name(), '', time() - 3600, '/');
    session_destroy();
}

function require_login(): void
{
    if (($_SESSION['authenticated'] ?? false) !== true) {
        header('Location: /login.php?error=login');
        exit;
    }

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > TIMEOUT)) {
        end_session();
        header('Location: /login.php?error=timeout');
        exit;
    }

    // Reset timer on valid activity
    $_SESSION['last_activity'] = time();
}

// Login Submission Handler (Only runs when a form posts to this file)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    
    // If already logged in, redirect
    if (($_SESSION['authenticated'] ?? false) === true) {
        header('Location: /index.php');
        exit;
    }

    $email = (string) filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = (string) filter_input(INPUT_POST, 'password');

    try {
        $users = load_users(__DIR__ . '/../data/users.php');
    } catch (\RuntimeException $ex) {
        error_log($ex->getMessage());
        header('Location: /login.php?error=system');
        exit;
    }

    $user = $users[$email] ?? null;

    if ($user && password_verify($password, $user['hash'])) {
        session_regenerate_id(true);
        $_SESSION['authenticated'] = true;
        $_SESSION['name'] = $user['name'];
        $_SESSION['last_activity'] = time();

        header('Location: /index.php');
        exit;
    } else {
        end_session();
        header('Location: /login.php?error=credential');
        exit;
    }
}
?>