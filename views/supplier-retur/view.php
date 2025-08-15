<?php

use app\models\CustomerReturItem;
use app\models\SupplierRetur;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\SupplierRetur $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Supplier Retur', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="supplier-retur-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
                <?= $model->status == SupplierRetur::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= $model->status == SupplierRetur::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-check"></i> Publish', ['publish', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-success',
                    'data' => [
                        'confirm' => 'Apakah anda yakin ingin publish item ini?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= $model->status == SupplierRetur::STATUS_DRAFT ? '' : Html::a('<i class="fa fa-times"></i> Unpublish', ['unpublish', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Apakah anda yakin ingin unpublish item ini?',
                        'method' => 'post',
                    ],
                ]) ?>

                <?= $model->status == SupplierRetur::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="block-content pb-4">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'no',
                    'date:date',
                    [
                        'attribute' => 'contact_id',
                        'format' => 'raw',
                        'value' => $model->contact ? $model->contact->getFullname() : '-'
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => $model->getStatusHtml()
                    ],
                    'note:ntext',
                    'created_at:datetime',
                    'updated_at:datetime',
                    [
                        'attribute' => 'created_by',
                        'value' => $model->createdBy->username
                    ],
                    [
                        'attribute' => 'updated_by',
                        'value' => $model->updatedBy->username
                    ],
                ],
            ]) ?>


            <h5 class="mb-2">Detail Retur :</h5>
            <table class="table table-bordered table-hover">
                <thead class="table-light ">
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-start">Product</th>
                    <th class="text-center">Qty Bagus</th>
                    <th class="text-center">Qty Rusak</th>
                    <th class="text-start">Catatan</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $qty_bagus = 0;
                $qty_rusak = 0;
                foreach ($model->supplierReturItems as $index => $srItem):
                $qty_bagus += $srItem->qty_bagus;
                $qty_rusak += $srItem->qty_rusak;
                ?>
                <tr id="row-<?= $srItem->id ?>">
                    <td class="text-center"><?= $index + 1 ?></td>
                    <td class="text-start">
                        <div class="fw-semibold">
                            <?= Html::a($srItem->product->getFullname(), ['/product/view', 'id'=>$srItem->product->id]) ?>
                        </div>
                        <div>Gudang: <?= $srItem->gudang ? $srItem->gudang->getFullname() : '' ?></div>
                        <div>Batch: <?= $srItem->batch ? Html::a($srItem->batch->getFullname(), ['/batch/view', 'id'=>$srItem->batch->id]) : '' ?></div>
                        <?php if ($srItem->bagusWarehouseTransaction): ?>
                            <div>Warehouse
                                Transaction: <?= Html::a($srItem->bagusWarehouseTransaction->no, ['/warehouse-transaction/view', 'id' => $srItem->bagus_warehouse_transaction_id]) ?></div>
                        <?php endif; ?>
                        <?php if ($srItem->warehouseTransactionRusak): ?>
                            <div>Warehouse
                                Transaction Rusak: <?= Html::a($srItem->warehouseTransactionRusak->no, ['/gudang/wh-trans-rusak', 'id' => $srItem->gudang_id]) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?= Yii::$app->formatter->asDecimal($srItem->qty_bagus) ?>
                    </td>
                    <td class="text-center">
                        <?= Yii::$app->formatter->asDecimal($srItem->qty_rusak) ?>
                    </td>
                    <td>
                        <?= $srItem->catatan ?>
                    </td>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                <tr>
                    <th colspan="2">Total</th>
                    <th class="text-center">
                        <?= Yii::$app->formatter->asDecimal($qty_bagus) ?>
                    </th>
                    <th class="text-center">
                        <?= Yii::$app->formatter->asDecimal($qty_rusak) ?>
                    </th>
                    <th></th>
                </tr>
                </tfoot>
            </table>

        </div>
    </div>
</div>
