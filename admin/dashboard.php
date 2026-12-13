
<?php
require '../config/koneksi.php';
require 'header.php';

// Menghitung total data
$menu = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM menu"))[0];

$pesanan = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pesanan"))[0];

$pelanggan = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pelanggan"))[0];

// Menghitung total pendapatan
$pendapatan = mysqli_fetch_row(mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total), 0) FROM pesanan
    WHERE status <> 'dibatalkan'"
))[0];
?>

<!-- Kartu Dashboard -->
<section class="cards">

    <div class="card">
        <h3>Total Menu</h3>
        <strong><?= $menu ?></strong>
    </div>

    <div class="card">
        <h3>Total Pesanan</h3>
        <strong><?= $pesanan ?></strong>
    </div>

    <div class="card">
        <h3>Total Pelanggan</h3>
        <strong><?= $pelanggan ?></strong>
    </div>

    <div class="card">
        <h3>Total Pendapatan</h3>
        <strong>
            Rp<?= number_format($pendapatan, 0, ',', '.') ?>
        </strong>
    </div>

</section>

<!-- Pesanan Terbaru -->
<section class="panel">

    <h2>Pesanan Terbaru</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
        </tr>

        <?php
        $q = mysqli_query(
            $conn,
            "SELECT p.*, pl.nama_pelanggan
            FROM pesanan p
            JOIN pelanggan pl ON pl.id = p.pelanggan_id
            ORDER BY p.id DESC
            LIMIT 8"
        );

        while ($r = mysqli_fetch_assoc($q)):
        ?>

        <tr>
            <td>#<?= $r['id'] ?></td>

            <td>
                <?= htmlspecialchars($r['nama_pelanggan']) ?>
            </td>

            <td><?= $r['tanggal_pesanan'] ?></td>

            <td>
                Rp<?= number_format($r['total'], 0, ',', '.') ?>
            </td>

            <td>
                <?= htmlspecialchars($r['status']) ?>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>

</section>

<?php require 'footer.php'; ?>
