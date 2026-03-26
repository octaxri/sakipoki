<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SAKIP Helper
 * Helper functions untuk aplikasi SAKIP
 */

if (!function_exists('get_predikat_sakip')) {
    function get_predikat_sakip($nilai) {
        if ($nilai >= 90) return 'AA';
        if ($nilai >= 80) return 'A';
        if ($nilai >= 70) return 'B';
        if ($nilai >= 60) return 'C';
        if ($nilai >= 50) return 'D';
        return 'E';
    }
}

if (!function_exists('format_persen')) {
    function format_persen($value, $decimals = 2) {
        return number_format($value, $decimals, ',', '.') . '%';
    }
}

if (!function_exists('hitung_capaian')) {
    function hitung_capaian($realisasi, $target) {
        if ($target == 0) return 0;
        return ($realisasi / $target) * 100;
    }
}

if (!function_exists('esc')) {
    function esc($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('get_status_validasi_label')) {
    function get_status_validasi_label($status) {
        $labels = [
            'draft' => 'Draft',
            'submitted' => 'Menunggu Validasi',
            'validated' => 'Divalidasi',
            'rejected' => 'Ditolak'
        ];
        return $labels[$status] ?? '-';
    }
}
