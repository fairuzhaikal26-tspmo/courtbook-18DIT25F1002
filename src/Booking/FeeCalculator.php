<?php
namespace CourtBook;
/*
 * Full Name: Fairuz Haikal bin Haffez
 * Student Reg. Number: 18DIT25F1002
 * Class: DIT4C
 * Track & Group: Software Group 2
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

echo calculateBookingFee("C05", "15", 3);

function calculateBookingFee(string $courtId, string $startTime, int $hours): float{
    
    /** Variable initialization */
    $calculatedFee = 0.00;
    $discount = 0.00;
    $discountedFee = 0.00;
    $startTimeInt = (int) $startTime;
    $peakRate = 0.00;
    $normalRate = 0.00;

    /** Check if the Court ID is valid first */
    try{
        if($courtId === "C01"){
        }elseif($courtId === "C01"){
        }elseif($courtId === "C02"){
        }elseif($courtId === "C03"){
        }elseif($courtId === "C04"){
        }elseif($courtId === "C05"){
        }else{
             throw new Exception("Invalid Court ID.");
        }
    }catch(Exception $e){
        $error = $e->getMessage();
        echo $error;
    }

    /**Set the peak rate and normal rate for each court. Manually.*/
    /**I couldn't figure out how to extract data from the array on courts.php */
    if($courtId === "C01"){
        $peakRate = 10;
        $normalRate = 15;
    }elseif($courtId === "C02"){
        $peakRate = 12;
        $normalRate = 16;
    }elseif($courtId === "C03"){
        $peakRate = 10;
        $normalRate = 20;
    }elseif($courtId === "C04"){
        $peakRate = 15;
        $normalRate = 20;
    }else{
        $peakRate = 15;
        $normalRate = 22;
    }
    
    
    /**Calculation */
    //if statement explanation :
    //When a user book a court starting at 16:00 for 3 hours. The end time would be 19:00
    //Each iteration would increase the startTime by 1 so it could be used to get a more accurate fee
    //After for loop is finished, the program will check the amount of hours again for discounted price calculation.

    //I'm not sure if I should initialize $i as 0 or 1. So I am currently testing each.
    for($i = 0; $i<$hours; $i++){
        if($startTimeInt > 17 && $startTimeInt <= 22){
         $calculatedFee = $peakRate + $calculatedFee;
         $startTimeInt = $startTimeInt + 1; 
        }else{
         $calculatedFee = $normalRate + $calculatedFee;
         $startTimeInt = $startTimeInt + 1;  
        }
    }if($hours >= 3){
        $discount = $calculatedFee * 0.10;
        $discountedFee = $calculatedFee - $discount; 
        
    }
    return floatval($discountedFee);
    
}
?>