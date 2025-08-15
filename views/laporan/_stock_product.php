<?php
/** @var $data array */

/** @var $product Product */

use app\models\Product;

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
            <th width="160">Product</th>
            <td><?= $product->name ?></td>
        </tr>
        <tr>
            <th>SKU</th>
            <td><?= $product->sku ?></td>
        </tr>
        <tr>
            <th>Unit</th>
            <td><?= $product->unit?->name ?></td>
        </tr>
        <tr>
            <th>Product Category</th>
            <td><?= $product->productCategory->name ?></td>
        </tr>
        </tbody>
    </table>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
            <tr>
                <th <?= $bg ?>>No.</th>
                <th <?= $bg ?>>Tanggal</th>
                <th <?= $bg ?>>Jenis</th>
                <th <?= $bg ?>>Qty</th>
                <th <?= $bg ?>>Batch</th>
                <th <?= $bg ?>>SJ</th>
                <th <?= $bg ?>>Penerima</th>
                <th <?= $bg ?>>Customer</th>
                <th <?= $bg ?>>Supplier</th>
                <th <?= $bg ?>>ED</th>
                <th <?= $bg ?>>Harga Jual</th>
                <th <?= $bg ?>>Harga Beli</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (count($data) == 0) {
                ?>
                <tr class="text-center">
                    <td colspan="12">Tidak ada data</td>
                </tr>
                <?php
            }
            foreach ($data as $row) {
                ?>
                <tr>
                    <td><?= $row['no'] ?></td>
                    <td><?= Yii::$app->formatter->asDate($row['tanggal']) ?></td>
                    <td><?= $row['jenis'] ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td><?= $row['batch'] ?></td>
                    <td><?= $row['surat_jalan'] ?></td>
                    <td><?= $row['penerima'] ?></td>
                    <td><?= $row['customer'] ?></td>
                    <td><?= $row['supplier'] ?></td>
                    <td><?= Yii::$app->formatter->asDate($row['ED']) ?></td>
                    <td>Rp <?= Yii::$app->formatter->asDecimal($row['harga_jual']) ?></td>
                    <td>Rp <?= Yii::$app->formatter->asDecimal($row['harga_beli']) ?></td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </div>
<?php }else{
    echo '<div class="text-center mt-4 mb-4">Pilih Product terlebih dahulu</div>';
} ?>