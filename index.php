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
use function Courtbook_auth\require_login;
require_once 'includes/header.php';
require_once 'includes/footer.php';
require_once 'includes/config.php';
require_once 'includes/auth.php';
$courts = require __DIR__ . '/data/courts.php';

require_login();
?>
<div class="container">
    <?php
    if (isset($_SESSION['name'])) {
        echo '<div class="alert alert-success">Logged in as : ' . escape($_SESSION['name']) . '</div>';
    }
    ?>
    <table class="table table-striped table-hover caption-top">
        <caption>List of court</caption>
        <thead class="table-info">
            <tr>
                <th class="col">ID</th>
                <th class="col">Name</th>
                <th class="col">Type</th>
                <th class="col">Normal rate</th>
                <th class="col">Peak rate</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($courts as $id => $court): ?>
                <tr>
                    <td><?= escape($court['id'])?></td>
                    <td><?= escape($court['name'])?></td>
                    <td><?= escape($court['type'])?></td>
                    <td><?= escape($court['normalRate'])?></td>
                    <td><?= escape($court['peakRate'])?></td>
                </tr>
            <?php endforeach; ?> 
        </tbody>
    </table>

</div>