<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Product */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="product-view">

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
                <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
                <!--                --><?php //= Html::a('<i class="fa fa-money-bill"></i> Harga Grosir', ['harga-grosir', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) ?>

                <!--                --><?php //= Html::a('<i class="fa fa-print"></i> Cetak Barcode', ['print', 'id' => $model->id], ['class' => 'btn btn-sm btn-success']) ?>
            </div>
        </div>
        <div class="block-content pb-4">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    [
                        'attribute' => 'type',
                        'value' => $model->getTypeString()
                    ],
                    'sku',
                    'name',
                    ['attribute' => 'unit_id', 'value' => $model->unit->name ?? null],
                    'izin_edar',
                    'tanggal_terbit_izin_edar:date',
                    'tanggal_berlaku_izin_edar:date',
                    'pemilik_izin_edar',
                    'pabrik',
                    'cat',
                    'supplier',
                    'kemasan',
                    'isi_kemasan',
                    'description:ntext',
                    'sale_price:currency',
                    'buy_price:currency',
                    ['attribute' => 'product_category_id', 'value' => $model->productCategory->name ?? null],
                    'created_at:datetime',
                    'updated_at:datetime',
                ],
            ]) ?>
        </div>
    </div>


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Daftar Batch
            </h3>
            <div class="block-options">
            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-hover table-striped">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>No.</th>
                    <th>Gudang</th>
                    <th>Tanggal</th>
                    <th>SN</th>
                    <th>ED</th>
                    <th>Tanggal Produksi</th>
                    <th>No. Izin Edar</th>
                    <th>Qty</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php
                foreach ($model->batches as $n=>$batch){
                // print batch in row
                ?>
                <tr class="text-center <?= $batch->is_archived ? '' : 'table-success' ?>">
                    <td><?= $n+1 ?></td>
                    <td><?= Html::a($batch->no, ['/batch/view', 'id' => $batch->id]) ?></td>
                    <td><?= $batch->gudang->name ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->date) ?></td>
                    <td><?= $batch->serial_number ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->expired_date) ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->tanggal_produksi) ?></td>
                    <td><?= $batch->no_izin_edar ?></td>
                    <td><?= $batch->qty ?></td>
                    <td><?= $batch->is_archived ? 'Terarsip' : 'Aktif' ?></td>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>


</div>
