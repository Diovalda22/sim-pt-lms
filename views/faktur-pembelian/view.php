<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\FakturPembelian $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Faktur Pembelian', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="faktur-pembelian-view">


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
                        'value' => $model->contact ? Html::a($model->contact->name, ['/contact/view', 'id' => $model->contact_id]) : ''
                    ],
                    [
                        'attribute' => 'purchase_order_id',
                        'format' => 'raw',
                        'value' => $model->purchaseOrder ? Html::a($model->purchaseOrder->fullname, ['/purchase-order/view', 'id' => $model->purchase_order_id]) : '-'
                    ],
                    'no',
                    'no_faktur_pajak',
                    'date:date',
                    'due_date:date',
                    'note:ntext',
                    'sub_amount:currency',
                    [
                        'attribute' => 'tax_percent',
                        'format' => 'raw',
                        'value' => Yii::$app->formatter->asDecimal($model->tax_percent) . '%'
                    ],
                    'tax_total:currency',
                    'discount:currency',
                    'ongkir:currency',
                    'amount:currency',
                    'amount_paid:currency',
                    [
                        'label' => 'Unpaid',
                        'format' => 'raw',
                        'value' => '<b>' . Yii::$app->formatter->asCurrency($model->amount - $model->amount_paid) . '</b>'
                    ],
                    [
                        'attribute' => 'status_payment',
                        'format' => 'raw',
                        'value' => $model->getStatusPaymentHtml(),
                    ],
                    'ref:ntext',
                    [
                        'attribute' => 'file',
                        'format' => 'raw',
                        'value' => $model->file ? Html::a("<i class='fa fa-download'></i> Download File", ['/faktur-pembelian/download', 'id' => $model->id], ['target' => '_blank', 'class' => 'btn btn-sm btn-primary']) : '-'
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
                Daftar Pembelian
            </h3>
            <div class="block-options">
            </div>
        </div>
        <div class="block-content pb-4">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-start">Product</th>
                        <th class="text-start">Note</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-center">Discount</th>
                        <th class="text-end">Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (count($model->fakturPembelianItems) == 0) : ?>
                        <tr>
                            <td class="text-center " colspan="6">Belum ada daftar barang</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($model->fakturPembelianItems as $index => $item): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td class="text-start">
                                <?= $item->product ? Html::a($item->product->getFullname(), ['/product/view', 'id'=>$item->product->id]) : '-' ?>
                            </td>
                            <td class="text-start"><?= $item->text ?></td>
                            <td class="text-center"><?= $item->qty ?></td>
                            <td class="text-end"><?= Yii::$app->formatter->asDecimal($item->price) ?></td>
                            <td class="text-center"><?= Yii::$app->formatter->asDecimal($item->discount) ?></td>
                            <td class="text-end"><?= Yii::$app->formatter->asDecimal($item->total) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                    <Tr>
                        <th colspan="6" >SUB TOTAL</th>
                        <th class="text-end"><?= Yii::$app->formatter->asDecimal($model->sub_amount) ?></th>
                    </Tr>
                    <Tr>
                        <th colspan="6" >POTONGAN / DISCOUNT</th>
                        <th class="text-end"><?= Yii::$app->formatter->asDecimal($model->discount) ?></th>
                    </Tr>
                    <Tr>
                        <th colspan="6" >PAJAK (<?= $model->tax_percent ?> %)</th>
                        <th class="text-end"><?= Yii::$app->formatter->asDecimal($model->tax_total) ?></th>
                    </Tr>
                    <Tr>
                        <th colspan="6" >ONGKIR</th>
                        <th class="text-end"><?= Yii::$app->formatter->asDecimal($model->ongkir) ?></th>
                    </Tr>
                    <Tr>
                        <th colspan="6" >TOTAL</th>
                        <th class="text-end"><?= Yii::$app->formatter->asDecimal($model->amount) ?></th>
                    </Tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Riwayat Pembayaran
            </h3>
            <div class="block-options">
                <?= Html::a('<i class="fa fa-plus"></i> Tambah Payment', ['/faktur-pembelian-payment/create', 'faktur_pembelian_id' => $model->id], ['class' => 'btn btn-sm btn-success']) ?>

            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-hover table-striped">
                <thead class="table-light">
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">No.</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Method</th>
                    <th>Keterangan</th>
                    <th class="text-end">Total</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($model->fakturPembelianPayments) == 0) : ?>
                    <tr>
                        <td class="text-center " colspan="6">Belum ada pembayaran</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($model->fakturPembelianPayments as $index => $payment): ?>
                    <tr>
                        <td class="text-center"><?= $index + 1 ?></td>
                        <td class="text-center"><?= Html::a($payment->no, ['/faktur-pembelian-payment/view', 'id' => $payment->id]) ?></td>
                        <td class="text-center"><?= Yii::$app->formatter->asDate($payment->date) ?></td>
                        <td class="text-center"><?= $payment->getMethodString() ?></td>
                        <td><?= $payment->note ?></td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($payment->amount) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-info">
                <tr>
                    <th class="text-end" colspan="5">TOTAL</th>
                    <th class="text-end">
                        <?= Yii::$app->formatter->asCurrency($model->amount_paid) ?>
                    </th>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
