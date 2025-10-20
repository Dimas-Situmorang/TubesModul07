<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $pekerjaan = $_POST['pekerjaan'];
    $role = 'pelapor';

  
    $stmt1 = $conn->prepare("INSERT INTO pelapor (Nama, Alamat, Pekerjaan) VALUES (?, ?, ?)");
    $stmt1->bind_param("sss", $nama, $alamat, $pekerjaan);
    $stmt1_success = $stmt1->execute();

    if ($stmt1_success) {
        $kode_pelapor = $conn->insert_id; 

        $stmt2 = $conn->prepare("INSERT INTO users (email, password, role, kode_pelapor) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("sssi", $email, $password, $role, $kode_pelapor);

        if ($stmt2->execute()) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='Login.html';</script>";
        } else {
            echo "Gagal menyimpan ke tabel users: " . $stmt2->error;
        }
    } else {
        echo "Gagal menyimpan ke tabel pelapor: " . $stmt1->error;
    }
}
?>
