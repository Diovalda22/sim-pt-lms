<?php

use app\components\MoneyHelper;
use app\models\PurchasesPayment;
use app\models\Sales;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\YiiAsset;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\PurchaseOrder */

$this->title = $model->no;
$this->params['breadcrumbs'][] = ['label' => 'Purchase Order', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
YiiAsset::register($this);
?>
<div class="purchases-view">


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
                <?= Html::a('<i class="fa fa-download"></i> Download PDF', ['download', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) ?>
                <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('<i class="fa trash"></i> Delete', ['delete', 'id' => $model->id], [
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
                    [
                        'attribute' => 'no',
                    ],
                    'date:date',
                    'due_date:date',
                    [
                        'attribute' => 'contact_id',
                        'value' => $model->contact ? $model->contact->name : null
                    ],
                    'total:currency',
                    'status',
                    'note:ntext',
                    'pemesan:text',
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

            <h4>Item Yang Dibeli:</h4>

            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                <tr>
                    <th class="text-center">#</th>
                    <th>Produk</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Discount</th>
                    <th class="text-end" width="200">Total</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $total = 0;
                foreach ($model->purchaseOrderItems as $n => $item):
                    $total += $item->total;
                    ?>
                    <tr>
                        <td class="text-center"><?= $n + 1 ?></td>
                        <td>
                            <?php if ($item->product) { ?>
                                <a href="<?= Url::to(['/product/view', 'id'=>$item->product_id]) ?>">
                                    <b>
                                        <?= $item->product->sku ?>
                                        <?= $item->product->name ?>
                                        <?= $item->product->unit ? $item->product->unit->name : '' ?>
                                    </b>
                                </a>
                            <?php } ?>
                            <div>
                                <?= $item->text ?>
                            </div>
                        </td>
                        <td class="text-center"><?= Yii::$app->formatter->asDecimal($item->qty) ?></td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($item->price) ?></td>
                        <td class="text-end"><?= Yii::$app->formatter->asDecimal($item->discount) ?> %</td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($item->total) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <?= Html::beginForm() ?>

                <tfoot>
                <tr class="bg-light">
                    <th colspan="5" class="text-end">SUB TOTAL</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->total_sebelum_potongan); ?></th>
                </tr>
                <tr class="bg-light">
                    <th colspan="5" class="text-end">POTONGAN (Rp)</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->potongan); ?></th>
                </tr>
                <tr class="bg-light">
                    <th colspan="5" class="text-end">TOTAL SETELAH POTONGAN</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->total_sebelum_pajak); ?></th>
                </tr>
                <tr class="bg-light">
                    <th colspan="5" class="text-end">TOTAL PAJAK (<?= $model->pajak_nilai ?> %)</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->pajak_total); ?></th>
                </tr>
                <tr class="bg-info text-white">
                    <th colspan="5" class="text-end">TOTAL</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->total); ?></th>
                </tr>
                </tfoot>
                <?= Html::endForm(); ?>
            </table>

            <div class="fst-italic">
                Terbilang : <?= MoneyHelper::terbilang($model->total) ?>
            </div>

        </div>
    </div>

    <?= $this->render('_faktur_pembelian', [
        'model' => $model
    ]) ?>
    <?= $this->render('_penerimaan_barang', [
        'model' => $model
    ]) ?>
</div>
