<?php
//Include file koneksi ke database
include "koneksi.php";

//menerima nilai dari kiriman form pendaftaran
$lname=$_POST["lname"];
$lphone=$_POST["lphone"];
$alamat=$_POST["alamat"];
$lemail=$_POST["lemail"];
$tertarik=$_POST["tertarik"];
//$lterms=$_POST["lterms"];
//$password=md5($_POST["password"]); //untuk password digunakan enskripsi md5


//Query input menginput data kedalam tabel anggota
  $sql="insert into anggota (lname,lphone,alamat,lemail,tertarik) values
		('$lname','$lphone','$alamat','$lemail','$tertarik')";

//Mengeksekusi/menjalankan query diatas	
  $hasil=mysqli_query($kon,$sql);

//Kondisi apakah berhasil atau tidak
  if ($hasil) {
	echo "<script>alert('Terima Kasih, Order sudah kami terima. Staf Kami akan segera menghubungi Bapak/Ibu.');history.go(-1);</script>";
} else{
echo "<script>alert('Gagal order, Mohon melengkapi isian');history.go(-1);</script>";
} 


?>
