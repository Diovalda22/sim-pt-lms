<?php

use app\components\MoneyHelper;
use app\models\TransaksiKas;

/* @var $model TransaksiKas */
?>

<div style=" font-size: 20px; font-weight:bold; margin-bottom: 0;">Transaksi Kas</div>
<table style="width: 100%; margin-bottom: 8px;">
    <tr>
        <td>

               No. <?= $model->no ?><br/>
               Buku Kas : <?= $model->kas->name ?>
        </td>
        <td align="right">
            Tanggal :
            <?= Yii::$app->formatter->asDate($model->date) ?>
        </td>
    </tr>
</table>

<table class="table table-sm table-bordered">
    <thead>
    <tr>
        <th align="center">No.</th>
        <th>Transaksi</th>
        <th>Type</th>
        <th>Kategori</th>
        <th align="right">Total</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td align="center"><?= 1 ?></td>
        <td><?= $model->note ?></td>
        <td><?= $model->type == TransaksiKas::TYPE_CREDIT ? "Credit" : "Debit" ?></td>
        <td><?= $model->kategoriTransaksi ? $model->kategoriTransaksi->name : '-' ?></td>
        <td align="right"><?= Yii::$app->formatter->asCurrency($model->total) ?></td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
        <td colspan="5" style="font-style: italic">Terbilang : <?= MoneyHelper::terbilang($model->total) ?> rupiah</td>
    </tr>
    </tfoot>
</table>

<br />
Mengetahui
<br />
<br />
<br />
<br />
<br />
______________________
