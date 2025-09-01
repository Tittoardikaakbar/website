<?php
date_default_timezone_set('Asia/Jakarta');
$koneksi = mysqli_connect("localhost","root","","u772388683_absenpertiwi");
// $koneksi = mysqli_connect("localhost","u772388683_absenpertiwi","9WzSp7HL","u772388683_absenpertiwi");
 
// Check connection
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
 

function generateRandomString($length = 10) {
    // Characters that can be included in the random string
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

// Example usage
$randomString = generateRandomString(12); // Generate a 12-character long random string\

?>