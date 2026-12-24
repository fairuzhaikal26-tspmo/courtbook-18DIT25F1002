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
use function Courtbook_Conf\escape;

require_once 'includes/config.php';
require_once 'includes/header.php';

// This one checks for the delete button post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_row'])) {
    $index = (int) $_POST['delete_row'];

    if (isset($_SESSION['bookings'][$index])) {
        unset($_SESSION['bookings'][$index]);
        
        // this re-index the array values
        $_SESSION['bookings'] = array_values($_SESSION['bookings']);
    }

    // This one refresh the page
    header('Location: cart.php');
    exit;
}



?>
<h5 class="mt-5">Booking list </h5>
<table class="table table-striped table-hover caption-top">
        <thead class="table-info">
            <tr>
                <th class="col">ID</th>
                <th class="col">Date</th>
                <th class="col">Time</th>
                <th class="col">Hours</th>
                <th class="col">Normal rate</th>
                <th class="col">Peak rate</th>
                <th class="col">Total fee</th>
                <th class="col">Action</th>
                
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($_SESSION['bookings'])): ?>
            <?php foreach ($_SESSION['bookings'] as $index => $booklist): ?>
                <tr>
                    <td><?= escape($booklist['court_id'])?></td>
                    <td><?= escape($booklist['date_book'])?></td>
                    <td><?= escape($booklist['time_book'])?></td>
                    <td><?= escape($booklist['hours_book'])?></td>
                    <td><?= escape($booklist['normal_ratefee'])?></td>
                    <td><?= escape($booklist['peak_ratefee'])?></td>
                    <td><?= escape($booklist['total_fee'])?></td>
                    <td>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="delete_row" value="<?= (int) $index ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php else: ?>
                <tr>
                <td colspan="8">No bookings in cart yet.</td>
            </tr>
            <?php endif; ?>  
        </tbody>
    </table>
    <?php
// Unpack the cookie if it exists
$prefCourt = isset($_COOKIE['preferred_court']) 
    ? json_decode($_COOKIE['preferred_court'], true) 
    : null;
?>

<h5 class="mt-5">Preferred court</h5>
<table class="table table-striped table-hover caption-top">
    <thead class="table-secondary">
        <tr>
            <th class="col">ID</th>
            <th class="col">Date</th>
            <th class="col">Time</th>
            <th class="col">Hours</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($prefCourt) && is_array($prefCourt)): ?>
            <tr>
                <td><?= escape($prefCourt['court'] ?? '') ?></td>
                <td><?= escape($prefCourt['date'] ?? '') ?></td>
                <td><?= escape($prefCourt['start'] ?? '') ?></td>
                <td><?= escape($prefCourt['hours'] ?? '') ?></td>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="4">No recent booking cookie found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once 'includes/footer.php'; ?>