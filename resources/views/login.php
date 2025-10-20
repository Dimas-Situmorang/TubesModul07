<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Cek apakah input tersedia
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $remember = isset($_POST['remember']);

        // Cek user
        $stmt = $conn->prepare("SELECT id, email, password, role, kode_pelapor, kode_petugas FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if ($user['password'] === $password) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['kode_pelapor'] = $user['kode_pelapor'];
        $_SESSION['kode_petugas'] = $user['kode_petugas'];

        if ($remember) {
            setcookie("email", $email, time() + (86400 * 30), "/");
            setcookie("password", $password, time() + (86400 * 30), "/");
        }

        if ($user['role'] === "admin") {
            header("Location: dashboard.php");
        } else if ($user['role'] === "pelapor") {
            header("Location: halaman.php");
        } else {
            echo "<script>alert('Role tidak dikenali!');window.location.href='Login.html';</script>";
        }
        exit;
        } else {
            echo "<script>alert('Password salah!');window.location.href='Login.html';</script>";
        }
    }
}
}
?>
