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
$passwordAmoged = 'AmForg2';
$passwordExplosive = 'CartM23';
$passwordFoshphos = 'phoshphor_99';

$hash = password_hash($passwordAmoged, PASSWORD_BCRYPT);
$hash2 = password_hash($passwordExplosive, PASSWORD_BCRYPT);
$hash3 = password_hash($passwordFoshphos, PASSWORD_BCRYPT);

echo $hash . '<br>';
echo $hash2 . '<br>';
echo $hash3;

return[
    'amoged37@gmail.com' => [
        'name' => 'Amirul bin Ahmed',
        'hash' => '$2y$10$0Kf5GeRA3DonMa.ATWduMe7xlCBFqjYp35NVy.Fjn3jgI8YBa8zPW',
    ],
    'expln@gmail.com' => [
        'name' => 'Amir bin Fendi',
        'hash' => '$2y$10$DcBonoBkQQd/d5JtYO5QReXG3ADJ06tTq5g3.0RFj5l1ChRj5wXsS',
    ],
    'fosphobrus_7@gmail.com' => [
        'name' => 'Fairuz Haikal bin Haffez',
        'hash' => '$2y$10$uKhMG1G1RHweBWyE82qqPuGaKxHO391XHHCyh6FJo1f6kXYgO4LzO',
    ],
];

?>