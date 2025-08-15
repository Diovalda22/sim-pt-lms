<?php
/** @var $data array */

/** @var $product Product */

use app\models\Product;
use app\models\WarehouseTransaction;

if (!isset($pdf)) $pdf = 0;

if ($pdf == 1) {
    echo '<h3>Laporan Stock Product</h3>';
}
$bg = '';
if ($pdf == 1) {
    $bg = 'style="background: #eaeaea;"';
}
?>
<?php if ($product) { ?>
    <table class="table table-bordered table-hover table-condensed">
        <tbody>
        <tr>
            <th width="250">NOMOR IZIN EDAR</th>
            <td><?= $product->izin_edar ?></td>
        </tr>
        <tr>
            <th>NAMA BARANG</th>
            <td><?= $product->name ?></td>
        </tr>
        <tr>
            <th>KEMASAN</th>
            <td><?= $product->kemasan ?></td>
        </tr>
        <tr>
            <th>ISI</th>
            <td><?= $product->isi_kemasan ?></td>
        </tr>
        <tr>
            <th>SATUAN</th>
            <td><?= $product->unit->name ?></td>
        </tr>
        </tbody>
    </table>
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle text-center">
            <thead class="table-light">
            <tr>
                <th <?= $bg ?> rowspan="2">NO.</th>
                <th <?= $bg ?> rowspan="2">SN</th>
                <th <?= $bg ?> rowspan="2">BATCH</th>
                <th <?= $bg ?> rowspan="2">TGL PRODUKSI</th>
                <th <?= $bg ?> rowspan="2">TGL EXPIRED</th>
                <th <?= $bg ?> rowspan="2">STOCK AWAL</th>
                <th style="background: #deffd2" colspan="4" class="text-center">STOCK MASUK</th>
                <th style="background: #ffcaca" colspan="5" class="text-center">STOCK KELUAR</th>
                <th <?= $bg ?> rowspan="2">SISA</th>
                <th <?= $bg ?> rowspan="2">CATATAN</th>
            </tr>
            <tr>
                <th <?= $bg ?>>NO SURAT JALAN MASUK</th>
                <th <?= $bg ?>>SUPPLIER</th>
                <th <?= $bg ?>>JML BARANG MASUK</th>
                <th <?= $bg ?>>TGL MASUK</th>
                <th <?= $bg ?>>NO SJ</th>
                <th <?= $bg ?>>NO FAKTUR KELUAR</th>
                <th <?= $bg ?>>CUSTOMER</th>
                <th <?= $bg ?>>JML BARANG KELUAR</th>
                <th <?= $bg ?>>TGL KELUAR</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (count($data) == 0) {
                ?>
                <tr class="text-center">
                    <td colspan="17">Tidak ada data</td>
                </tr>
                <?php
            }
            foreach ($data as $row) {
                ?>
                <tr>
                    <td><?= $row['no'] ?></td>
                    <td><?= $row['sn'] ?></td>
                    <td><?= $row['batch'] ?></td>
                    <td><?= $row['tanggal_produksi'] ? Yii::$app->formatter->asDate($row['tanggal_produksi']) : '' ?></td>
                    <td><?= $row['ED'] ? Yii::$app->formatter->asDate($row['ED']) : '' ?></td>
                    <td><?= $row['stock_awal'] ?></td>

                    <?php
                    if ($row['type'] == WarehouseTransaction::TYPE_DEBIT) {
                        ?>
                        <td><?= $row['no_faktur_pembelian'] ?></td>
                        <td><?= $row['supplier'] ?></td>
                        <td><?= $row['qty'] ?></td>
                        <td><?= $row['tanggal_masuk'] ? Yii::$app->formatter->asDate($row['tanggal_masuk']) : '' ?></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <?php
                    } else {
                        ?>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td><?= $row['no_surat_jalan'] ?></td>
                        <td><?= $row['no_faktur_penjualan'] ?></td>
                        <td><?= $row['customer'] ?></td>
                        <td><?= $row['qty'] ?></td>
                        <td><?= $row['tanggal'] ? Yii::$app->formatter->asDate($row['tanggal']) : '' ?></td>
                        <?php
                    }
                    ?>
                    <td><?= $row['stock'] ?></td>
                    <td><?= $row['catatan'] ?></td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </div>
<?php } else {
    echo '<div class="text-center mt-4 mb-4">Pilih Gudang & Product terlebih dahulu</div>';
} ?>