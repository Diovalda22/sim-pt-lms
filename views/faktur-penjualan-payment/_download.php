<?php

use app\components\MoneyHelper;
use app\models\FakturPenjualanPayment;

/* @var $model FakturPenjualanPayment */
?>

<table style="width: 100%; margin-bottom: 8px; font-size: 12px;">
    <tr>
        <td style="width: 50%" valign="top">
            <div style="font-weight:bold; font-size: 14px; margin-bottom: 0;">KUITANSI PEMBAYARAN</div>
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
                    <td valign="top">No. Payment</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->no ?></td>
                </tr>
                <tr>
                    <td valign="top">No. Faktur</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->fakturPenjualan->no ?></td>
                </tr>
                <tr>
                    <td valign="top">Tanggal</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= Yii::$app->formatter->asDate($model->date) ?></td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<br/>
<div>
    <table style="width: 100%; font-size: 12px">
        <tr>
            <td style="width: 30%" valign="top">
                Telah diterima dari :
            </td>
            <td valign="top">
                <div><?= $model->contact->name ?></div>
                <?= $model->contact->address ?>
                <?= $model->contact->city ?>
            </td>
        </tr>
        <tr>
            <td style="width: 30%" valign="top">
                Sejumlah Uang :
            </td>
            <td valign="top">
                <?= Yii::$app->formatter->asCurrency($model->amount) ?>
            </td>
        </tr>
        <tr>
            <td style="width: 30%" valign="top">
                Terbilang :
            </td>
            <td valign="top">
                <?= ucwords(MoneyHelper::terbilang($model->amount)) ?> Rupiah
            </td>
        </tr>
        <tr>
            <td style="width: 30%" valign="top">
                Untuk Pembayaran :
            </td>
            <td valign="top">
                Faktur Penjualan dengan No.
                <?= $model->fakturPenjualan->no ?>
            </td>
        </tr>
        <tr>
            <td style="width: 30%" valign="top">
                Catatan :
            </td>
            <td valign="top">
                <div><?= !$model->note ? '-' : $model->note ?></div>
            </td>
        </tr>
    </table>
    <br/>
</div>
<br/>
<br/>

<div style="font-size: 12px">

    Mengetahui
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    _____________________________<br/>
    <?= Yii::$app->params['company_name'] ?>
</div>
