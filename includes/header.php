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
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'CourtBook') ?></title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">CourtBook</a>
        <div class="d-flex gap-3">
            <!-- TODO: show Book, Cart and Log out only to users who have logged in -->
             <?php
             if(isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true){
                echo "<a class=\"link-light\" href=\"booking_form.php\">Book</a>";
                echo "<a class=\"link-light\" href=\"cart.php\">Cart</a>";
                echo "<a class=\"link-light\" href=\"logout.php\">Log out</a>";
             };
             if(isset($_SESSION['authenticated']) === false){
                echo "<a class=\"link-light\" href=\"login.php\">Log in</a>";
             }
             ?>
            
            
        </div>
    </div>
</nav>
<main class="container py-4">
    <h1 class="h3 mb-3"><?= htmlspecialchars($pageTitle ?? 'CourtBook') ?></h1>
