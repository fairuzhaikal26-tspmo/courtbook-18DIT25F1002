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

function calculateBookingFee(string $courtId, string $startTime, int $hours): float{
    /** Check if the Court ID is valid first */
    try{
        throw new Exception("Invalid Court Id.")
    }catch{
        $error = echo 'Error : ', $e->getMessage(), "\n";
        return $error;
    }
    /** Check time */
    if($startTime === )
    return;
}
?>