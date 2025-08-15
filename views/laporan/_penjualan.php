<?php
/** @var $data array */

/** @var $customer Contact */

use app\models\Contact;

?>
<?php if ($customer) { ?>
    <table class="table table-bordered table-hover table-condensed">
        <tbody>
        <tr>
            <th width="160">Customer</th>
            <td><?= $customer->name ?></td>
        </tr>
        <tr>
            <th>Company</th>
            <td><?= $customer->company ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?= $customer->address ?></td>
        </tr>
        <tr>
            <th>City</th>
            <td><?= $customer->city ?></td>
        </tr>
        <tr>
            <th>Telp</th>
            <td><?= $customer->phone ?? '-' ?> / <?= $customer->phone ?? '-' ?>  </td>
        </tr>
        <tr>
            <th>WA</th>
            <td><?= $customer->whatsapp ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= $customer->email ?></td>
        </tr>
        </tbody>
    </table>
<?php } ?>
<div class="table-responsive">
    <table class="table table-hover align-middle  table-bordered">
        <thead class="table-light text-center">
        <tr>
            <th rowspan="2">No.</th>
            <th rowspan="2">Tanggal Pembelian</th>
            <th rowspan="2">No. Faktur</th>
            <th rowspan="2">No. Faktur Pajak</th>
            <th rowspan="2">Nama Contact</th>
            <th rowspan="2">Nama Perusahaan</th>
            <th rowspan="2">NPWP</th>
            <th rowspan="2">Nama Barang</th>
            <th>Harga Barang Satuan</th>
            <th rowspan="2">Jml. Pembelian</th>
            <th rowspan="2">Satuan</th>
            <th rowspan="2">Disc (%)</th>
            <th rowspan="2">PPN (%)</th>
            <th>Harga Barang Total</th>
            <th>Harga Barang Total</th>
            <th rowspan="2">Ongkos Kirim</th>
            <th>Harga Barang Total Faktur</th>
            <th colspan="3">Pelunasan</th>
            <th rowspan="2">Keterangan</th>
        </tr>
        <tr>
            <th>(Belum Termasuk PPN)</th>
            <th>(Belum Termasuk PPN)</th>
            <th>(Sudah Termasuk PPN)</th>
            <th>(Sudah Termasuk PPN & Ongkos Kirim)</th>
            <th>Tunai</th>
            <th>Non Tunai</th>
            <th>Tgl. Lunas</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (count($data) == 0) {
            ?>
            <tr class="text-center">
                <td colspan="18">Tidak ada data</td>
            </tr>
            <?php
        }
        $n = 0;
        $last_faktur_id = null;
        foreach ($data as $row) {
            $is_diff = $last_faktur_id != $row['faktur_id'];
            $last_faktur_id = $row['faktur_id'];

            $n++;
            ?>
            <tr class="text-center">
                <td><?= $n ?></td>
                <td><?=  $is_diff ? Yii::$app->formatter->asDate($row['tanggal_pembelian']) : '' ?></td>
                <td><?= $is_diff ? $row['no_faktur'] : '' ?></td>
                <td><?= $is_diff ? $row['no_faktur_pajak'] : '' ?></td>
                <td><?= $is_diff ? $row['nama_contact'] : '' ?></td>
                <td><?= $is_diff ? $row['nama_perusahaan'] : '' ?></td>
                <td><?= $is_diff ? $row['npwp'] : '' ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td><?= Yii::$app->formatter->asDecimal($row['harga_satuan']) ?></td>
                <td><?= $row['jml_pembelian'] ?></td>
                <td><?= $row['satuan'] ?></td>
                <td><?= Yii::$app->formatter->asDecimal($row['discount']) ?></td>
                <td><?= Yii::$app->formatter->asDecimal($row['ppn']) ?></td>
                <td><?= Yii::$app->formatter->asDecimal($row['harga_barang_total_belum_pajak']) ?></td>
                <td><?= Yii::$app->formatter->asDecimal($row['harga_barang_total']) ?></td>
                <td><?= $is_diff ? Yii::$app->formatter->asDecimal($row['ongkir']) : '' ?></td>
                <td><?= $is_diff ? Yii::$app->formatter->asDecimal($row['harga_barang_total_faktur']) : '' ?></td>
                <td><?= $is_diff ? ($row['pelunasan_tunai'] ? 'Ya' : '') : '' ?></td>
                <td><?= $is_diff ? ($row['pelunasan_non_tunai'] ? 'Ya' : '') : '' ?></td>
                <td><?= $is_diff && $row['tanggal_lunas'] ? Yii::$app->formatter->asDate($row['tanggal_lunas']) : '' ?></td>
                <td><?= $is_diff ? $row['keterangan'] : '' ?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>