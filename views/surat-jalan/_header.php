<?php

use app\models\SuratJalan;

/* @var $model SuratJalan */

$is_izin_edar = false;
foreach($model->suratJalanProducts as $sjp){
    if($sjp->is_tampil_izin_edar) {
        $is_izin_edar = true;
        break;
    }
}
?>

<table style="width: 100%; margin-bottom: 8px; font-size: 12px;">
    <tr>
        <td width="47%" valign="top">
            <div style="font-weight:bold; margin-bottom: 0; font-size: 14px;">SURAT JALAN</div>
            <br />

            <?php if ($model->is_berpajak) { ?>
                <b>
                    <?= Yii::$app->params['company_name'] ?>
                </b>
                <br />
                <div>
                    <?= nl2br(Yii::$app->params['company_address']) ?>
                </div>

            <?php } ?>

        </td>
        <td align="right" valign="top">

            <table style="width: 100%; font-size: 12px;" align="left">
                <tr>
                    <td valign="top" width="90" align="left">No.</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= $model->no ?></td>
                </tr>
                <tr>
                    <td valign="top" width="100" align="left">Tanggal</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top"><?= Yii::$app->formatter->asDate($model->date) ?></td>
                </tr>
                <?php if ($model->fakturPenjualan) { ?>
                    <tr>
                        <td valign="top" align="left">Jatuh tempo</td>
                        <td valign="top" width="5">:</td>
                        <td valign="top"><?= Yii::$app->formatter->asDate($model->fakturPenjualan->due_date) ?></td>
                    </tr>
                    <tr>
                        <td valign="top" align="left">Sales</td>
                        <td valign="top" width="5">:</td>
                        <td valign="top"><?= $model->fakturPenjualan->sales ? $model->fakturPenjualan->sales->name : '-' ?></td>
                    </tr>
                <?php } ?>
                <tr>
                    <td valign="top" align="left">Pelanggan</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top">
                        <div><?= $model->contact->name ?></div>
                    </td>
                </tr>
                <tr>
                    <td valign="top" align="left">Alamat</td>
                    <td valign="top" width="5">:</td>
                    <td valign="top">
                        <?= $model->contact->address ?>
                        <?= $model->contact->city ?>
                    </td>
                </tr>
                <?php if ($model->is_berpajak) { ?>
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
