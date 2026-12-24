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
use function Courtbook_conf\alerted;
use function Courtbook_conf\escape;

require_once 'includes/config.php';
require_once 'includes/header.php';

// Check session first, then fallback to cookie
$oldInput   = $_SESSION['old_input'] ?? [];
$formErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['old_input'], $_SESSION['form_errors']);

$lastSessionBooking = !empty($_SESSION['bookings']) ? end($_SESSION['bookings']) : [];

$savedCookie = isset($_COOKIE['preferred_court']) 
    ? json_decode($_COOKIE['preferred_court'], true) 
    : [];

// Pick session value first, otherwise cookie value
$courtVal = $oldInput['court'] ?? $lastSessionBooking['court_id']   ?? $savedCookie['court'] ?? '';
$dateVal  = $oldInput['date']  ?? $lastSessionBooking['date_book']  ?? $savedCookie['date']  ?? '';
$startVal = $oldInput['start'] ?? $lastSessionBooking['time_book']  ?? $savedCookie['start'] ?? '';
$hoursVal = $oldInput['hours'] ?? $lastSessionBooking['hours_book'] ?? $savedCookie['hours'] ?? '';

$success = [
    'success' => 'Successfully added to cart!'
];

$state = (string) filter_input(INPUT_GET, 'state');
?>
    <div class="container mt-3">
        <!-- Success Alert via alerted() -->
        <?php if (isset($success[$state])): ?>
            <?= alerted($success[$state], 'success') ?>
        <?php endif; ?>

        <!-- Each Error Alert via alerted() -->
        <?php if (!empty($formErrors)): ?>
            <?php foreach ($formErrors as $errorMsg): ?>
                <?= alerted($errorMsg, 'danger') ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <form method="post" action="src/Booking/FeeCalculator.php" novalidate>
            <label for="court" class="form-label">Court</label>
            <input type="text" id="court" name="court" class="form-control mb-3" value="<?= escape($courtVal) ?>">

            <label for="date" class="form-label">Date</label>
            <input type="date" id="date" name="date" class="form-control mb-3" value="<?= escape($dateVal) ?>">

            <label for="start" class="form-label">Start Time</label>
            <input type="text" id="start" name="start" class="form-control mb-3" placeholder="From 8 to 22 only!" value="<?= escape($startVal) ?>">

            <label for="hours" class="form-label">Hours</label>
            <input type="number" id="hours" name="hours" class="form-control mb-3" placeholder="From 1 to 4 only!" value="<?= escape($hoursVal) ?>">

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