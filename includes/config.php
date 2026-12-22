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
namespace Courtbook_Conf;

function load_users(string $file): array
{
    if(!is_file($file)){
        throw new \RuntimeException("Fail pengguna tiada: $file");
    }
    return require $file;
}

function escape(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function alerted(string $message, string $type = 'danger'): string
{
    return '<div class="alert alert-' . escape($type) . '">' . escape($message) . '</div>';
}


?>