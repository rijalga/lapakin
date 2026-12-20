<?php
/**
 * Lapakin.com - Formatting Helpers
 */

/**
 * Format number to Indonesian Rupiah currency format
 * e.g. 75000 -> "Rp 75.000"
 */
function format_rupiah($amount): string {
    $num = (float)$amount;
    return 'Rp ' . number_format($num, 0, ',', '.');
}

/**
 * Format datetime to Indonesian readable format
 * e.g. "2026-10-22 14:30:00" -> "22 Okt 2026, 14:30 WIB"
 */
function format_date(?string $datetime, bool $withTime = true): string {
    if (empty($datetime)) {
        return '-';
    }

    $timestamp = strtotime($datetime);
    if (!$timestamp) {
        return $datetime;
    }

    $months = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
    ];

    $d = date('d', $timestamp);
    $m = $months[(int)date('m', $timestamp)];
    $y = date('Y', $timestamp);

    if ($withTime) {
        $t = date('H:i', $timestamp);
        return "{$d} {$m} {$y}, {$t} WIB";
    }

    return "{$d} {$m} {$y}";
}

/**
 * Format store phone display
 */
function format_phone(?string $phone): string {
    if (empty($phone)) {
        return '-';
    }
    // Clean string
    $digits = preg_replace('/[^0-9]/', '', $phone);
    if (str_starts_with($digits, '62')) {
        $digits = '0' . substr($digits, 2);
    }
    
    // Group nicely
    if (strlen($digits) >= 10) {
        return substr($digits, 0, 4) . '-' . substr($digits, 4, 4) . '-' . substr($digits, 8);
    }
    return $phone;
}

/**
 * Human readable status labels
 */
function get_order_status_label(string $status): array {
    $map = [
        'pending_confirmation' => ['text' => 'Menunggu Konfirmasi', 'class' => 'badge-warning'],
        'confirmed'            => ['text' => 'Terkonfirmasi', 'class' => 'badge-info'],
        'processing'           => ['text' => 'Diproses', 'class' => 'badge-primary'],
        'completed'            => ['text' => 'Selesai', 'class' => 'badge-success'],
        'cancelled'            => ['text' => 'Dibatalkan', 'class' => 'badge-danger']
    ];
    return $map[$status] ?? ['text' => ucfirst($status), 'class' => 'badge-secondary'];
}

function get_verification_status_label(string $status): array {
    $map = [
        'verified'   => ['text' => 'Terverifikasi', 'class' => 'badge-verified', 'icon' => 'check-circle'],
        'pending'    => ['text' => 'Menunggu Verifikasi', 'class' => 'badge-pending', 'icon' => 'clock'],
        'unverified' => ['text' => 'Belum Terverifikasi', 'class' => 'badge-unverified', 'icon' => 'info-circle'],
        'rejected'   => ['text' => 'Ditolak', 'class' => 'badge-danger', 'icon' => 'times-circle']
    ];
    return $map[$status] ?? ['text' => ucfirst($status), 'class' => 'badge-secondary', 'icon' => 'circle'];
}
