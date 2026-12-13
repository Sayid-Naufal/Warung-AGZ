
<?php
require '../config/koneksi.php';
require 'header.php';
?>

<section class="panel">

    <h2>Data Pelanggan</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>No. HP</th>
            <th>Tanggal Terdaftar</th>
            <th>Total Pesanan</th>
        </tr>

        <?php
        $q = mysqli_query(
            $conn,
            "SELECT
                pl.*,
                COUNT(p.id) AS total_pesanan
            FROM pelanggan pl
            LEFT JOIN pesanan p
                ON p.pelanggan_id = pl.id
            GROUP BY pl.id
            ORDER BY pl.id DESC"
        );

        while ($r = mysqli_fetch_assoc($q)):
        ?>

        <tr>

            <td><?= $r['id'] ?></td>

            <td>
                <?= htmlspecialchars($r['nama_pelanggan']) ?>
            </td>

            <td>
                <?= htmlspecialchars($r['no_hp']) ?>
            </td>

            <td>
                <?= $r['dibuat_pada'] ?>
            </td>

            <td>
                <?= $r['total_pesanan'] ?>
            </td>

        </tr>

        <?php endwhile; ?>

    </table>

</section>

<?php require 'footer.php'; ?>
