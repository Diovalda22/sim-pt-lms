<?php

use app\models\StockOpname;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\YiiAsset;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\StockOpname $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Stock Opname', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
YiiAsset::register($this);
?>

<style>
    /* disable smooth scroll*/
    :root, html, body {
        scroll-behavior: auto !important;
    }
</style>
<div class="stock-opname-view">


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
                <?= $model->status == StockOpname::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-check"></i> Pilih Product', ['pilih-product', 'id' => $model->id], ['class' => 'btn btn-sm btn-success']) ?>
                <?= Html::a('<i class="fa fa-print"></i> Cetak Stock Opname', ['download', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) ?>
                <?= $model->status == StockOpname::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-list-check"></i> Input Stock', ['input-stock', 'id' => $model->id], ['class' => 'btn btn-sm btn-success']) ?>
                <?= $model->status == StockOpname::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= $model->status == StockOpname::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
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
                        'attribute' => 'gudang_id',
                        'format' => 'raw',
                        'value' => Html::a($model->gudang->fullname, ['/gudang/view', 'id' => $model->gudang_id])
                    ],
                    'date:date',
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => $model->getStatusHtml()
                    ],
                    'penanggung_jawab_nama',
                    'penanggung_jawab_no_hp',
                    'note:ntext',
                ],
            ]) ?>

        </div>
    </div>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Hasil Stock Opname
            </h3>
            <div class="block-options">

            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Batch</th>
                    <th class="text-center">Stock System (A)</th>
                    <th class="text-center">Stock Actual (B)</th>
                    <th class="text-center">Diff (B-A)</th>
                    <th class="text-center">Adjustment</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $tidak_seimbang = false;
                foreach ($model->stockOpnameProducts as $index => $sop):
                    $seimbang = $sop->isBalance();

                    if (!$seimbang) {
                        $tidak_seimbang = true;
                    }
                    ?>
                    <tr id="stock-opname-<?= $sop->id ?>">
                        <td><?= $index + 1 ?></td>
                        <td class="fs-sm">
                            <a href="<?= Url::to(['/product/view', 'id' => $sop->product_id]) ?>">
                                <div class="fw-semibold"><?= $sop->product->sku ?></div>
                                <div class="fw-semibold"><?= $sop->product->name ?></div>
                            </a>
                            <a href="<?= Url::to(['/batch/view', 'id'=>$sop->batch_id]) ?>">
                                <div><?= $sop->batch->no ?></div>
                                <div><?= $sop->batch->date ?></div>
                                <div><?= $sop->batch->qty ?> <?= $sop->batch->product->unit->name ?></div>
                            </a>

                            <?php if ($sop->is_batch_archived) {
                                echo '<span class="badge bg-warning">Batch akan di arsipkan</span>';
                            } ?>
                        </td>
                        <td class="text-center">
                            <?= $sop->system_stock ?>
                        </td>
                        <td class="text-center">
                            <?= $sop->actual_stock ?>
                        </td>
                        <td class="text-center">
                            <?= $sop->diff ?>
                        </td>
                        <td class="text-center">
                            <?= $sop->adjust_stock ?>
                        </td>
                        <td class="text-center">
                            <?php
                            if ($seimbang) {
                                echo '<span class="badge bg-success">Seimbang</span>';
                            } else {
                                echo '<span class="badge bg-danger">Belum Seimbang</span>';
                            }
                            ?>
                        </td>
                        <td style="width: 150px !important;">
                            <?php
                            if ($model->status == StockOpname::STATUS_DRAFT) {
                                if (!$seimbang) {
                                    echo Html::a("<i class='fa fa-plus'></i> Penyesuaian", ['form-adjustment', 'id' => $sop->id], [
                                        'class' => 'btn btn-sm btn-primary'
                                    ]);
                                }
                                if (!$sop->system_stock == 0 && $sop->actual_stock == 0) {
                                    if ($sop->is_batch_archived == 0) {
                                        echo Html::a("<i class='fa fa-box-archive'></i> Arsip Batch", ['archive-batch', 'id' => $sop->id], [
                                            'class' => 'btn btn-sm btn-secondary',
                                            'data' => [
                                                'method' => 'post',
                                            ],
                                        ]);
                                    } else {
                                        echo Html::a("<i class='fa fa-times'></i> Batal Arsip", ['unarchive-batch', 'id' => $sop->id], [
                                            'class' => 'btn btn-sm btn-light',
                                            'data' => [
                                                'method' => 'post',
                                            ],
                                        ]);
                                    }
                                }
                            }
                            ?>
                        </td>
                    </tr>
                    <?php

                    if (count($sop->stockOpnameWhTransactions) > 0) {
                        ?>
                        <tr>
                            <td></td>
                            <td colspan="6">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Warehouse Transation Adjustment</th>
                                        <th>Type</th>
                                        <th>Qty</th>
                                        <th>Note</th>
                                        <th>Act</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($sop->stockOpnameWhTransactions as $idx => $sowh) {
                                        ?>
                                        <tr>
                                            <td><?= $idx + 1 ?></td>
                                            <td><?= Html::a($sowh->warehouseTransaction->no, ['/warehouse-transaction/view', 'id' => $sowh->warehouse_transaction_id]); ?></td>
                                            <td><?= $sowh->warehouseTransaction->getTypeHtml() ?></td>
                                            <td><?= $sowh->warehouseTransaction->qty ?></td>
                                            <td><?= $sowh->warehouseTransaction->note ?></td>
                                            <td>
                                                <?php if ($model->status == StockOpname::STATUS_DRAFT) { ?>
                                                    <?= Html::a("<i class='fa fa-edit'></i>", ['/warehouse-transaction/update', 'id' => $sowh->warehouse_transaction_id, 'stock_opname_id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                                                    <?= Html::a("<i class='fa fa-trash'></i>", ['/warehouse-transaction/delete', 'id' => $sowh->warehouse_transaction_id, 'stock_opname_id' => $model->id], [
                                                        'class' => 'btn btn-sm btn-danger',
                                                        'data' => [
                                                            'confirm' => 'Are you sure you want to delete this item?',
                                                            'method' => 'post',
                                                        ],
                                                    ]) ?>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </td>
                            <td></td>
                        </tr>
                        <?php
                    }
                    ?>
                <?php endforeach; ?>
                </tbody>
            </table>

            <?php
            if ($model->status == StockOpname::STATUS_DRAFT) {
                if ($tidak_seimbang) {
                    ?>
                    <div class="alert alert-danger">
                        Stock opname masih memiliki stock yang tidak seimbang. Buat transaksi penyeimbang untuk
                        menyeimbangkan stock.
                    </div>
                    <?php
                } else {
                    ?>
                    <div class="alert alert-success">
                        Stock opname sudah seimbang. Klik publish untuk menyimpan stock opname.
                    </div>
                    <?= Html::a('<i class="fa fa-check"></i> Publish Stock Opname', ['publish', 'id' => $model->id], [
                        'class' => 'btn btn-success',
                        'data' => [
                            'confirm' => 'Apakah anda yakin ingin mempublish stock opname ini?',
                            'method' => 'post',
                        ],
                    ]) ?>
                    <?= Html::a('<i class="fa fa-archive"></i> Arsipkan Semua Batch yang 0', ['archive-all-batch', 'id' => $model->id], [
                        'class' => 'btn btn-secondary',
                        'data' => [
                            'confirm' => 'Apakah anda yakin ingin arsipkan batch yang qty = 0 di stock opname ini?',
                            'method' => 'post',
                        ],
                    ]) ?>
                    <?php
                }
            } ?>
        </div>
    </div>

</div>
