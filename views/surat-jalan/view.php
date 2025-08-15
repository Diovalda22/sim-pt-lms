<?php

use app\models\SuratJalan;
use yii\bootstrap5\Modal;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\SuratJalan $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Surat Jalan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="surat-jalan-view">


    <?php

    Modal::begin([
        'id' => 'form_ubah_status',
        'title' => 'Ubah Status Surat Jalan',
        'size' => Modal::SIZE_LARGE
    ]);

    echo Html::beginForm(['ubah-status', 'id' => $model->id]);

    echo '<div class="mb-3"><label class="form-label">Pilih Status</label>';
    echo Html::dropDownList('status', $model->status, \app\models\SuratJalan::getStatusList(), [
        'class' => 'form-select'
    ]);
    echo '</div>';

    echo Html::submitButton("Simpan", ['class' => 'btn btn-primary']);

    echo Html::endForm();


    Modal::end();
    ?>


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
                <?= Html::a('<i class="fa fa-download"></i> Download PDF', ['download', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) ?>
                <?= Html::a('<i class="fa fa-download"></i> Download PDF (Non Harga)', ['download', 'id' => $model->id, 'non_harga' => 1], ['class' => 'btn btn-sm btn-info']) ?>
                <?= $model->isClose() ? '' : Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('<i class="fa fa-tag"></i> Update Status', '#', [
                    'class' => 'btn btn-sm btn-success',
                    'data-bs-toggle' => "modal",
                    'data-bs-target' => "#form_ubah_status"
                ]) ?>
                <?= $model->isClose() ? '' : Html::a('<i class="fa trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="block-content pb-4">

            <div class="">Progress Surat Jalan :</div>
            <div class="d-flex gap-2 mb-4">
                <button class="btn <?= $model->status == SuratJalan::STATUS_BELUM_DIKIRIM ? 'btn-primary' : 'btn-light' ?> w-100">
                    Belum Dikirim
                </button>
                <button class="btn <?= $model->status == SuratJalan::STATUS_DIKIRIM ? 'btn-primary' : 'btn-light' ?> w-100">
                    Proses Kirim
                </button>
                <button class="btn <?= $model->status == SuratJalan::STATUS_DITERIMA ? 'btn-primary' : 'btn-light' ?> w-100">
                    Diterima
                </button>
                <button class="btn <?= $model->status == SuratJalan::STATUS_CLOSE ? 'btn-success' : 'btn-light' ?> w-100">
                    <?= $model->status == SuratJalan::STATUS_CLOSE ? '<i class="fa fa-check"></i>' : '' ?>
                    Closed
                </button>
            </div>

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'no',
//                    'date:date',
                    [
                        'attribute' => 'date',
                        'value' => Yii::$app->formatter->asDate($model->date, 'php:d F Y')
                    ],
                    [
                        'attribute' => 'contact_id',
                        'format' => 'raw',
                        'value' => Html::a($model->contact->name, ['/contact/view', 'id' => $model->contact_id])
                    ],
                    [
                        'attribute' => 'faktur_penjualan_id',
                        'format' => 'raw',
                        'value' => $model->fakturPenjualan ? Html::a($model->fakturPenjualan->no, ['/faktur-penjualan/view', 'id' => $model->faktur_penjualan_id]) : '-'
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => $model->getStatusHtml()
                    ],
                    'nama_pengirim',
                    'no_hp_pengirim',
                    'nama_penerima',
                    'no_hp_penerima',
                    'note:ntext',
                    'is_tampil_sn:boolean',
                    'is_berpajak:boolean',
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
                <?php if (!$model->isClose()) : ?>
                    <!-- Button trigger modal -->
                    <a href="<?= Url::to(['daftar-barang', 'id' => $model->id]) ?>" type="button"
                       class="btn btn-success btn-sm">
                        <i class="fa fa-edit"></i> Kelola Daftar Barang
                    </a>
                <?php endif; ?>

            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-hover table-striped table-bordered align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th class="text-center">Qty Faktur</th>
                    <th class="text-center">Qty Dikirim</th>
                    <th class="text-center">Qty Diterima</th>
                    <th class="text-center">Qty Kekurangan</th>
                    <th>Tampil Izin Edar?</th>
                    <th>Catatan</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($model->suratJalanProducts) == 0) : ?>
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada produk.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($model->suratJalanProducts as $index => $pbProduct) : ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <?= Html::a($pbProduct->product->getFullname(), ['/product/view', 'id' => $pbProduct->product->id]) ?>
                            <?php if ($pbProduct->batch) {
                                ?>
                                <div>
                                    <b>Batch</b>
                                    : <?= Html::a($pbProduct->batch->no, ['batch/view', 'id' => $pbProduct->batch_id]) ?>
                                </div>
                                <?php
                            } ?>
                            <?php if ($pbProduct->gudang) {
                                ?>
                                <div>
                                    <b>Gudang</b>
                                    : <?= Html::a($pbProduct->gudang->name, ['gudang/view', 'id' => $pbProduct->gudang_id]) ?>
                                </div>
                                <?php
                            } ?>
                            <?php if ($pbProduct->warehouseTransaction) {
                                ?>
                                <div>
                                    <b>WH Trans.</b>
                                    : <?= Html::a($pbProduct->warehouseTransaction->no, ['warehouse-transaction/view', 'id' => $pbProduct->warehouse_transaction_id]) ?>
                                </div>
                                <?php
                            } ?>
                        </td>
                        <td class="text-center">
                            <?= $pbProduct->qty_faktur_penjualan ?>
                        </td>
                        <td class="text-center">
                            <?= $pbProduct->qty_dikirim ?>
                        </td>
                        <td class="text-center">
                            <?= $pbProduct->qty_diterima ?>
                        </td>
                        <td class="text-center">
                            <?= $pbProduct->qty_sisa ?>
                        </td>
                        <td>
                            <?= $pbProduct->is_tampil_izin_edar ? "Ya" : "Tidak" ?>
                            <div>
                                Izin Edar :
                                <code><?= $pbProduct->product->izin_edar ?></code>
                            </div>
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