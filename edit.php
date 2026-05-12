<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT id, nama FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan'])) {

    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if (!empty($nama) && !empty($password)) {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt_update = $conn->prepare(
            "UPDATE users SET nama = ?, password = ? WHERE id = ?"
        );
        $stmt_update->bind_param("ssi", $nama, $hashed_password, $id);

        if ($stmt_update->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            $pesan = "Gagal memperbarui data.";
        }

        $stmt_update->close();
    } else {
        $pesan = "Nama dan password wajib diisi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit Data Pengguna</h2>

    <?php if (!empty($pesan)) : ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
        <br><br>

        <label>Password Baru:</label><br>
        <input type="password" name="password" placeholder="Masukkan Password Baru" required >
        <br><br>
        <button type="submit" name="simpan"> Simpan Perubahan</button>

       <a href="dashboard.php"> <button type="button">Batal</button> </a>
    </form>
</body>
</html>