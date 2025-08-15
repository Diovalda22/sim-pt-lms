<?php

use app\components\MoneyHelper;
use app\models\PurchaseOrder;

/* @var $model PurchaseOrder */
?>

<table style="width: 100%; margin-bottom: 8px; font-size: 12px;">
    <tr>
        <td style="width: 50%" valign="top">
            <div style="font-weight:bold; font-size: 14px; margin-bottom: 0;">PURCHASE ORDER</div>
            <br />
            <div>
                <?= Yii::$app->params['company_name'] ?>
            </div>
            <div>
                <?= nl2br(Yii::$app->params['company_address']) ?>
            </div>

        </td>
        <td align="right" valign="top">

            <table style="width: 100%"  align="left">
                <tr>
                    <td valign="top">No. PO</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->no ?></td>
                </tr>
                <tr>
                    <td valign="top">Tanggal</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= Yii::$app->formatter->asDate($model->date) ?></td>
                </tr>
                <tr>
                    <td valign="top">Kepada</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->contact->name ?></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="table table-sm table-condensed table-bordered" style="font-size: 12px;">
    <thead>
    <tr class="active">
        <th width="50" align="center">No.</th>
        <th>Item</th>
        <th>Satuan</th>
        <th width="50" align="center">Qty</th>
        <th width="150" align="right">Harga Satuan</th>
        <th width="150" align="right">Discount</th>
        <th width="150" align="right">Total</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($model->purchaseOrderItems as $index => $purchaseOrderItem): ?>
        <tr>
            <td align="center"><?= $index + 1 ?></td>
            <td>
                <div>
                    <?= $purchaseOrderItem->product->name ?>
                </div>
                <?= $purchaseOrderItem->text ?>
            </td>
            <td align="right">
                <?= ($purchaseOrderItem->product ? $purchaseOrderItem->product->unit->name : '') ?>
            </td>
            <td align="center">
                <?= Yii::$app->formatter->asDecimal($purchaseOrderItem->qty) ?>
            </td>
            <td align="right">
                <?= Yii::$app->formatter->asCurrency($purchaseOrderItem->price) ?>
            </td>
            <td align="right">
                <?= Yii::$app->formatter->asDecimal($purchaseOrderItem->discount) ?> %
            </td>
            <td align="right">
                <?= Yii::$app->formatter->asCurrency($purchaseOrderItem->total) ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <th colspan="6" align="right">SUB TOTAL</th>
        <th align="right"><?= Yii::$app->formatter->asCurrency($model->total_sebelum_potongan); ?></th>
    </tr>
    <tr>
        <td colspan="6" align="right">POTONGAN (Rp)</td>
        <td align="right"><?= Yii::$app->formatter->asCurrency($model->potongan); ?></td>
    </tr>
    <tr>
        <td colspan="6" align="right">TOTAL SETELAH POTONGAN</td>
        <td align="right"><?= Yii::$app->formatter->asCurrency($model->total_sebelum_pajak); ?></td>
    </tr>
    <tr>
        <td colspan="6" align="right">TOTAL PAJAK (<?= $model->pajak_nilai ?> %)</td>
        <td align="right"><?= Yii::$app->formatter->asCurrency($model->pajak_total); ?></td>
    </tr>
    <tr class="bg-info text-white">
        <th colspan="6" align="right">TOTAL</th>
        <th align="right"><?= Yii::$app->formatter->asCurrency($model->total); ?></th>
    </tr>
    <tr>
        <td colspan="7" style="font-style: italic">Terbilang : <?= MoneyHelper::terbilang($model->total) ?> rupiah</td>
    </tr>
    </tbody>
</table>

<div style="font-size: 12px;">
    Remarks :<br />
    <div><?= !$model->note ? '-' : $model->note ?></div>
</div>
<br />
<br />

<table style="font-size: 12px; width: 100%; ">
    <tr>
        <td valign="top" align="center">

            Mengetahui
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            _____________________________<br />
            <?= Yii::$app->params['company_name'] ?>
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
            _____________________________<br/>
            <?= $model->contact->name ?>
        </td>
    </tr>
</table>
