<?php
/** @var $data array */

/** @var $customer Contact */

use app\models\Contact;
use app\models\FakturPenjualanPayment;

if (!isset($pdf)) $pdf = 0;

if ($pdf == 1) {
    echo '<h3>Laporan Faktur Penjualan</h3>';
}
$bg = '';
if ($pdf == 1) {
    $bg = 'style="background: #eaeaea;"';
}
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
    <table class="table table-hover align-middle">
        <thead class="table-light">
        <tr>
            <th <?= $bg ?>>No.</th>
            <th <?= $bg ?>>Tanggal Faktur</th>
            <th <?= $bg ?>>Nama Customer</th>
            <th <?= $bg ?>>Nama Perusahaan</th>
            <th <?= $bg ?>>NPWP</th>
            <th <?= $bg ?>>No Faktur Pajak</th>
            <th class="text-end" <?= $bg ?>>Jml Setelah PPN (Rp)</th>
            <th class="text-end" <?= $bg ?>>PPN (Rp)</th>
            <th <?= $bg ?>>DPP</th>
            <th <?= $bg ?>>Ongkir</th>
            <th <?= $bg ?>>Status</th>
            <th <?= $bg ?>>Pelunasan Tunai</th>
            <th <?= $bg ?>>Pelunasan Non Tunai</th>
            <th <?= $bg ?>>Tanggal Lunas</th>
            <th <?= $bg ?>>Estimasi PPH 23</th>
            <th <?= $bg ?>>PPH Pasal 22 Pemerintah</th>
            <th <?= $bg ?>>Keterangan</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (count($data) == 0) {
            ?>
            <tr class="text-center">
                <td colspan="14">Tidak ada data</td>
            </tr>
            <?php
        }
        foreach ($data as $row) {
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= Yii::$app->formatter->asDate($row['tanggal']) ?></td>
                <td><?= $row['customer'] ?></td>
                <td><?= $row['company'] ?></td>
                <td><?= $row['npwp'] ?></td>
                <td><?= $row['no'] ?></td>
                <td class="text-end"><?= Yii::$app->formatter->asDecimal($row['jml_setelah_ppn']) ?></td>
                <td class="text-end"><?= Yii::$app->formatter->asDecimal($row['ppn']) ?></td>
                <td class="text-end"><?= Yii::$app->formatter->asDecimal($row['dpp']) ?></td>
                <td class="text-end"><?= Yii::$app->formatter->asDecimal($row['ongkir']) ?></td>
                <td class="text-end"><?= $row['status_payment'] ?></td>
                <td><?= ($row['jenis_pelunasan'] === FakturPenjualanPayment::METHOD_TUNAI) ? "Ya" : "" ?></td>
                <td><?= ($row['jenis_pelunasan'] === FakturPenjualanPayment::METHOD_TRANSFER || $row['jenis_pelunasan'] === FakturPenjualanPayment::METHOD_GIRO_CEK) ? "Ya" : "" ?></td>
                <td><?= $row['tgl_pelunasan'] ? Yii::$app->formatter->asDate($row['tgl_pelunasan']) : "" ?></td>
                <td></td>
                <td></td>
                <td><?= $row['keterangan'] ?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>