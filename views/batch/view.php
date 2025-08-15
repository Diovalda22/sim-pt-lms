<?php

use app\models\WarehouseTransaction;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Batch $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Batches', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="batch-view">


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
                <?= $model->is_archived == 1 ? '' : Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= $model->is_archived == 0 && $model->qty == 0 ? Html::a('<i class="fa fa-box-archive"></i> Arsipkan', ['archive', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-secondary',
                    'data' => [
                        'method' => 'post',
                        'confirm' => 'Apakah anda yakin ingin mengarsipkan batch ini? data yang sudah di arsipkan sudah tidak dapat di pakai',
                    ],
                ]) : '' ?>
                <?= $model->is_archived == 1 ? '' : Html::a('<i class="fa trash"></i> Delete', ['delete', 'id' => $model->id], [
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
//                    'product.name:text:Product',
                    [
                        'attribute' => 'product_id',
                        'format' => 'raw',
                        'value' => Html::a($model->product->getFullname(), ['/product/view', 'id' => $model->product->id]),
                    ],
                    'gudang.name:text:Gudang',
                    'supplier.name:text:Supplier',
                    'serial_number:text',
                    'no_izin_edar:text',
                    'tanggal_produksi:date',
                    'expired_date:date',
                    [
                        'attribute' => 'is_archived',
                        'format' => 'raw',
                        'value' => $model->getIsArchivedHtml()
                    ],
                    [
                        'attribute' => 'qty',
                        'value' => $model->qty . ' ' . $model->product->unit->code
                    ],
                    'harga_beli:currency',
                    'note:ntext'
                ],
            ]) ?>

        </div>
    </div>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Daftar Transaksi Batch
            </h3>
            <div class="block-options">
            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Type</th>
                    <th>Qty</th>
                    <th>Note</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($model->warehouseTransactions) == 0): ?>
                    <tr>
                        <td colspan="6">Tidak ada transaksi</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($model->warehouseTransactions as $index => $wt):
                    /* @var WarehouseTransaction $wt */
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= Html::a($wt->no, ['/warehouse-transaction/view', 'id' => $wt->id]) ?></td>
                        <td><?= Yii::$app->formatter->asDate($wt->date) ?></td>
                        <td><?= $wt->getTypeHtml(); ?></td>
                        <td><?= $wt->qty; ?></td>
                        <td><?= $wt->note; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
