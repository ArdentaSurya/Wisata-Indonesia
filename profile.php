<?php
include "koneksi.php";

$username = $_SESSION['username'];

$stmt = $conn->prepare("SELECT * FROM user WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<div class="container mt-4">
    <form method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Username</label>
        <input type="text" class="form-control" value="<?= $user['username'] ?>" readonly>
    </div>

    <div class="mb-3">
        <label>Ganti Password</label>
        <input type="password" name="password" class="form-control"
            placeholder="Tuliskan Password Baru Jika Ingin Mengganti Password">
    </div>

    <div class="mb-3">
        <label>Ganti Foto Profil</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <div class="mb-3">
        <label>Foto Profil Saat Ini</label><br>
        <?php if ($user['foto'] != '') { ?>
            <img src="img/<?= $user['foto'] ?>" width="120" class="rounded">
        <?php } ?>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </form>
</div>

<?php
if (isset($_POST['simpan'])) {

    // Ganti Password
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE user SET password=? WHERE username=?");
        $stmt->bind_param("ss", $password, $username);
        $stmt->execute();
    }

    // Ganti Foto
    if (!empty($_FILES['foto']['name'])) {
        $nama = $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/$nama");

        $stmt = $conn->prepare("UPDATE user SET foto=? WHERE username=?");
        $stmt->bind_param("ss", $nama, $username);
        $stmt->execute();
    }

    echo "<script>alert('Profile berhasil diperbarui');location='admin.php?page=profile';</script>";
}
?>

