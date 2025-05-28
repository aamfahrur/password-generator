<?php
function get_all_printable_chars()
{
    $chars = '';
    for ($i = 33; $i <= 126; $i++) {
        $chars .= chr($i);
    }
    return $chars;
}

function generate_password($length = 16)
{
    if ($length < 4) {
        throw new Exception("Panjang password minimal 4 agar memenuhi syarat minimal karakter");
    }

    $all_chars = get_all_printable_chars();

    // Kelompok karakter penting
    $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $lowercase = 'abcdefghijklmnopqrstuvwxyz';
    $digits = '0123456789';
    $symbols = str_replace($uppercase . $lowercase . $digits, '', $all_chars);

    // Pastikan minimal 1 karakter dari tiap kelompok
    $password_chars = [];
    $password_chars[] = $uppercase[random_int(0, strlen($uppercase) - 1)];
    $password_chars[] = $lowercase[random_int(0, strlen($lowercase) - 1)];
    $password_chars[] = $digits[random_int(0, strlen($digits) - 1)];
    $password_chars[] = $symbols[random_int(0, strlen($symbols) - 1)];

    // Isi sisa dengan random karakter dari semua karakter
    $remaining_length = $length - 4;
    for ($i = 0; $i < $remaining_length; $i++) {
        $password_chars[] = $all_chars[random_int(0, strlen($all_chars) - 1)];
    }

    // Acak posisi agar tidak predictable
    shuffle($password_chars);

    // Gabungkan jadi string
    return implode('', $password_chars);
}

// Contoh penggunaan:
$password = generate_password(100);
echo $password;
