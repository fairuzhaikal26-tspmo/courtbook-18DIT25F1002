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
const TIMEOUT = 15; // This is 15 minutes in seconds. 60 * 15 = 900
date_default_timezone_set('Asia/Kuala_Lumpur');

use function Courtbook_conf\load_users;
// Secure session cookie creation
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']), // Will activate with HTTPS
]);
session_start();

/** Ends the session */
function end_session(): void
{
    session_unset();
    setcookie(session_name(), '', time() - 3600, '/'); //Delete the existing cookie
    session_destroy();
}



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

    
    header('Location: ../../index.php');
    exit;
}else{
    header('Location: ../../login.php?error=credential');
    end_session();
    exit;
}




function require_login(): void
{
    if(($_SESSION['authenticated'] ?? false) !== true){
        header('Location:  ../../login.php?error=login');
        exit;
    }
    if(time() - $_SESSION['last_activity'] > TIMEOUT){
        header('Location:  ../../login.php?error=timeout');
        end_session();
        exit;
    }
    $_SESSION['last_activity'] = time();

}

?>