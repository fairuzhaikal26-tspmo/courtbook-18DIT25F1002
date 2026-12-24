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

require_once 'includes/header.php';

require_once 'includes/config.php';
?>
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
                            <input type="hidden" name="delete_index" value="<?= (int) $index ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>  
        </tbody>
    </table>
<?php require_once 'includes/footer.php'; ?>