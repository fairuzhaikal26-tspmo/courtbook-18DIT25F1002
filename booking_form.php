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
use function FeeCalc\calculateBookingFee;
use function Courtbook_conf\alerted;
use function Courtbook_conf\escape;
require_once 'includes/config.php';
require_once 'includes/header.php';
require_once 'src/Booking/FeeCalculator.php';

$saved = isset($_COOKIE['preferred_court']) 
    ? json_decode($_COOKIE['preferred_court'], true) 
    : [];

$success = [
    'success' => 'Successfully add to cart!'
];

$err = [
    'error' => 'Missing credentials!'
];

$state = (string) filter_input(INPUT_GET, 'state');
$erro = (string) filter_input(INPUT_GET, 'err');
?>
    <div class="container">
        <p style="color: green">
            <?= isset($success[$state]) ? escape($success[$state]) : ''?>
        </p>
        <p style="color: red">
            <?= isset($err[$erro]) ? escape($err[$erro]) : ''?>
        </p>
        <form method="post" action="src/Booking/FeeCalculator.php" novalidate>
            <label for="court" class="form-label" value="<?= escape($saved['court'] ?? '') ?>">Court</label>
            <input type="text" id="class" name="court" class="form-control mb-3">
            <label for="date" class="form-label" value="<?= escape($saved['date'] ?? '') ?>">Date</label>
            <input type="date" id="date" name="date" class="form-control mb-3">
            <label for="start" class="form-label" value="<?= escape($saved['start'] ?? '') ?>">Start Time</label>
            <input type="text" id="start" name="start" class="form-control mb-3" placeholder="From 8 to 22 only!">
            <label for="hours" class="form-label" value="<?= escape($saved['hours'] ?? '') ?>">Hours</label>
            <input type="number" id="hours" name="hours" class="form-control mb-3" placeholder="From 1 to 4 only!">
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