<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\WarehouseTransaction */

$this->title = $model->no;
$this->params['breadcrumbs'][] = ['label' => 'Warehouse Transactions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="warehouse-transaction-view">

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
                <?= $model->is_valid ? '' : Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= $model->is_valid ? '' : Html::a('<i class="fa trash"></i> Delete', ['delete', 'id' => $model->id], [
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
                    'no',
                    'date:date',
                    'typeHtml:raw:Type',
                    [
                        'attribute' => 'product_id',
                        'format' => 'raw',
                        'value' => Html::a($model->product->getSkuNameDanUnit(), ['/product/view',
                            'id' => $model->product_id])
                    ],
                    [
                        'attribute' => 'gudang_id',
                        'format' => 'raw',
                        'value' => Html::a($model->gudang->fullname, ['/gudang/view',
                            'id' => $model->gudang_id])
                    ],
                    [
                        'attribute' => 'batch_id',
                        'format' => 'raw',
                        'value' => Html::a($model->batch->fullname, ['/batch/view',
                            'id' => $model->batch_id])
                    ],
                    'qty',
                    'note:ntext',
                    [
                        'attribute' => 'is_valid',
                        'format' => 'raw',
                        'value' => $model->is_valid ? '<span class="badge bg-success">Valid</span>' : '<span class="badge bg-secondary">Belum Valid</span> Silahkan lakukan stock opname untuk memvalidasi stock.'
                    ],
                    [
                        'attribute' => 'stock_opname_id',
                        'format' => 'raw',
                        'value' => $model->stockOpname ? Html::a($model->stockOpname->no, ['/stock-opname/view', 'id'=>$model->stock_opname_id]) : '-'
                    ],
                    'created_at:datetime',
                    'updated_at:datetime',
                    [
                        'attribute' => 'created_by',
                        'value' => $model->createdBy ? $model->createdBy->username : null
                    ],
                    [
                        'attribute' => 'updated_by',
                        'value' => $model->updatedBy ? $model->updatedBy->username : null
                    ],
                ],
            ]) ?>
        </div>
    </div>

</div>
