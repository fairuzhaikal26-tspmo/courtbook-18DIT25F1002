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
    $hoursPassed = 0;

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
    // If a user book a court for 3 hours starting at 20:00, the fee will only account for the hours passed before 22:00. In this case, end time would be 23:00 but it only calculate the fee for the 2 hours which they will not get a discount on.
    // Previous version used $hours to check for discount calculation which can still apply discount to the fee for above scenario. This is why there's $hoursPassed now.
    // END EXPLANATION
    for($i = 0; $i<$hours; $i++){
        if($startTimeInt > 17 && $startTimeInt <= 22){
            $calculatedFee = $peakRate + $calculatedFee;
            $startTimeInt = $startTimeInt + 1; 
            $hoursPassed = $hoursPassed + 1;
        }elseif($startTimeInt > 22){
            break;
        }else{
            $calculatedFee = $normalRate + $calculatedFee;
            $startTimeInt = $startTimeInt + 1;  
            $hoursPassed = $hoursPassed + 1;
        }
    }
    if($hoursPassed >= 3){
        $discount = $calculatedFee * 0.10;
        $discountedFee = $calculatedFee - $discount; 
        return floatval($discountedFee);
    }else{
        return floatval($calculatedFee);
    }
    
    
}
?>