<?php

session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header("Location: auth.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: dashboard.php");
    exit();
}

$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $update = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");

    $update->bind_param("ssi", $nama, $hashed_password, $id);

    if ($update->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Gagal memperbarui data";   
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit Data Pengguna</h2>

    <form method="POST">
        <label> Nama : </label>
        <br>

        <input 
            type="text" 
            name="nama" 
            value="<?php echo htmlspecialchars($user['nama']); ?>" 
            required>
        <br><br>

        <label>Password Baru : </label>
        <br>

        <input 
            type="text" 
            name="password" 
            placeholder="Masukan Password" 
            required>

            <br><br>
        <button type="submit">Simpan Perubahan</button>
    </form>

    <br>
    <a href="dasboard.php">
        <button>Batal</button>
    </a>
</body>
</html>
