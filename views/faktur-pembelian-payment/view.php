<?php

use app\models\FakturPembelianPayment;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\YiiAsset;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\FakturPembelianPayment $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Faktur Pembelian Payment', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
YiiAsset::register($this);
?>
<div class="faktur-pembelian-payment-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
                <?=  $model->status == FakturPembelianPayment::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?php
                if ($model->status == FakturPembelianPayment::STATUS_DRAFT) {
                    $msg = '';
                    if($model->amount < $model->fakturPembelian->amount){
                        $kekurangan = $model->fakturPembelian->amount - $model->amount;
                        $msg = ' Pembayaran ini kurang Rp '.Yii::$app->formatter->asDecimal($kekurangan).' dari total tagihan Rp '.Yii::$app->formatter->asDecimal($model->fakturPembelian->amount);
                    }

                    echo Html::a('<i class="fa fa-check"></i> Publish', ['publish', 'id' => $model->id], [
                        'class' => 'btn btn-sm btn-success',
                        'data' => [
                            'method' => 'post',
                            'confirm'=>'Apakah anda yakin ingin mempublish pembayaran ini?'.$msg
                        ],
                    ]);
                } else {
                    echo Html::a('<i class="fa fa-times"></i> Unpublish', ['unpublish', 'id' => $model->id], [
                        'class' => 'btn btn-sm btn-danger',
                        'data' => [
                            'method' => 'post',
                        ],
                    ]);
                } ?>
                <?= $model->status == FakturPembelianPayment::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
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
                    [
                        'attribute' => 'contact_id',
                        'format' => 'raw',
                        'value' => Html::a($model->contact->fullname, ['/contact/view', 'id' => $model->contact_id])
                    ],
                    [
                        'attribute' => 'faktur_pembelian_id',
                        'format' => 'raw',
                        'value' => $model->fakturPembelian ? Html::a($model->fakturPembelian->fullname, ['/faktur-pembelian/view', 'id' => $model->faktur_pembelian_id]) : '-'
                    ],
                    'date:date',
                    [
                        'attribute' => 'method',
                        'value' => $model->getMethodString()
                    ],
                    'amount:currency',
                    'note:ntext',
                    [
                        'attribute' => 'transaksi_kas_id',
                        'format' => 'raw',
                        'value' => $model->transaksiKas ? Html::a($model->transaksiKas->fullname, ['/transaksi-kas/view', 'id' => $model->transaksi_kas_id]) : '-'
                    ],
                    [
                        'attribute' => 'kas_id',
                        'format' => 'raw',
                        'value' => $model->kas ? Html::a($model->kas->name, ['/kas/view', 'id' => $model->kas_id]) : '-'
                    ],
                    [
                        'attribute' => 'file',
                        'format' => 'raw',
                        'value' => $model->file ? Html::a("<i class='fa fa-download'></i> Download File", ['download', 'id' => $model->id], ['target' => '_blank', 'class' => 'btn btn-sm btn-primary']) : '-'
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => $model->getStatusHtml()
                    ],
                    'bank_nama',
                    'bank_no_rekening',
                    'bank_nama_pemilik',
                    'bank_referensi',
                    'created_at:datetime',
                    'updated_at:datetime',
                    'createdBy.username:text:Created By',
                    'updatedBy.username:text:Updated By',
                ],
            ]) ?>

        </div>
    </div>
</div>
