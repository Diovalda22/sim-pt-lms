<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\PenerimaanBarang $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Penerimaan Barang', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="penerimaan-barang-view">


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
                <?= $model->isDraft() ? Html::a('<i class="fa fa-check"></i> Publish', ['publish', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-success',
                    'data' => [
                        'confirm' => 'Apakah anda yakin ingin publish data ini? Data yang sudah terpublish tidak bisa di edit kembali.',
                        'method' => 'post',
                    ],
                ]) : '' ?>
                <?= $model->isPublish() ? Html::a('<i class="fa fa-times"></i> Unpublish', ['unpublish', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Apakah anda yakin ingin unpublish data ini?',
                        'method' => 'post',
                    ],
                ]) : '' ?>
                <?= $model->isDraft() ? Html::a('<i class="fa fa-edit"></i> Edit Daftar Barang', ['daftar-barang', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) : '' ?>
                <?= $model->isDraft() ? Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) : '' ?>
                <?= $model->isDraft() ? Html::a('<i class="fa trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) : '' ?>
            </div>
        </div>
        <div class="block-content pb-4">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'no',
                    'date:date',
                    'no_surat_jalan',
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => $model->getStatusHtml()
                    ],
                    [
                        'attribute' => 'contact_id',
                        'format' => 'raw',
                        'value' => Html::a($model->contact->name, ['/contact/view', 'id' => $model->contact_id])
                    ],
                    [
                        'attribute' => 'purchase_order_id',
                        'format' => 'raw',
                        'value' => $model->purchaseOrder ? Html::a($model->purchaseOrder->no, ['/contact/view', 'id' => $model->contact_id]) : '-'
                    ],
                    [
                        'attribute' => 'gudang_id',
                        'format' => 'raw',
                        'value' => $model->gudang ? Html::a($model->gudang->fullname, ['/gudang/view', 'id' => $model->gudang_id]) : '-'
                    ],
                    'nama_pengirim',
                    'no_hp_pengirim',
                    'nama_penerima',
                    'note:ntext',
                    [
                        'attribute' => 'file',
                        'format' => 'raw',
                        'value' => $model->file ? Html::a("<i class='fa fa-download'></i> Download File", ['download', 'id' => $model->id], ['target' => '_blank', 'class' => 'btn btn-sm btn-primary']) : '-'
                    ],
                    'created_at:datetime',
                    'updated_at:datetime',
                    'createdBy.username:text:Created By',
                    'updatedBy.username:text:Updated By',
                ],
            ]) ?>

        </div>
    </div>


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Daftar Barang Diterima
            </h3>
            <div class="block-options">
                <?php if($model->isDraft()): ?>
                <!-- Button trigger modal -->
                <a href="<?= Url::to(['daftar-barang', 'id' => $model->id]) ?>" type="button"
                   class="btn btn-success btn-sm">
                    <i class="fa fa-edit"></i> Kelola Daftar Barang
                </a>
                <?php endif ?>

            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th class="text-center">Qty PO</th>
                    <th class="text-center">Qty Diterima</th>
                    <th class="text-center">Qty Kekurangan</th>
                    <th>Catatan</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($model->penerimaanBarangProducts) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada produk.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($model->penerimaanBarangProducts as $index => $pbProduct): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <div class="fw-semibold">
                                <?= Html::a($pbProduct->product->getFullname(), ['/product/view', 'id'=>$pbProduct->product->id]) ?>
                            </div>
                            <div>
                                <span class="fw-medium">Tanggal Produksi</span> : <?= Yii::$app->formatter->asDate($pbProduct->tanggal_produksi) ?>
                            </div>
                            <div>
                                <span class="fw-medium">Expired Date</span> : <?= Yii::$app->formatter->asDate($pbProduct->expired_date) ?>
                            </div>
                            <div>
                                <span class="fw-medium">Serial Number</span> : <?= $pbProduct->serial_number ?>
                            </div>
                            <?php if($pbProduct->batch ){
                                echo '<div><span class="fw-medium">Ref Batch</span> : '.Html::a($pbProduct->batch->no, ['/batch/view', 'id'=>$pbProduct->batch_id]).'</div>';

                            } ?>
                            <?php if($pbProduct->warehouseTransaction ){
                                echo '<div><span class="fw-medium">Ref WH. Trans</span> : '.Html::a($pbProduct->warehouseTransaction->no, ['/warehouse-transaction/view', 'id'=>$pbProduct->warehouse_transaction_id]).'</div>';

                            } ?>
                        </td>
                        <td class="text-center">
                            <?= $pbProduct->qty_purchase_order ?>
                        </td>
                        <td class="text-center">
                            <?= $pbProduct->qty_diterima ?>
                        </td>
                        <td class="text-center">
                            <?= $pbProduct->qty_sisa ?>
                        </td>
                        <td>
                            <?= $pbProduct->note ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
