<?php

/* @var \app\models\PurchaseOrder $model */

use yii\helpers\Html;

?>
<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">
            Faktur Pembelian
        </h3>
        <div class="block-options">
        </div>
    </div>
    <div class="block-content pb-4">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Jatuh Tempo</th>
                <th class="text-end">Amount</th>
                <th class="text-end">Amount Paid</th>
                <th class="text-end">Amount Unpaid</th>
            </tr>
            </thead>
            <tbody>
            <?php if(count($model->fakturPembelians) == 0): ?>
            <tr>
                <td colspan="7">Tidak data data.</td>
            </tr>
            <?php endif; ?>
            <?php foreach($model->fakturPembelians as $index=>$fakturPembelian): ?>
            <tr>
                <td><?= $index+1 ?></td>
                <td><?= Html::a($fakturPembelian->no, ['/faktur-pembelian/view', 'id'=>$fakturPembelian->id]) ?></td>
                <td><?= Yii::$app->formatter->asDate($fakturPembelian->date) ?></td>
                <td><?= Yii::$app->formatter->asDate($fakturPembelian->due_date) ?></td>
                <td class="text-end"><?= Yii::$app->formatter->asCurrency($fakturPembelian->amount) ?></td>
                <td class="text-end"><?= Yii::$app->formatter->asCurrency($fakturPembelian->amount_paid) ?></td>
                <td class="text-end"><?= Yii::$app->formatter->asCurrency($fakturPembelian->amount - $fakturPembelian->amount_paid) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>