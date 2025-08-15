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

<table class="table table-sm table-bordered table-condensed" style="font-size: 12px">
    <thead class="thead-dark">
        <tr class="active">
            <th width="40" align="center">No.</th>
            <th>KODE</th>
            <th align="center">JML</th>
            <th align="center">SATUAN</th>
            <th>NAMA BARANG</th>
            <?php if ($is_izin_edar) { ?>
                <th align="center">Izin Edar</th>
            <?php } ?>
            <?php if ($model->is_tampil_sn) { ?>
                <th align="center">SN/LOT</th>
            <?php } ?>
            <th align="center">PROD DATE</th>
            <th align="center">EXP DATE</th>

            <?php if (!$non_harga) { ?>
                <th width="150" align="center">HARGA</th>
                <th width="80" align="center">DISC</th>
                <th width="150" align="center">TOTAL</th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($model->suratJalanProducts as $index => $sjProduct) : ?>
            <tr>
                <td align="center"><?= $index + 1 ?></td>
                <td>
                    <?= $sjProduct->product->sku ?>
                </td>
                <td align="center">
                    <?= $sjProduct->qty_dikirim ?>
                </td>
                <td align="center">
                    <?= $sjProduct->product->unit?->name ?>
                </td>
                <td>
                    <?= $sjProduct->product->name ?>
                </td>

                <?php if ($is_izin_edar) { ?>
                    <td align="center">
                        <?= $sjProduct->is_tampil_izin_edar ? $sjProduct->product->izin_edar : '' ?>
                    </td>
                <?php } ?>
                <?php if ($model->is_tampil_sn) { ?>
                    <td align="center">
                        <?= $sjProduct->batch ? $sjProduct->batch->serial_number : '' ?>
                    </td>
                <?php } ?>
                <td align="center">
                    <?= $sjProduct->batch ? Yii::$app->formatter->asDate($sjProduct->batch->tanggal_produksi) : '' ?>
                </td>
                <td align="center">
                    <?= $sjProduct->batch ? Yii::$app->formatter->asDate($sjProduct->batch->expired_date) : '' ?>
                </td>
                <?php if (!$non_harga) { ?>
                    <td align="center">
                        <?= Yii::$app->formatter->asCurrency($sjProduct->getProductPrice()) ?>
                    </td>
                    <td align="center">
                        <?= Yii::$app->formatter->asDecimal($sjProduct->getProductDiscount()) . '%' ?>
                    </td>
                    <td align="center">
                        <?= Yii::$app->formatter->asCurrency($sjProduct->getProductAmount()) ?>
                    </td>
                <?php } ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<table style="font-size: 12px;">
    <tr>
        <td width="60%" valign="top">
            <b>Keterangan</b><br />

            <div>
                Syarat Pembayaran :
            </div>
            <ol>
                <li>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</li>
                <li>Barang & Exp Date sudah di cek bersama-sama</li>
                <li>Harga tersebut diatas belum termasuk PPN</li>
            </ol>
        </td>
        <td width="8%"></td>
        <td valign="top">
            <div>
                <b>Remarks</b><br />
                <div><?= !$model->note ? '-' : $model->note ?></div>
            </div>
        </td>
    </tr>
</table>