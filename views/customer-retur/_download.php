<?php

use app\components\MoneyHelper;
use app\models\CustomerRetur;
use app\models\CustomerReturItem;
use app\models\FakturPenjualan;
use yii\helpers\Html;

/* @var $model CustomerRetur */
?>

<table style="width: 100%; margin-bottom: 8px; font-size: 12px;">
    <tr>
        <td style="width: 50%" valign="top">
            <div style="font-weight:bold; font-size: 14px; margin-bottom: 0;">RETUR</div>
            <div>
                <?= Yii::$app->params['company_name'] ?>
            </div>
            <div>
                <?= nl2br(Yii::$app->params['company_address']) ?>
            </div>

        </td>
        <td align="right" valign="top">
            <table style="width: 100%" align="left">
                <tr>
                    <td valign="top">No. Retur</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->no ?></td>
                </tr>
                <tr>
                    <td valign="top">Tanggal</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= Yii::$app->formatter->asDate($model->date) ?></td>
                </tr>
                <tr>
                    <td valign="top">Oleh</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top">
                        <div><?= $model->contact->name ?></div>
                        <?= $model->contact->address ?>
                        <?= $model->contact->city ?>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="table table-sm table-bordered table-condensed" style="font-size: 12px;">
    <thead>
    <tr class="active">
        <th rowspan="2" width="50" align="center">No.</th>
        <th rowspan="2">Product</th>
        <th rowspan="2" width="150" align="right">Harga</th>
        <th align="center" colspan="3">Qty</th>
        <th rowspan="2" width="150" align="right">Total</th>
    </tr>
    <tr class="active">
        <th width="50" align="center">Bagus</th>
        <th width="50" align="center">Rusak</th>
        <th width="50" align="center">Jml</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($model->customerReturItems as $index => $crItem): ?>
        <tr>
            <td align="center"><?= $index + 1 ?></td>
            <td>
                <div>
                    <?= Html::a($crItem->product->getFullname(), ['/product/view', 'id'=>$crItem->product->id]) ?>
                </div>
            </td>
            <td align="right">
                <?= Yii::$app->formatter->asCurrency($crItem->fakturPenjualanItem->price) ?>
            </td>
            <td align="center">
                <?= Yii::$app->formatter->asDecimal($crItem->qty_bagus) ?>
            </td>
            <td align="center">
                <?= Yii::$app->formatter->asDecimal($crItem->qty_rusak) ?>
            </td>
            <td align="center">
                <?= Yii::$app->formatter->asDecimal($crItem->qty_bagus + $crItem->qty_rusak) ?>
            </td>
            <td align="right">
                <?= Yii::$app->formatter->asCurrency($crItem->getReturAmount()) ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <th colspan="6" align="right">SUB TOTAL</th>
        <th align="right"><?= Yii::$app->formatter->asCurrency($model->retur_amount); ?></th>
    </tr>
    <tr>
        <td colspan="6" align="right">TOTAL PAJAK DIMINTA
            KEMBALI (<?= $model->tax_percent ?> %)
        </td>
        <td align="right"><?= Yii::$app->formatter->asCurrency($model->tax_total); ?></td>
    </tr>
    <tr class="bg-info text-white">
        <th colspan="6" align="right">TOTAL</th>
        <th align="right"><?= Yii::$app->formatter->asCurrency($model->amount); ?></th>
    </tr>
    <tr>
        <td colspan="7" style="font-style: italic">Terbilang : <?= MoneyHelper::terbilang($model->amount) ?> rupiah</td>
    </tr>
    </tbody>
</table>

<div style="margin-bottom: 4px;">
<b>Detail Pengembalian</b>
</div>
<table class="table table-sm table-bordered table-condensed" style="font-size: 12px;">
    <thead>
    <tr class="active">
        <th rowspan="2" width="50" align="center">#</th>
        <th rowspan="2">Item Retur</th>
        <th colspan="2" width="150" align="center">Ganti Produk</th>
        <th rowspan="2" width="150" align="right">Ganti Tunai</th>
    </tr>
    <tr class="active">
        <th>Product</th>
        <th align="center">Qty</th>
    </tr>
    </thead>
    <tbody>

    <?php foreach ($model->customerReturItems as $index => $crItem): ?>
        <tr>
            <td align="center"><?= $index + 1 ?></td>
            <td>
                <?= Html::a($crItem->product->getFullname(), ['/product/view', 'id'=>$crItem->product->id]) ?>
            </td>
            <td>
                <?php
                if($crItem->gantiProduct){
                    echo Html::a($crItem->gantiProduct->getFullname(), ['/product/view', 'id'=>$crItem->gantiProduct->id]);
                }
                ?>
            </td>
            <td align="center">
                <?= Yii::$app->formatter->asDecimal($crItem->ganti_qty) ?>
            </td>
            <td align="right">
                <?php if ($crItem->jenis_retur == CustomerReturItem::JENIS_RETUR_TUNAI) { ?>
                    <?= Yii::$app->formatter->asCurrency($crItem->getReturAmount()) ?>
                <?php } ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
    <tr>
        <th colspan="4" align="right">TOTAL TUNAI</th>
        <th align="right"><?= Yii::$app->formatter->asCurrency($model->ganti_amount_cash) ?></th>
    </tr>
    </tfoot>
</table>
<br/>
<br/>

<table style="width: 100%; font-size: 12px;">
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
            _____________________________<br/>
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
