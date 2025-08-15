<?php

use app\components\MoneyHelper;
use app\models\FakturPenjualan;

/* @var $model FakturPenjualan */
$break = 15;
?>


<table class="table table-sm table-condensed table-bordered" style="font-size: 11px;">
    <thead class="thead-dark active">
    <tr class="active">
        <th width="30" align="center">NO</th>
        <th width="50" align="center">JML</th>
        <th width="50" align="center">SATUAN</th>
        <th>NAMA BARANG</th>
        <th width="90" align="right">HARGA SATUAN (RP)</th>
        <th width="50" align="center">DISC</th>
        <th width="90" align="right">JUMLAH (RP)</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $next_page = false;
    $line = 0;
    $max_char_length_1_line = 45;
    $last_index = 0;
    foreach ($model->fakturPenjualanItems as  $index => $fakturPenjualanItem) :
        if ($line > $break) {
            $next_page = true;
            break;// skip
        }
        $last_index = $index;

        $product_title = $fakturPenjualanItem->product ? $fakturPenjualanItem->product->sku.' - '. $fakturPenjualanItem->product->name : '';
        ?>
        <tr>
            <td align="center"><?= $index + 1 ?></td>
            <td align="center">
                <?= Yii::$app->formatter->asDecimal($fakturPenjualanItem->qty) ?>
            </td>
            <td align="center">
                <?= $fakturPenjualanItem->product ? $fakturPenjualanItem->product->unit->name : '' ?>
            </td>
            <td>
                <?php if ($fakturPenjualanItem->product) { ?>
                    <?= $fakturPenjualanItem->product->sku ?> -
                    <?= $fakturPenjualanItem->product->name ?>
                <?php } ?>
            </td>
            <td align="right">
                <?= Yii::$app->formatter->asDecimal($fakturPenjualanItem->price) ?>
            </td>
            <td align="center">
                <?= Yii::$app->formatter->asDecimal($fakturPenjualanItem->discount_percent) ?> %
            </td>
            <td align="right">
                <?= Yii::$app->formatter->asDecimal($fakturPenjualanItem->amount) ?>
            </td>
        </tr>
    <?php
        $add = ceil(strlen($product_title) / $max_char_length_1_line);
        $line += $add;


        if ($line > $break) {
            $next_page = true;
        }
    endforeach; ?>
    <?php
    if ($next_page) {
    ?>
    </tbody>
</table>

<pagebreak/>
<div style="font-size: 11px;">
    Lanjutan Faktur Penjualan : <?php echo $model->no; ?>
</div>
<table class="table table-sm table-condensed table-bordered" style="font-size: 11px;">
    <thead class="thead-dark active">
    <tr class="active">
        <th width="30" align="center">NO</th>
        <th width="50" align="center">JML</th>
        <th width="50" align="center">SATUAN</th>
        <th>NAMA BARANG</th>
        <th width="90" align="right">HARGA SATUAN (RP)</th>
        <th width="50" align="center">DISC</th>
        <th width="90" align="right">JUMLAH (RP)</th>
    </tr>
    </thead>
    <tbody>
    <?php

    $line = 0;
        foreach ($model->fakturPenjualanItems as $index => $fakturPenjualanItem) :
            if ($index <= $last_index) continue; // skip 10 item
            ?>
            <tr>
                <td align="center"><?= $index + 1 ?></td>
                <td align="center">
                    <?= Yii::$app->formatter->asDecimal($fakturPenjualanItem->qty) ?>
                </td>
                <td align="center">
                    <?= $fakturPenjualanItem->product ? $fakturPenjualanItem->product->unit->name : '' ?>
                </td>
                <td>
                    <?php if ($fakturPenjualanItem->product) { ?>
                        <?= $fakturPenjualanItem->product->sku ?> -
                        <?= $fakturPenjualanItem->product->name ?>
                    <?php } ?>
                </td>
                <td align="right">
                    <?= Yii::$app->formatter->asDecimal($fakturPenjualanItem->price) ?>
                </td>
                <td align="center">
                    <?= Yii::$app->formatter->asDecimal($fakturPenjualanItem->discount_percent) ?> %
                </td>
                <td align="right">
                    <?= Yii::$app->formatter->asDecimal($fakturPenjualanItem->amount) ?>
                </td>
            </tr>
        <?php endforeach;

    } ?>
    <tr>
        <td colspan="4" rowspan="<?= $model->isBerpajak() ? 6 : 5 ?>" valign="center">
            <br/>
            <br/>
            <b>Keterangan</b><br/>

            <div>
                Syarat Pembayaran :
            </div>
            <ol>
                <li>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</li>
                <li>Pembayaran Cek/Bilyet Giro baru dianggap sah setelah diuangkan</li>
            </ol>
        </td>
        <td colspan="2" align="right">SUB TOTAL</td>
        <td align="right"><?= Yii::$app->formatter->asDecimal($model->total_item); ?></td>
    </tr>
    <?php if ($model->isBerpajak()) { ?>
        <tr>
            <td colspan="2" align="right"><?= $model->jenisPajak ? $model->jenisPajak->name : 'PAJAK' ?>
                (<?= $model->tax_percent ?> %)
            </td>
            <td align="right"><?= Yii::$app->formatter->asDecimal($model->tax_total); ?></td>
        </tr>
    <?php } ?>
    <tr>
        <td colspan="2" align="right">ONGKIR</td>
        <td align="right"><?= Yii::$app->formatter->asDecimal($model->biaya_lainnya); ?></td>
    </tr>
    <tr class="bg-info text-white">
        <th colspan="2" align="right">TOTAL FAKTUR</th>
        <th align="right"><?= Yii::$app->formatter->asDecimal($model->amount + $model->biaya_lainnya); ?></th>
    </tr>
    <tr class="bg-info text-white">
        <td colspan="2" align="right">TERBAYAR</td>
        <td align="right"><?= Yii::$app->formatter->asDecimal($model->amount_paid); ?></td>
    </tr>
    <tr class="bg-info text-white">
        <th colspan="2" align="right">KEKURANGAN</th>
        <th align="right"><?= Yii::$app->formatter->asDecimal($model->amount + $model->biaya_lainnya - $model->amount_paid); ?></th>
    </tr>
    <tr>
        <td colspan="7" style="font-style: italic">Terbilang : <?= MoneyHelper::terbilangDecimal($model->amount  + $model->biaya_lainnya) ?>
            rupiah
        </td>
    </tr>
    </tbody>
</table>