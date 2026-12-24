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

use function Courtbook_Conf\alerted;
require_once 'includes/header.php';
require_once 'includes/auth.php';
require_once 'includes/config.php';

$_SESSION['login_attempts'] ??= 0;
$_SESSION['attemptsleft'] ??= $maxiAttempts;
$_SESSION['remaining'] ??= 0;

$messages = [
    'credential' => 'Incorrect credential or left empty! You have ' . $_SESSION['attemptsleft'] . ' attempts!',
    'login' => 'Please log-in first!',
    'timeout' => 'Session timeout!',
    'logout' => 'Logged out!',
    'lockout' => 'Too many failed attempts. Please try again in ' . $_SESSION['remaining'] . ' minute(s).',
    'lockoutstart' => 'Maximum attempts reached. You are blocked for 5 minute(s).'
];

$error = (string) filter_input(INPUT_GET, 'error');

?>

<div class="container">        
        <p style="color: red">
            <?= isset($messages[$error]) ? alerted($messages[$error]) : ''?>
        </p>     
    <form method="post" action="includes/auth.php" novalidate>
        <label for="email" class="form-label" value="">Email</label>
        <input type="email" id="email" name="email" class="form-control mb-3">
        <label for="password" class="form-label" value="">Password</label>
        <input type="text" id="password" name="password" class="form-control mb-3">
        <div class="row">
            <div class="col-md-4">
                <button class="btn btn-primary" type="submit">Submit</button>
            </div> 
        </div>
    </form>
</div>

<?php
require_once 'includes/footer.php';
?>