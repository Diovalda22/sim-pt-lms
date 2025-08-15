<?php
/* @var $data_expired Batch[] */
/* @var $data_expired_2weeks Batch[] */

use app\models\Batch;
use yii\helpers\Html;

if (!isset($pdf)) $pdf = 0;

if ($pdf == 1) {
    echo '<h3>Laporan Product Kadaluarsa</h3>';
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
            <th <?= $bg ?>>No. Batch</th>
            <th <?= $bg ?>>SN</th>
            <th <?= $bg ?>>Tangal Produksi</th>
            <th <?= $bg ?>>Supplier</th>
            <th <?= $bg ?>>No Izin Edar</th>
            <th <?= $bg ?>>ED</th>
            <th <?= $bg ?>>Qty Kadaluarsa</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (count($data_expired) == 0) {
            ?>
            <tr class="text-center">
                <td colspan="10">Tidak ada data</td>
            </tr>
            <?php
        }
        foreach ($data_expired as $n=> $batch) {
            ?>
            <tr>
                <td><?= $n+1 ?></td>
                <td><?= Html::a($batch->product->sku, ['/product/view', 'id'=>$batch->product_id]); ?></td>
                <td><?= Html::a($batch->product->name, ['/product/view', 'id'=>$batch->product_id]); ?></td>
                <td><?= Html::a($batch->no, ['/batch/view', 'id'=>$batch->id]) ?></td>
                <td><?= $batch->serial_number ?></td>
                <td><?= Yii::$app->formatter->asDate($batch->tanggal_produksi) ?></td>
                <td><?= $batch->supplier?->name ?></td>
                <td><?= $batch->no_izin_edar ?></td>
                <td><?= Yii::$app->formatter->asDate($batch->expired_date) ?></td>
                <td><?= Yii::$app->formatter->asDecimal($batch->qty) ?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>

<br />
<br />


<h4 class="mb-1">PRODUCT EXPIRED DALAM 2 MINGGU</h4>
<div>Per tanggal : <?= date('l, d M Y') ?></div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-center">
        <thead class="table-light">
        <tr>
            <th <?= $bg ?>>No.</th>
            <th <?= $bg ?>>SKU</th>
            <th <?= $bg ?>>Product</th>
            <th <?= $bg ?>>No. Batch</th>
            <th <?= $bg ?>>SN</th>
            <th <?= $bg ?>>Tangal Produksi</th>
            <th <?= $bg ?>>Supplier</th>
            <th <?= $bg ?>>No Izin Edar</th>
            <th <?= $bg ?>>ED</th>
            <th <?= $bg ?>>Qty Kadaluarsa</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if (count($data_expired_2weeks) == 0) {
            ?>
            <tr class="text-center">
                <td colspan="10">Tidak ada data</td>
            </tr>
            <?php
        }
        foreach ($data_expired_2weeks as $n=> $batch) {
            ?>
            <tr>
                <td><?= $n+1 ?></td>
                <td><?= Html::a($batch->product->sku, ['/product/view', 'id'=>$batch->product_id]); ?></td>
                <td><?= Html::a($batch->product->name, ['/product/view', 'id'=>$batch->product_id]); ?></td>
                <td><?= Html::a($batch->no, ['/batch/view', 'id'=>$batch->id]) ?></td>
                <td><?= $batch->serial_number ?></td>
                <td><?= Yii::$app->formatter->asDate($batch->tanggal_produksi) ?></td>
                <td><?= $batch->supplier?->name ?></td>
                <td><?= $batch->no_izin_edar ?></td>
                <td><?= Yii::$app->formatter->asDate($batch->expired_date) ?></td>
                <td><?= Yii::$app->formatter->asDecimal($batch->qty) ?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>