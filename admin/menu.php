
<?php
require '../config/koneksi.php';
require 'header.php';

// Menambahkan menu
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_menu']);
    $kategori = (int) $_POST['kategori_id'];
    $harga = (int) $_POST['harga'];
    $deskripsi = trim($_POST['deskripsi']);

    $gambar = '';

    // Upload gambar
    if (!empty($_FILES['gambar']['name'])) {
        $nama_gambar = $_FILES['gambar']['name'];
        $tmp_gambar = $_FILES['gambar']['tmp_name'];

        $ekstensi = strtolower(pathinfo($nama_gambar, PATHINFO_EXTENSION));
        $daftar_ekstensi = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ekstensi, $daftar_ekstensi)) {
            $gambar = time() . '_' . basename($nama_gambar);
            $tujuan = '../assets/images/' . $gambar;

            if (!move_uploaded_file($tmp_gambar, $tujuan)) {
                $gambar = '';
            }
        }
    }

    $sql = mysqli_prepare(
        $conn,
        "INSERT INTO menu
        (kategori_id, nama_menu, harga, gambar, deskripsi)
        VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $sql,
        'isiss',
        $kategori,
        $nama,
        $harga,
        $gambar,
        $deskripsi
    );

    mysqli_stmt_execute($sql);

    header('Location: menu.php');
    exit;
}

// Menghapus menu
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $cek = mysqli_query($conn, "SELECT gambar FROM menu WHERE id = $id");
    $data = mysqli_fetch_assoc($cek);

    if ($data && $data['gambar'] != '') {
        $file = '../assets/images/' . $data['gambar'];

        if (file_exists($file)) {
            unlink($file);
        }
    }

    mysqli_query($conn, "DELETE FROM menu WHERE id = $id");

    header('Location: menu.php');
    exit;
}

// Mengubah status menu
if (isset($_GET['status'])) {
    $id = (int) $_GET['status'];

    mysqli_query(
        $conn,
        "UPDATE menu
        SET status = IF(status='tersedia','habis','tersedia')
        WHERE id = $id"
    );

    header('Location: menu.php');
    exit;
}
?>

<section class="panel">
    <h2>Tambah Menu Makanan</h2>

    <form method="post" enctype="multipart/form-data">

        <div class="form-grid">

            <div>
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" required>
            </div>

            <div>
                <label>Kategori</label>

                <select name="kategori_id" required>
                    <?php
                    $kategori = mysqli_query(
                        $conn,
                        "SELECT * FROM kategori ORDER BY nama_kategori"
                    );

                    while ($data = mysqli_fetch_assoc($kategori)):
                    ?>
                        <option value="<?= $data['id'] ?>">
                            <?= htmlspecialchars($data['nama_kategori']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label>Harga</label>
                <input type="number" name="harga" min="0" required>
            </div>

            <div>
                <label>Foto Menu</label>
                <input
                    type="file"
                    name="gambar"
                    id="gambar"
                    accept=".jpg,.jpeg,.png,.webp"
                    onchange="previewGambar(event)"
                >
            </div>

        </div>

        <div style="margin-top:15px;">
            <label>Preview Foto</label>
            <br>

            <img
                id="preview"
                src=""
                alt="Preview foto menu"
                style="display:none; width:150px; height:120px;
                object-fit:cover; border-radius:8px; margin-top:10px;"
            >
        </div>

        <div style="margin-top:15px;">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3"></textarea>
        </div>

        <button type="submit" name="simpan">
            Simpan Menu
        </button>

    </form>
</section>

<section class="panel">
    <h2>Daftar Menu</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Foto</th>
            <th>Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $menu = mysqli_query(
            $conn,
            "SELECT m.*, k.nama_kategori
            FROM menu m
            JOIN kategori k ON k.id = m.kategori_id
            ORDER BY m.id DESC"
        );

        while ($data = mysqli_fetch_assoc($menu)):
        ?>

        <tr>
            <td><?= $data['id'] ?></td>

            <td>
                <?php if (!empty($data['gambar'])): ?>
                    <img
                        src="../assets/images/<?= rawurlencode($data['gambar']) ?>"
                        alt="Foto menu"
                        style="width:70px; height:60px;
                        object-fit:cover; border-radius:6px;"
                    >
                <?php else: ?>
                    Belum ada foto
                <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($data['nama_menu']) ?></td>

            <td><?= htmlspecialchars($data['nama_kategori']) ?></td>

            <td>
                Rp<?= number_format($data['harga'], 0, ',', '.') ?>
            </td>

            <td><?= htmlspecialchars($data['status']) ?></td>

            <td>
                <a class="btn btn-light"
                   href="?status=<?= $data['id'] ?>">
                    Ubah Status
                </a>

                <a class="btn btn-danger"
                   href="?hapus=<?= $data['id'] ?>"
                   onclick="return confirm('Yakin ingin menghapus menu ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php endwhile; ?>
    </table>
</section>

<script>
function previewGambar(event) {
    const gambar = document.getElementById('preview');
    const file = event.target.files[0];

    if (file) {
        gambar.src = URL.createObjectURL(file);
        gambar.style.display = 'block';
    } else {
        gambar.src = '';
        gambar.style.display = 'none';
    }
}
</script>

<?php require 'footer.php'; ?>
