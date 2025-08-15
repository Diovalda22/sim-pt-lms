<?php

use app\components\MoneyHelper;
use app\models\CustomerReturItem;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\CustomerRetur $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Customer Retur', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="customer-retur-view">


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
                <?= $model->status == \app\models\CustomerRetur::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= $model->status == \app\models\CustomerRetur::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-check"></i> Publish', ['publish', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-success',
                    'data' => [
                        'confirm' => 'Apakah yakin ingin publish data ini?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= $model->status == \app\models\CustomerRetur::STATUS_DRAFT ? '' : Html::a('<i class="fa fa-times"></i> Unpublish', ['unpublish', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Apakah yakin ingin unpublish data ini?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= $model->status == \app\models\CustomerRetur::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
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
                        'attribute' => 'faktur_penjualan_id',
                        'format' => 'raw',
                        'value' => Html::a($model->fakturPenjualan->no, ['/faktur-penjualan/view', 'id' => $model->faktur_penjualan_id])
                    ],
                    [
                        'attribute' => 'jenis_pajak_id',
                        'format' => 'raw',
                        'value' => $model->jenisPajak ? $model->jenisPajak->getFullname() : '-'
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => $model->getStatusHtml()
                    ],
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
                    [
                        'attribute' => 'kas_id',
                        'label' => 'Ref.  Kas',
                        'format' => 'raw',
                        'value' => $model->kas ? Html::a($model->kas->name, ['/kas/view', 'id' => $model->kas]) : '-'
                    ],
                    [
                        'attribute' => 'transaksi_kas_id',
                        'label' => 'Ref. Transaksi Kas',
                        'format' => 'raw',
                        'value' => $model->transaksiKas ? Html::a($model->transaksiKas->no, ['/transaksi-kas/view', 'id' => $model->transaksi_kas_id]) : '-'
                    ],
                ],
            ]) ?>


            <h5 class="mb-2">Detail Retur :</h5>
            <table class="table table-bordered table-hover">
                <thead class="table-light ">
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-start">Item Retur</th>
                    <th class="text-start">Pengganti</th>
                    <th class="text-end">Nilai</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($model->customerReturItems as $index => $cRitem):
                    ?>
                    <tr id="row-<?= $cRitem->id ?>">
                        <td class="text-center"><?= $index + 1 ?></td>
                        <td class="text-start">
                            <div class="fw-semibold">
                                <?= Html::a($cRitem->product->getFullname(), ['/product/view', 'id'=>$cRitem->product->id]) ?>
                            </div>
                            <div>
                                Qty Bagus :
                                <?= $cRitem->qty_bagus ?>
                            </div>
                            <div>
                                Qty Rusak :
                                <?= $cRitem->qty_rusak ?>
                            </div>
                            <div class="fs-sm text-muted mb-2">
                                <?= $cRitem->catatan ?>
                            </div>
                            <?php if ($cRitem->bagusWarehouseTransaction) { ?>
                                <div class="fs-sm text-muted">
                                    WH Trans. Bagus
                                    : <?= Html::a($cRitem->bagusWarehouseTransaction->no, ['/warehouse-transaction/view', 'id' => $cRitem->bagus_warehouse_transaction_id]) ?>
                                </div>
                            <?php } ?>
                            <?php if ($cRitem->rusakWarehouseTransaction) { ?>
                                <div class="fs-sm text-muted">
                                    WH Trans. Rusak
                                    : <?= Html::a($cRitem->rusakWarehouseTransaction->no, ['/warehouse-transaction/view', 'id' => $cRitem->rusak_warehouse_transaction_id]) ?>
                                </div>
                            <?php } ?>
                        </td>
                        <td class="text-start">
                            <div>
                                Jenis
                                : <?= $cRitem->jenis_retur == CustomerReturItem::JENIS_RETUR_TUNAI ? 'Tunai' : "Ganti Barang" ?>
                            </div>
                            <?php if ($cRitem->jenis_retur == CustomerReturItem::JENIS_RETUR_BARANG) { ?>
                                <div>
                                    Product : <span
                                            class="fw-semibold"><?= $cRitem->gantiProduct->getFullname() ?></span>
                                </div>
                                <div>
                                    Qty Retur : <span class="fw-semibold"><?= $cRitem->ganti_qty ?></span>
                                </div>
                                <div class="fs-sm text-muted">
                                    Gudang : <?= $cRitem->gantiGudang->getFullname() ?> *
                                </div>
                                <div class="fs-sm text-muted mb-2">
                                    Batch : <?= $cRitem->gantiBatch->getFullname() ?> *
                                </div>
                                <?php if ($cRitem->gantiWarehouseTransaction) { ?>
                                    <div class="fs-sm text-muted">
                                        WH Trans. Ganti
                                        : <?= Html::a($cRitem->gantiWarehouseTransaction->no, ['/warehouse-transaction/view', 'id' => $cRitem->ganti_warehouse_transaction_id]) ?>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <div>
                                    Tunai : <?= Yii::$app->formatter->asCurrency($cRitem->ganti_tunai) ?>
                                </div>
                            <?php } ?>
                        </td>
                        <td class="text-end">
                            <?php if ($cRitem->jenis_retur == CustomerReturItem::JENIS_RETUR_BARANG) { ?>
                                <?= Yii::$app->formatter->asCurrency($cRitem->getProductAmount()) ?>

                            <?php } else { ?>
                                <?= Yii::$app->formatter->asCurrency($cRitem->getTunaiAmount()) ?>
                            <?php } ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                <tr>
                    <th colspan="3">SUB TOTAL</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->ganti_amount) ?></th>
                </tr>
                <tr>
                    <th colspan="3">TOTAL PAJAK DIMINTA
                        KEMBALI <?= $model->jenisPajak ? '(' . $model->tax_percent . ' %)' : '' ?></th>
                    <td class="text-end"><?= Yii::$app->formatter->asCurrency($model->tax_total) ?></td>
                </tr>
                <tr>
                    <th colspan="3">TOTAL</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->amount) ?></th>
                </tr>
                </tfoot>
            </table>
            <div class="fst-italic">
                Terbilang : <?= MoneyHelper::terbilang($model->amount) ?>
            </div>

            <div class="form-text">
                * Gudang & Batch tidak muncul di hasil cetak faktur
            </div>

        </div>
    </div>
</div>
