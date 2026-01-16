<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM gallery 
        WHERE deskripsi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%$keyword%";
$stmt->bind_param("sss", $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();
$no = 1;

while ($row = $hasil->fetch_assoc()) {
?>
<tr>
    <td><?= $no++ ?></td>

    <td>
        <?= $row["deskripsi"] ?><br>
        <small>pada : <?= $row["tanggal"] ?> | oleh : <?= $row["username"] ?></small>
    </td>

    <td>
        <?php
        if ($row["gambar"] != '' && file_exists('img/'.$row["gambar"])) {
            echo '<img src="img/'.$row["gambar"].'" class="img-fluid" alt="Gambar">';
        }
        ?>
    </td>

    <td>
        <a href="#" title="edit" class="badge rounded-pill text-bg-success"
            data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id_gallery"] ?>">
            <i class="bi bi-pencil"></i>
        </a>

        <a href="#" title="delete" class="badge rounded-pill text-bg-danger"
            data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id_gallery"] ?>">
            <i class="bi bi-x-circle"></i>
        </a>

        <!-- MODAL EDIT -->
        <div class="modal fade" id="modalEdit<?= $row["id_gallery"] ?>" 
            data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">

            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Edit Gambar</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form method="post" enctype="multipart/form-data">
                        <div class="modal-body">

                            <input type="hidden" name="id" value="<?= $row["id_gallery"] ?>">

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" required><?= $row["deskripsi"] ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ganti Gambar</label>
                                <input type="file" name="gambar" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gambar Lama</label><br>
                                <?php
                                if ($row["gambar"] != '' && file_exists('img/'.$row["gambar"])) {
                                    echo '<img src="img/'.$row["gambar"].'" class="img-fluid">';
                                }
                                ?>
                                <input type="hidden" name="gambar_lama" value="<?= $row["gambar"] ?>">
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <input type="submit" name="simpan" value="simpan" class="btn btn-primary">
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <!-- MODAL HAPUS -->
        <div class="modal fade" id="modalHapus<?= $row["id_gallery"] ?>" 
            data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">

            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Konfirmasi Hapus Gambar</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form method="post">
                        <div class="modal-body">
                            Yakin akan menghapus gambar ini?
                            <input type="hidden" name="id" value="<?= $row["id_gallery"] ?>">
                            <input type="hidden" name="gambar" value="<?= $row["gambar"] ?>">
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                            <input type="submit" name="hapus" value="hapus" class="btn btn-primary">
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </td>
</tr>
<?php 
}
?>
