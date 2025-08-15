<?php

use app\components\MoneyHelper;
use app\models\StockOpname;

/* @var $model StockOpname */
?>

<table style="width: 100%; margin-bottom: 8px;">
    <tr>
        <td style="width: 70%" valign="top">
            <b>
                <?= Yii::$app->params['company_name'] ?>
            </b>
            <br/>
            <div>
                <?= nl2br(Yii::$app->params['company_address']) ?>
            </div>

        </td>
        <td align="right" valign="top">

            <div style="font-weight:bold; margin-bottom: 0;">STOCK OPNAME</div>
            No. <?= $model->no ?><br/>
            <br/>
            <table style="width: 100%" align="left">
                <tr>
                    <td valign="top">Tanggal</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= Yii::$app->formatter->asDate($model->date) ?></td>
                </tr>
                <tr>
                    <td valign="top">Status</td>
                    <td valign="top" width="5">:</td>
                    <th valign="top" align="right"><?= $model->getStatusString() ?></th>
                </tr>
                <tr>
                    <td valign="top">Oleh</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top">
                        <div>
                            <?= $model->penanggung_jawab_nama ?>
                        </div>
                        <div>
                            <?= $model->penanggung_jawab_no_hp ?>
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<h4>Daftar Produk :</h4>
<table class="table table-sm table-bordered">
    <thead>
    <tr>
        <th rowspan="2" width="50" align="center">No.</th>
        <th rowspan="2">Produk</th>
        <th colspan="4" align="center">Stock</th>
        <th rowspan="2" width="150" align="center">Status</th>
    </tr>
    <tr>
        <th align="center">System</th>
        <th align="center">Actual</th>
        <th align="center">Diff</th>
        <th align="center">Adjustment</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($model->stockOpnameProducts as $n => $sop) :
        $seimbang = $sop->isBalance();
        ?>
        <tr>
            <td><?= $n + 1 ?></td>
            <td>
                <div class="fw-semibold"><?= $sop->product->sku ?></div>
                <div class="fw-semibold"><?= $sop->product->name ?></div>
                <div><?= $sop->batch->no ?></div>
                <div><?= $sop->batch->date ?></div>
                <div><?= $sop->batch->qty ?> <?= $sop->batch->product->unit->name ?></div>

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
                    echo '<span class="">Seimbang</span>';
                } else {
                    echo '<span class="">Belum Seimbang</span>';
                }
                ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>

</table>

<h4>Daftar Penyesuaian :</h4>

<table class="table table-sm table-bordered">
    <thead>
    <tr>
        <th align="center">#</th>
        <th>No. Warehouse Trans.</th>
        <th>Product</th>
        <th align="center">Date</th>
        <th align="center">Type</th>
        <th align="center">Qty</th>
        <th>Note</th>
    </tr>
    </thead>
    <tbody>
    <?php
    if (count($model->stockOpnameWhTransactions) === 0) {
        echo '<tr><td colspan="6">Tidak ada data.</td></tr>';
    }

    foreach ($model->stockOpnameWhTransactions as $idx => $sowh) {
        ?>
        <tr>
            <td align="center"><?= $idx + 1 ?></td>
            <td><?= $sowh->warehouseTransaction->no ?></td>
            <td><?= $sowh->warehouseTransaction->product->getFullname() ?></td>
            <td align="center"><?= Yii::$app->formatter->asDate($sowh->warehouseTransaction->date) ?></td>
            <td align="center"><?= $sowh->warehouseTransaction->getTypeString() ?></td>
            <td align="center"><?= $sowh->warehouseTransaction->qty ?></td>
            <td><?= $sowh->warehouseTransaction->note ?></td>

        </tr>
        <?php
    }
    ?>
    </tbody>
</table>


<div>
    <h5>
        Catatan :
    </h5>
    <div><?= !$model->note ? '-' : $model->note ?></div>
</div>
<br/>
<br/>

<table style="width: 100%;">
    <tr>
        <td valign="top" align="center">

            Dibuat Oleh
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            _______________________<br/>
            <div>
                <?= $model->penanggung_jawab_nama ?>
            </div>
            <div>
                <?= $model->penanggung_jawab_no_hp ?>
            </div>
        </td>
        <td valign="top" align="center">

            Mengetahui
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            _______________________<br/>
        </td>
        <td valign="top" align="center">
            Disetujui
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            _______________________<br/>
        </td>
    </tr>
</table>
