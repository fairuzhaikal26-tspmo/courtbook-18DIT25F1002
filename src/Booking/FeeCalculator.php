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

namespace FeeCalc;
date_default_timezone_set('Asia/Kuala_Lumpur');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['bookings'])) {
    $_SESSION['bookings'] = [];
}

function calculateBookingFee(string $courtId, int $startTime, int $hours): array {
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
    $startTimeInt  = $startTime;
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
    // raw strings using filter_input()
    $rawCourt = (string) filter_input(INPUT_POST, 'court');
    $rawDate  = (string) filter_input(INPUT_POST, 'date');
    $rawStart = (string) filter_input(INPUT_POST, 'start');
    $rawHours = (string) filter_input(INPUT_POST, 'hours');

    $courtId = strtoupper(trim($rawCourt));
    $date    = trim($rawDate);

    // Validate startTime and hours
    $start = filter_input(INPUT_POST, 'start', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 8, 'max_range' => 22]
    ]);

    $hours = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 4]
    ]);

    $errors = [];

    // Validate Court ID
    $validCourts = ['C01', 'C02', 'C03', 'C04', 'C05'];
    if ($courtId === '') {
        $errors[] = 'Court ID is required.';
    } elseif (!in_array($courtId, $validCourts, true)) {
        $errors[] = "Invalid Court ID ('$courtId'). Must be C01 to C05.";
    }

    // Validate Date (HTML <input type="date"> submits Y-m-d; convert to d-m-Y after)
    $today   = date('Y-m-d');
    $dateObj = \DateTime::createFromFormat('Y-m-d', $date);

    if ($date === '') {
        $errors[] = 'Booking date is required.';
    } elseif (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
        $errors[] = 'Invalid date format.';
    } elseif ($date < $today) {
        $badDateDisplay = $dateObj->format('d-m-Y');
        $errors[] = "Booking date ('$badDateDisplay') cannot be in the past.";
    }

    // Validate Start Time result
    if (trim($rawStart) === '') {
        $errors[] = 'Start time is required.';
    } elseif ($start === false || $start === null) {
        $errors[] = "Invalid start time ('" . trim($rawStart) . "'). Must be between 8 and 22.";
    }

    // Validate Hours result 
    if (trim($rawHours) === '') {
        $errors[] = 'Number of hours is required.';
    } elseif ($hours === false || $hours === null) {
        $errors[] = "Invalid hours ('" . trim($rawHours) . "'). Must be between 1 and 4.";
    }

    // Redirect back with error messages
    // also the old input if validation failed
    if (!empty($errors)) {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['old_input']   = [
            'court' => $courtId,
            'date'  => $date,
            'start' => trim($rawStart),
            'hours' => trim($rawHours)
        ];

        header('Location: ../../booking_form.php');
        exit;
    }

    // Format valid date to d-m-Y for session & cookie!!
    $formattedDate = $dateObj->format('d-m-Y');

    // Calculate fees and store in session
    $fees = calculateBookingFee($courtId, $start, $hours);

    $_SESSION['bookings'][] = [
        'court_id'       => $courtId,
        'date_book'      => $formattedDate,
        'time_book'      => $start,
        'hours_book'     => $hours,
        'normal_ratefee' => $fees['normal_rate'],
        'peak_ratefee'   => $fees['peak_rate'],
        'total_fee'      => $fees['total_fee']
    ];

    $prevBooking = [
        'court' => $courtId,
        'date'  => $formattedDate,
        'start' => $start,
        'hours' => $hours
    ];

    setcookie('preferred_court', json_encode($prevBooking), [
        'expires'  => time() + (86400 * 30),
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    header('Location: ../../booking_form.php?state=success');
    exit;
}
?>