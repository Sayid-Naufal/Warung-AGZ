
<?php
require '../config/koneksi.php';
require 'header.php';

// Mengubah status pesanan
if (isset($_POST['ubah'])) {

    $id = (int) $_POST['id'];
    $status = $_POST['status'];

    $sql = mysqli_prepare(
        $conn,
        "UPDATE pesanan SET status = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($sql, 'si', $status, $id);
    mysqli_stmt_execute($sql);

    header('Location: pesanan.php');
    exit;
}
?>

<section class="panel">

    <h2>Data Pesanan</h2>

    <table>

        <tr>
            <th>No</th>
            <th>Pelanggan</th>
            <th>No. HP</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Ubah Status</th>
        </tr>

        <?php
        $q = mysqli_query(
            $conn,
            "SELECT
                p.*,
                pl.nama_pelanggan,
                pl.no_hp
            FROM pesanan p
            JOIN pelanggan pl ON pl.id = p.pelanggan_id
            ORDER BY p.id DESC"
        );

        while ($r = mysqli_fetch_assoc($q)):
        ?>

        <tr>

            <td>#<?= $r['id'] ?></td>

            <td>
                <?= htmlspecialchars($r['nama_pelanggan']) ?>
            </td>

            <td>
                <?= htmlspecialchars($r['no_hp']) ?>
            </td>

            <td>
                <?= $r['tanggal_pesanan'] ?>
            </td>

            <td>
                Rp<?= number_format($r['total'], 0, ',', '.') ?>
            </td>

            <td>
                <?= htmlspecialchars($r['status']) ?>
            </td>

            <td>
                <form method="post">

                    <input
                           type="hidden"
                        name="id"
                        value="<?= $r['id'] ?>"
                    >

                    <select name="status">

                        <option value="baru"
                            <?= $r['status'] === 'baru' ? 'selected' : '' ?>>
                            Baru
                        </option>

                        <option value="diproses"
                            <?= $r['status'] === 'diproses' ? 'selected' : '' ?>>
                            Diproses
                        </option>

                        <option value="selesai"
                            <?= $r['status'] === 'selesai' ? 'selected' : '' ?>>
                            Selesai
                        </option>

                        <option value="dibatalkan"
                            <?= $r['status'] === 'dibatalkan' ? 'selected' : '' ?>>
                            Dibatalkan
                        </option>

                    </select>

                    <button type="submit" name="ubah">
                        Simpan
                    </button>

                </form>
            </td>

        </tr>

        <?php endwhile; ?>

    </table>

</section>

<?php require 'footer.php'; ?>
