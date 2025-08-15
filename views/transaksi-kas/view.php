<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\TransaksiKas */

$this->title = $model->no;
$this->params['breadcrumbs'][] = ['label' => 'Transaksi Kas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="transaksi-kas-view">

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
                <?= Html::a('<i class="fa fa-edit"></i> Update', ['update',
                    'id' => $model->id], ['class' => 'btn btn-primary btn-sm']) ?>
                <?= Html::a('<i class="fa fa-download"></i> Download PDF', ['download',
                    'id' => $model->id], ['class' => 'btn btn-info btn-sm']) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="block-content">


            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'no',
                    [
                        'attribute' => 'kas_id',
                        'format' => 'raw',
                        'value' => Html::a($model->kas->name, ['/kas/view', 'id' => $model->kas_id])
                    ],
                    [
                        'attribute' => 'contact_id',
                        'format' => 'raw',
                        'value' => $model->contact ? Html::a($model->contact->fullname, ['/contact/view', 'id' => $model->contact_id]) :'-'
                    ],
                    'date:date',
                    'total:currency',
                    'typeHtml:raw:Type',
                    'is_withdraw:boolean',
                    'kategoriTransaksi.name:text:Kategori Transaksi',
                    'note:ntext',
                    'bank_nama',
                    'bank_no_rekening',
                    'bank_nama_pemilik',
                    'bank_referensi',
                    'created_at:datetime',
                    'updated_at:datetime',
                    [
                        'attribute' => 'created_by',
                        'value' => $model->createdBy->username ?? null
                    ],
                    [
                        'attribute' => 'updated_by',
                        'value' => $model->updatedBy->username ?? null
                    ],
                ],
            ]) ?>
        </div>
    </div>

</div>
