<?php

use app\models\Gudang;


/* @var $gudang Gudang */
/* @var $date_mulai string */
/* @var $date_sampai string */

if (!isset($pdf)) {
    $pdf = false;
}
?>


<?php
if ($pdf) {
    ?>
    <h2>Laporan Persediaan - <?= $gudang->name ?></h2>

    <div style="margin-bottom: 14px; border-bottom: 0.3px solid #000; padding-bottom: 10px;">
        Tanggal :
        <b><?= $date_mulai ? Yii::$app->formatter->asDate($date_mulai) : 'Awal' ?></b>
        s/d
        <b><?= $date_sampai ? Yii::$app->formatter->asDate($date_sampai) : 'Akhir' ?></b>
    </div>
<?php } ?>

<table class="table table-bordered table-striped table-hover align-middle">
    <thead class="table-light">
    <tr>
        <th class="text-center">#</th>
        <th>Produk</th>
        <th class="text-center">Satuan</th>
        <th class="text-center">Stock Awal</th>
        <th class="text-center">Arus Masuk</th>
        <th class="text-center">Arus Keluar</th>
        <th class="text-center">Persediaan (Qty)</th>
        <th class="text-center">Hilang</th>
        <th class="text-center">Rusak</th>
    </tr>
    </thead>
    <tbody>
    <tr class="table-light">
        <td colspan="9">
            <b>
                <?= $gudang->name ?>
            </b>
        </td>
    </tr>
    <?php
    if (count($gudang->products) == 0) {
        echo '<tr><td colspan="9">Tidak ada produk di dalam gudang</td></tr>';
    }
    $n = 1;
    foreach ($gudang->products as $product): ?>
        <tr class="fw-sm">
            <td class="text-center"><?= $n ?></Td>
            <td>
                <div class="fs-sm fw-bold"><?= $product->sku ?></div>
                <div>
                    <?= $product->name ?>
                </div>
            </Td>
            <td class="text-center"><?= $product->unit ? $product->unit->name : '' ?></td>
            <td class="text-center">
                <?= $date_mulai ? Yii::$app->formatter->asDecimal($product->getPersediaan($gudang->id, null, $date_mulai)) : 0 ?>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDecimal($product->getArusMasuk($gudang->id, $date_mulai, $date_sampai, true)) ?>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDecimal($product->getArusKeluar($gudang->id, $date_mulai, $date_sampai, true)) ?>
            </td>
            <td class="text-center bg-light-primary">
                <b><?= Yii::$app->formatter->asDecimal($product->getPersediaan($gudang->id, $date_mulai, $date_sampai)) ?></b>
            </td>
            <td class="text-center bg-light-warning">
                <?= Yii::$app->formatter->asDecimal($product->getPersediaanRusak($gudang->id, $date_mulai, $date_sampai, true)) ?>
            </td>
            <td class="text-center bg-light-danger">
                <?= Yii::$app->formatter->asDecimal($product->getPersediaanHilang($gudang->id, $date_mulai, $date_sampai, true)) ?>
            </td>
        </tr>
        <?php
        $n++;
    endforeach; ?>

    </tbody>
</table>