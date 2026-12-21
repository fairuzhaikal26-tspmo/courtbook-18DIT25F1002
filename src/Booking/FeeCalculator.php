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
$courtDirectory = dirname(__DIR__, 2);
$courts = require $courtDirectory . '\data\courts.php';

function calculateBookingFee(string $courtId, string $startTime, int $hours): float{
    /** Check if the Court ID is valid first */
    
    try{
        throw new Exception("Invalid Court Id.");
    }catch(Exception $e){
        $error = $e->getMessage();
        return $error;
    }

    /**Set the peak rate and normal rate for each court */
    if($courtId === 'C01'){
        
    }elseif($courtId === 'C01'){

    }elseif($courtId === 'C03'){

    }elseif($courtId === 'C04'){

    }else{
        
    }
    

    /** Check time */
    for($i = 0; $i==$hours; $i++){
        if($startTime > 17 && $startTime <= 23){
            
        }else{

        }
    }
    
    return $calculatedFee;
}
?>