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
const TIMEOUT = 600; // After 10 minutes, timeout
$maxiAttempts = 3; //Maximum 3 tries
$lockoutTime = 300;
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

$_SESSION['login_attempts'] ??= 0;
$_SESSION['attemptsleft'] ??= $maxiAttempts;
$_SESSION['remaining'] ??= 0;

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

    if (isset($_SESSION['lockout_until'])) {
        if (time() < $_SESSION['lockout_until']) {
            $_SESSION['remaining'] = ceil(($_SESSION['lockout_until'] - time()) / 60);
            header('Location: /login.php?error=lockout');
            exit;
        } else {
            // Timer expired: clear lockout and let the script continue to verify login
            unset($_SESSION['lockout_until']);
            $_SESSION['login_attempts'] = 0;
            $_SESSION['attemptsleft'] = $maxiAttempts;
        }
    }

    
    // If already logged in, redirect
    if (($_SESSION['authenticated'] ?? false) === true) {
        header('Location: /index.php');
        $_SESSION['login_attempts'] = 0;
        unset($_SESSION['lockout_until']);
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
        $_SESSION['login_attempts'] = 0;
        unset($_SESSION['lockout_until']);
        header('Location: /index.php');
        exit;
    } else {
       $_SESSION['login_attempts']++;

        if ($_SESSION['login_attempts'] >= $maxiAttempts) {
            $_SESSION['lockout_until'] = time() + $lockoutTime;
            $_SESSION['remaining'] = ceil($lockoutTime / 60);
            header('Location: /login.php?error=lockoutstart');
            exit;
        } else {
            $_SESSION['attemptsleft'] = $maxiAttempts - $_SESSION['login_attempts'];
            header('Location: /login.php?error=credential');
            exit;
        }
    } 
}
?>