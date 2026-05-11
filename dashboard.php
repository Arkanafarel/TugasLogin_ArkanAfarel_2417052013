<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

require 'koneksi.php';

if (isset($_GET['HAPUS'])){
    if($_SESSION['nama'] == "admin"){
        die("Akses ditolak!");
    }

    $id = intval($_GET['HAPUS']);

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Gagal menghapus data ";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>
    <h2>
        Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!
    </h2>
    <a href="logout.php">
        <button>Logout</button>
    </a>

    <hr>
    <?php if ($_SESSION['nama']=== 'admin') : ?>

        <h3>Menu Admin: Kelola Pengguna </h3>
        <table border="1" cellpadding="10" cellspacing="0"> 
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>

            <?php
            $query = mysqli_query($conn, "SELECT id, nama FROM users ORDER BY id ASC");
            while($data = mysqli_fetch_assoc($query)){
            ?>
                <tr>
                    <td><?php echo $data['id']; ?></td>
                    <td><?php echo htmlspecialchars($data['nama']); ?></td>
                    <td>

                        <a href="edit.php?id=<?php echo $data['id']; ?>">
                            <button>Edit</button>
                        </a>

                        <a href="dashboard.php?hapus=<?php echo $data['id']; ?>"
                           onclick="return confirm('Yakin ingin menghapus data?')">
                            <button>Hapus</button>
                        </a>

                    </td>
                </tr>

            <?php
            }
            ?>
    
        </table>
        

        <?php endif; ?>
</body>

</html>