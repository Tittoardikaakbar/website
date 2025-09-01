<?php 
// mengaktifkan session pada php
session_start();

// menghubungkan php dengan koneksi database
include 'koneksi.php';

// menangkap data yang dikirim dari form login
$username = $_POST['username'];
$password = $_POST['password'];


// menyeleksi data user dengan username dan password yang sesuai
$login = mysqli_query($koneksi,"select * from siswa where nisn='$username' and password='$password'");
// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($login);

// cek apakah username dan password di temukan pada database
if($cek > 0){
	
	$data = mysqli_fetch_assoc($login);

		$_SESSION['id_siswa'] = $data['id_siswa'];
		header("location:halaman_satu.php?satu=dashboard");
}else{
	header("location:index.php?pesan=gagal");
}
?>