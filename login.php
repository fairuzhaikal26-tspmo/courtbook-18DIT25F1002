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

use function Courtbook\alerted;
require_once 'includes/config.php';

$errormessages = [
    'invalid' => 'E-mel atau kata laluan salah.',
    'login' => 'Sila log masuk dahulu.',
    'timeout' => 'Sesi telah tamat. Silar log masuk semula.',
    'system' => 'Ralat sistem. Sila cuba sebentar lagi.',
];

$error = (string) filter_input(INPUT_GET, 'error');

require_once 'includes/header.php';

?>
<div class="container">
    <?= isset($errormessages[$error]) ? alerted($errormessages[$error]) : '' ?>
    <form method="post" action="login.php">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control mb-3" required>
        <label for="password" class="form-label">Password</label>
        <input type="text" id="password" name="password" class="form-control mb-3" required>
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