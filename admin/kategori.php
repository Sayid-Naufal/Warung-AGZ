
<?php
require '../config/koneksi.php';
require 'header.php';

// Menambahkan kategori
if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama_kategori']);

    $sql = mysqli_prepare(
        $conn,
        "INSERT INTO kategori (nama_kategori) VALUES (?)"
    );

    mysqli_stmt_bind_param($sql, 's', $nama);
    mysqli_stmt_execute($sql);

    header('Location: kategori.php');
    exit;
}

// Menghapus kategori
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    $cek = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS jumlah
        FROM menu
        WHERE kategori_id = $id"
    );

    $data = mysqli_fetch_assoc($cek);

    if ((int) $data['jumlah'] == 0) {

        mysqli_query(
            $conn,
            "DELETE FROM kategori WHERE id = $id"
        );

        header('Location: kategori.php');
        exit;

    } else {
        $pesan = 'Kategori masih digunakan oleh menu. Pindahkan atau hapus menu terlebih dahulu.';
    }
}
?>

<!-- Form tambah kategori -->
<section class="panel">

    <h2>Tambah Kategori</h2>

    <?php if (!empty($pesan)): ?>
        <div class="alert">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <label>Nama Kategori</label>

        <input
            type="text"
            name="nama_kategori"
            required
        >

        <button type="submit" name="simpan">
            Simpan Kategori
        </button>

    </form>

</section>

<!-- Daftar kategori -->
<section class="panel">

    <h2>Daftar Kategori</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php
        $q = mysqli_query(
            $conn,
            "SELECT * FROM kategori ORDER BY id"
        );

        while ($r = mysqli_fetch_assoc($q)):
        ?>

        <tr>

            <td><?= $r['id'] ?></td>

            <td>
                <?= htmlspecialchars($r['nama_kategori']) ?>
            </td>

            <td>
                <a
                    class="btn btn-danger"
                    href="?hapus=<?= $r['id'] ?>"
                    onclick="return confirm('Hapus kategori ini?')"
                >
                    Hapus
                </a>
            </td>

        </tr>

        <?php endwhile; ?>

    </table>

</section>

<?php require 'footer.php'; ?>
