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

namespace FeeCalc;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['bookings'])) {
    $_SESSION['bookings'] = [];
}

function calculateBookingFee(string $courtId, string $startTime, int $hours): array {
    $rates = [
        'C01' => ['normal' => 11.00, 'peak' => 15.00],
        'C02' => ['normal' => 12.00, 'peak' => 16.00],
        'C03' => ['normal' => 10.00, 'peak' => 20.00],
        'C04' => ['normal' => 15.00, 'peak' => 20.00],
        'C05' => ['normal' => 15.00, 'peak' => 22.00],
    ];

    if (!isset($rates[$courtId])) {
        throw new \Exception('Invalid Court ID');
    }

    $normalRate = $rates[$courtId]['normal'];
    $peakRate   = $rates[$courtId]['peak'];

    $calculatedFee = 0.00;
    $startTimeInt  = (int) $startTime;
    $hoursPassed   = 0;

    for ($i = 0; $i < $hours; $i++) {
        if ($startTimeInt > 17 && $startTimeInt <= 22) {
            $calculatedFee += $peakRate;
            $startTimeInt++;
            $hoursPassed++;
        } elseif ($startTimeInt > 22) {
            break;
        } else {
            $calculatedFee += $normalRate;
            $startTimeInt++;
            $hoursPassed++;
        }
    }

    $totalFee = ($hoursPassed >= 3) ? $calculatedFee * 0.90 : $calculatedFee;

    return [
        'normal_rate' => $normalRate,
        'peak_rate'   => $peakRate,
        'total_fee'   => (float) $totalFee
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courtId = strtoupper(trim($_POST['court'] ?? ''));
    $date    = trim($_POST['date'] ?? '');
    $start   = trim($_POST['start'] ?? '');
    $hours   = (int) ($_POST['hours'] ?? 0);

    if ($courtId === '' || $date === '' || $start === '' || $hours <= 0) {
        header('Location: ../../booking_form.php?err=error');
        exit;
    }

    try {
        $fees = calculateBookingFee($courtId, $start, $hours);

        $_SESSION['bookings'][] = [
            'court_id'       => $courtId,
            'date_book'      => $date,
            'time_book'      => (int) $start,
            'hours_book'     => $hours,
            'normal_ratefee' => $fees['normal_rate'],
            'peak_ratefee'   => $fees['peak_rate'],
            'total_fee'      => $fees['total_fee']
        ];

        $prevBooking = [
            'court' => $courtId,
            'date'  => $date,
            'start' => $start,
            'hours' => $hours
        ];

        setcookie('preferred_court',json_encode($prevBooking),[
            'expires'  => time() + (86400 * 30), // This sets the cookie to 30 days
            'path'     => '/',                   
            'secure'   => false,                 
            'httponly' => true,                 
            'samesite' => 'Lax'                  
        ]
        );

        header('Location: ../../booking_form.php?state=success');
        exit;

    } catch (\Exception $e) {
        header('Location: ../../booking_form.php?err=error');
        exit;
    }
}


?>