<?php

/* @var $date_mulai string */
/* @var $date_sampai string */
/* @var $transaksiPendapatans array */
/* @var $data array */
/* @var $label array */

/* @var $label_name string */

use app\models\TransaksiKas;
use miloschuman\highcharts\Highcharts;

if (!isset($pdf)) {
    $pdf = false;
}
?>

<?php
if ($pdf) {
    ?>
    <h2>Laporan Pendapatan</h2>

    <div style="margin-bottom: 14px; border-bottom: 0.3px solid #000; padding-bottom: 10px;">
        Tanggal :
        <b><?= $date_mulai ? Yii::$app->formatter->asDate($date_mulai) : 'Awal' ?></b>
        s/d
        <b><?= $date_sampai ? Yii::$app->formatter->asDate($date_sampai) : 'Akhir' ?></b>
    </div>
<?php } ?>

<div>
    <?php
    if (!$pdf) {
        echo Highcharts::widget([
            'options' => [
                'title' => ['text' => 'Grafik Pendapatan'],
                'xAxis' => [
                    'categories' => $label
                ],
                'yAxis' => [
                    'title' => ['text' => $label_name]
                ],
                'series' => $data,

                'tooltip' => [
                    'shared' => true
                ],
                'plotOptions' => [
                    'column' => [
                        'stacking' => 'normal',
                        'dataLabels' => [
                            'enabled' => true
                        ]
                    ]
                ],
            ]
        ]);
    }
    ?>
</div>

<?php
$total_faktur_penjualan = 0;
$total_pendapatan = 0;
?>

<?php
$n = 1;
if (count($transaksiPendapatans) == 0) {
    echo '<div>- Belum ada transaksi - </div>';
}
foreach ($transaksiPendapatans as $trans) {
    $total_pendapatan += $trans['total'];
    ?>
    <h5>
        <?= $n ?>.
        <?= $trans['name'] ?>
    </h5>
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
        <tr>
            <th class="text-left">#</th>
            <th width="300">Transaksi</th>
            <th class="text-center">Date</th>
            <th class="text-center">Akun</th>
            <th class="text-center">Tunai / Non Tunai</th>
            <th>No. Faktur</th>
            <th class="text-center">Tanggal Faktur</th>
            <th class="text-center">Contact</th>
            <th>Catatan</th>
            <th width="200" colspan="2" class="text-end">Total</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td class="text-left" colspan="2">
                <b>
                    <?= $n ?>.
                    <?= $trans['name'] ?>
                </b>
            </td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="text-end" width="200" align="right">
                <b>
                    <?= Yii::$app->formatter->asCurrency($trans['total']) ?>
                </b>
            </td>
            <td></td>
        </tr>
        <?php
        foreach ($trans['list_transaksi'] as $transaksi) {
            /* @var $transaksi TransaksiKas */
            $fakturPenjualanPayment = $transaksi->fakturPenjualanPayment;

            $catatan = '';
            if($fakturPenjualanPayment){
                $catatan .= ' '. $fakturPenjualanPayment->fakturPenjualan->note;
                $catatan .= PHP_EOL.' '. $fakturPenjualanPayment->note;
            }
            ?>
            <tr>
                <td><?= $transaksi->no ?></td>
                <td><?= $transaksi->note ?></td>
                <td width="200" class="text-center"
                    align="center"><?= Yii::$app->formatter->asDate($transaksi->date) ?></td>
                <td><?= $transaksi->kas->name ?></td>
                <td><?= $transaksi->kas->is_bank ? 'Non Tunai' : 'Tunai' ?></td>
                <td>
                    <?= $transaksi->fakturPenjualanPayment?->fakturPenjualan->no ?>
                </td>
                <td>
                    <?= Yii::$app->formatter->asDate($transaksi->fakturPenjualanPayment?->fakturPenjualan->date) ?>
                </td>
                <td width="200" class="text-center"
                    align="center"><?= $transaksi->contact ? $transaksi->contact->name : '' ?></td>
                <td><?= $catatan ?></td>
                <td width="200" colspan="2" align="right"
                    class="text-end"><?= Yii::$app->formatter->asCurrency($transaksi->total) ?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
    <?php
    if ($pdf) {
        echo '<pagebreak>';
    } else {
        echo '<br>';
    }
    ?>
    <?php
    $n++;
}
?>


<table class="table table-striped table-hover align-middle">
    <tbody>
    <tr class="table-secondary">
        <th class="text-end">
            TOTAL
        </th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total_faktur_penjualan + $total_pendapatan) ?>
        </th>
        <td></td>
    </tr>
    </tbody>
</table>
