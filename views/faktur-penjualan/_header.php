<?php

use app\components\MoneyHelper;
use app\models\FakturPenjualan;

/* @var $model FakturPenjualan */
?>

<table style="width: 100%; margin-bottom: 8px; font-size: 12px;">
    <tr>
        <td width="47%" valign="top">
            <div style="font-weight:bold; margin-bottom: 0; font-size: 13px;">FAKTUR PENJUALAN</div>
            <br/>
            <?php if ($model->isBerpajak()) { ?>
                <div style="font-size: 11px;">
                    <div>
                        <?= Yii::$app->params['company_name'] ?>
                    </div>
                    <div>
                        <?= nl2br(Yii::$app->params['company_address']) ?>
                    </div>
                    <div style="padding-top: 10px;">
                        NPWP : <?= (Yii::$app->params['NPWP']) ?>
                    </div>
                </div>

            <?php } ?>
        </td>
        <td align="right" valign="top">
            <table style="width: 100%; font-size: 11px;" align="left">
                <tr>
                    <td valign="top" width="80" align="left">No. Faktur</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->no ?></td>
                </tr>
                <?php if($model->no_faktur_pajak){ ?>
                <tr>
                    <td valign="top" width="80" align="left">No. Faktur Pajak</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->no_faktur_pajak ?></td>
                </tr>
                <?php } ?>
                <tr>
                    <td valign="top" align="left">Tanggal</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= Yii::$app->formatter->asDate($model->date) ?></td>
                </tr>
                <tr>
                    <td valign="top" align="left">Jatuh tempo</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= Yii::$app->formatter->asDate($model->due_date) ?></td>
                </tr>
                <tr>
                    <td valign="top" align="left">Sales</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->sales ? $model->sales->name : '-' ?></td>
                </tr>
                <tr>
                    <td valign="top" align="left">Pelanggan</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top">
                        <div><?= $model->contact?->name ?></div>
                    </td>
                </tr>
                <tr>
                    <td valign="top" align="left">Alamat</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top">
                        <?= $model->contact?->address ?>
                        <?= $model->contact?->city ?>
                    </td>
                </tr>
                <?php if ($model->isBerpajak()) { ?>
                    <tr>
                        <td valign="top" align="left">Nama NPWP</td>
                        <td valign="top" width="5">:</td>
                        <td valign="top">
                            <?= $model->contact->npwp_nama ?>
                        </td>
                    </tr>
                    <tr>
                        <td valign="top" align="left">No. NPWP</td>
                        <td valign="top" width="5">:</td>
                        <td valign="top">
                            <?= $model->contact->npwp ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </td>
    </tr>
</table>