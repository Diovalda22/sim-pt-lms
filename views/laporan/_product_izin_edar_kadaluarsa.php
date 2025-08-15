<?php
/* @var $data_expired Product[] */

/* @var $data_expired_2weeks Product[] */

use app\models\Product;
use yii\helpers\Html;

if (!isset($pdf)) $pdf = 0;

if ($pdf == 1) {
    echo '<h3>Laporan Product  Izin EdarKadaluarsa</h3>';
}
$bg = '';
if ($pdf == 1) {
    $bg = 'style="background: #eaeaea;"';
}
?>
<h4 class="mb-1">PRODUCT EXPIRED</h4>
<div>Per tanggal : <?= date('l, d M Y') ?></div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-center">
        <thead class="table-light">
        <tr>
            <th <?= $bg ?>>No.</th>
            <th <?= $bg ?>>SKU</th>
            <th <?= $bg ?>>Product</th>
            <th <?= $bg ?>>Supplier</th>
            <th <?= $bg ?>>No. Izin Edar</th>
            <th <?= $bg ?>>Tanggal Terbit Izin Edar</th>
            <th <?= $bg ?>>Tanggal Berlaku Izin Edar</th>
            <th <?= $bg ?>>Pemilik Izin Edar</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (count($data_expired) == 0) {
            ?>
            <tr class="text-center">
                <td colspan="9">Tidak ada data</td>
            </tr>
            <?php
        }
        foreach ($data_expired as $n => $product) {
            ?>
            <tr>
                <td><?= $n + 1 ?></td>
                <td><?= Html::a($product->sku, ['/product/view', 'id' => $product->id]); ?></td>
                <td><?= Html::a($product->name, ['/product/view', 'id' => $product->id]); ?></td>
                <td><?= $product->supplier ?></td>
                <td><?= $product->izin_edar ?></td>
                <td><?= $product->tanggal_terbit_izin_edar && $product->tanggal_terbit_izin_edar != '0000-00-00' ? Yii::$app->formatter->asDate($product->tanggal_terbit_izin_edar) : '' ?></td>
                <td><?= $product->tanggal_berlaku_izin_edar && $product->tanggal_berlaku_izin_edar != '0000-00-00' ? Yii::$app->formatter->asDate($product->tanggal_berlaku_izin_edar) : '' ?></td>
                <td><?= $product->pemilik_izin_edar ?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>

<br/>
<br/>


<h4 class="mb-1">PRODUCT EXPIRED DALAM 2 MINGGU</h4>
<div>Per tanggal : <?= date('l, d M Y') ?></div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-center">
        <thead class="table-light">
        <tr>
            <th <?= $bg ?>>No.</th>
            <th <?= $bg ?>>SKU</th>
            <th <?= $bg ?>>Product</th>
            <th <?= $bg ?>>Supplier</th>
            <th <?= $bg ?>>No. Izin Edar</th>
            <th <?= $bg ?>>Tanggal Terbit Izin Edar</th>
            <th <?= $bg ?>>Tanggal Berlaku Izin Edar</th>
            <th <?= $bg ?>>Pemilik Izin Edar</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (count($data_expired_2weeks) == 0) {
            ?>
            <tr class="text-center">
                <td colspan="9">Tidak ada data</td>
            </tr>
            <?php
        }
        foreach ($data_expired_2weeks as $n => $product) {
            ?>
            <tr>
                <td><?= $n + 1 ?></td>
                <td><?= Html::a($product->sku, ['/product/view', 'id' => $product->id]); ?></td>
                <td><?= Html::a($product->name, ['/product/view', 'id' => $product->id]); ?></td>
                <td><?= $product->supplier ?></td>
                <td><?= $product->izin_edar ?></td>
                <td><?= $product->tanggal_terbit_izin_edar && $product->tanggal_terbit_izin_edar != '0000-00-00' ? Yii::$app->formatter->asDate($product->tanggal_terbit_izin_edar) : '' ?></td>
                <td><?= $product->tanggal_berlaku_izin_edar && $product->tanggal_berlaku_izin_edar != '0000-00-00' ? Yii::$app->formatter->asDate($product->tanggal_berlaku_izin_edar) : '' ?></td>
                <td><?= $product->pemilik_izin_edar ?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>