
<?php
require '../config/koneksi.php';
require 'header.php';

// Mengambil laporan pendapatan harian
$q = mysqli_query(
    $conn,
    "SELECT
        DATE(tanggal_pesanan) AS tanggal,
        COUNT(*) AS jumlah,
        SUM(total) AS pendapatan
    FROM pesanan
    WHERE status <> 'dibatalkan'
    GROUP BY DATE(tanggal_pesanan)
    ORDER BY tanggal DESC"
);

$grand = 0;
?>

<section class="panel">

    <h2>Laporan Pendapatan Harian</h2>

    <table>

        <tr>
            <th>Tanggal</th>
            <th>Jumlah Pesanan</th>
            <th>Pendapatan</th>
        </tr>

        <?php while ($r = mysqli_fetch_assoc($q)): ?>

            <?php
            $grand += (int) $r['pendapatan'];
            ?>

            <tr>
                <td><?= $r['tanggal'] ?></td>

                <td><?= $r['jumlah'] ?></td>

                <td>
                    Rp<?= number_format($r['pendapatan'], 0, ',', '.') ?>
                </td>
            </tr>

        <?php endwhile; ?>

    </table>

    <h3>
        Total pendapatan tercatat:
        Rp<?= number_format($grand, 0, ',', '.') ?>
    </h3>

</section>

<?php require 'footer.php'; ?>
