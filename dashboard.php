<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit();
}

if ($_SESSION['nama'] === 'admin' && isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}

if ($_SESSION['nama'] === 'admin') {
    $result = $conn->query("SELECT id, nama FROM users");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>

    <a href="logout.php">
        <button type="button">Logout</button>
    </a>

    <hr>

    <?php if ($_SESSION['nama'] === 'admin') : ?>
        <h3>Manajemen Data Users</h3>

        <table border="1" cellpadding="8">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) : ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>"> <button type="button">Edit</button></a>
                        |
                        <a href="dashboard.php?hapus=<?php echo $row['id']; ?>"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                            <button type="button">Hapus</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>

    
</body>
</html>