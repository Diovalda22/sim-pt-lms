<?php

use app\components\MoneyHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\FakturPenjualan $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Faktur Penjualan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="faktur-penjualan-view">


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
                <?= Html::a('<i class="fa fa-file-excel"></i> Download Excel', ['download-excel', 'id' => $model->id], ['class' => 'btn btn-sm btn-success']) ?>
                <?= Html::a('<i class="fa fa-download"></i> Download PDF', ['download', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) ?>
                <?= Html::a('<i class="fa fa-truck"></i> Generate Surat Jalan', ['generate-surat-jalan', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-success',
                    'data' => [
                        'confirm' => 'Apakah anda yakin ingin menggenerate surat jalan dari faktur ini?',
                        'method' => 'post',
                    ],
                ]) ?>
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
                    'id',
                    [
                        'attribute' => 'contact_id',
                        'format' => 'raw',
                        'value' => $model->contact  ? Html::a($model->contact->name, ['/contact/view', 'id' => $model->contact_id])  : ''
                    ],
                    'no',
                    'no_faktur_pajak',
                    'date:date',
                    'due_date:date',
                    [
                        'attribute' => 'sales_id',
                        'format' => 'raw',
                        'value' => $model->sales  ? Html::a($model->sales->name, ['/contact/view', 'id' => $model->sales_id])  : ''
                    ],
                    'note:ntext',
                    [
                        'attribute' => 'status_payment',
                        'format' => 'raw',
                        'value' => $model->getStatusPaymentHtml()
                    ],
                    'ref:ntext',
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
                        <th class="text-center">Discount</th>
                        <th class="text-end" width="200">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($model->fakturPenjualanItems as $n => $item) :
                        $total += $item->amount;
                    ?>
                        <tr>
                            <td class="text-center"><?= $n + 1 ?></td>
                            <td>
                                <?php if ($item->product) { ?>
                                    <a href="<?= Url::to(['/product/view', 'id' => $item->product->id]) ?>">
                                        <b>
                                            <?= $item->product->sku ?>
                                            <?= $item->product->name ?>
                                            <?= $item->product->unit ? $item->product->unit->name : '' ?>
                                        </b>
                                    </a>
                                <?php } ?>
                            </td>
                            <td class="text-center"><?= Yii::$app->formatter->asDecimal($item->qty) ?></td>
                            <td class="text-end">
                                <?= Yii::$app->formatter->asCurrency($item->price) ?>
                            </td>
                            <td class="text-center">
                                <?= Yii::$app->formatter->asDecimal($item->discount_percent) ?>%
                                <div>(<?= Yii::$app->formatter->asCurrency($item->discount_total) ?>)</div>
                            </td>
                            <td class="text-end"><?= Yii::$app->formatter->asCurrency($item->amount) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <?= Html::beginForm() ?>

                <tfoot>
                    <tr class="table-light">
                        <td colspan="5" class="text-end">TOTAL ITEM</td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($model->total_item); ?></td>
                    </tr>
                    <tr class="table-light">
                        <td colspan="5" class="text-end">DISCOUNT (Rp)</td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($model->discount); ?></td>
                    </tr>
                    <tr class="table-light">
                        <th colspan="5" class="text-end">SUB TOTAL</th>
                        <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->sub_amount); ?></th>
                    </tr>
                    <tr class="table-light">
                        <td colspan="5" class="text-end">TOTAL PAJAK (<?= $model->tax_percent ?> %)</td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($model->tax_total); ?></td>
                    </tr>
                    <tr class="table-primary">
                        <th colspan="5" class="text-end">TOTAL</th>
                        <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->amount); ?></th>
                    </tr>
                    <tr class="table-light">
                        <td colspan="5" class="text-end">ONGKIR</td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($model->biaya_lainnya); ?></td>
                    </tr>
                    <tr class="table-info">
                        <th colspan="5" class="text-end" style="font-size: 18px">
                            GRAND TOTAL
                        </th>
                        <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->amount + $model->biaya_lainnya); ?></th>
                    </tr>
                    <tr class="table-success">
                        <th colspan="5" class="text-end">TOTAL PAID</th>
                        <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->amount_paid); ?></th>
                    </tr>
                    <tr class="table-danger">
                        <th colspan="5" class="text-end">KEKURANGAN</th>
                        <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->amount + $model->biaya_lainnya - $model->amount_paid); ?></th>
                    </tr>
                </tfoot>
                <?= Html::endForm(); ?>
            </table>

            <div class="fst-italic">
                Terbilang : <?= MoneyHelper::terbilang($model->amount) ?>
            </div>
        </div>
    </div>


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Riwayat Pembayaran
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['/faktur-penjualan-payment/create', 'faktur_penjualan_id' => $model->id]) ?>" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i>
                    Tambah Payment
                </a>
            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-stripedt table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Method</th>
                        <th>Amoumt</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($model->fakturPenjualanPayments) == 0) : ?>
                        <tr>
                            <td colspan="6">Belum ada pembayaran</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($model->fakturPenjualanPayments as $index => $fakturPenjualanPayment) : ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= Html::a($fakturPenjualanPayment->no, ['/faktur-penjualan-payment/view', 'id' => $fakturPenjualanPayment->id]) ?></td>
                            <td><?= Yii::$app->formatter->asDate($fakturPenjualanPayment->date) ?></td>
                            <td><?= $fakturPenjualanPayment->getMethodString() ?></td>
                            <td><?= Yii::$app->formatter->asCurrency($fakturPenjualanPayment->amount) ?></td>
                            <td><?= $fakturPenjualanPayment->note ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Surat Jalan
            </h3>
        </div>
        <div class="block-content pb-4">
            <table class="table table-stripedt table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Nama Pengirim</th>
                        <th>Nama Penerima</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($model->suratJalans) == 0) : ?>
                        <tr>
                            <td colspan="6">Belum ada pembayaran</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($model->suratJalans as $index => $suratJalan) : ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= Html::a($suratJalan->no, ['/surat-jalan/view', 'id' => $suratJalan->id]) ?></td>
                            <td><?= Yii::$app->formatter->asDate($suratJalan->date) ?></td>
                            <td><?= $suratJalan->getStatusHtml() ?></td>
                            <td><?= $suratJalan->nama_pengirim ?></td>
                            <td><?= $suratJalan->nama_penerima ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>