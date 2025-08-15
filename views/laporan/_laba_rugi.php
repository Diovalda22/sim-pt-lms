<?php

use app\models\FakturPembelian;
use app\models\FakturPenjualan;
use miloschuman\highcharts\Highcharts;


/* @var $date_mulai string */
/* @var $date_sampai string */
/* @var $fakturPenjualans FakturPenjualan[] */
/* @var $fakturPembelians FakturPembelian[] */
/* @var $transaksiPendapatans array */
/* @var $transaksiPengeluarans array */
/* @var $data array */
/* @var $label array */
/* @var $label_name string */

if (!isset($pdf)) {
    $pdf = false;
}
?>

<?php
if ($pdf) {
    ?>
    <h2>Laporan Laba Rugi</h2>

    <div style="margin-bottom: 14px; border-bottom: 0.3px solid #000; padding-bottom: 10px;">
        Tanggal :
        <b><?= $date_mulai ? Yii::$app->formatter->asDate($date_mulai) : 'Awal' ?></b>
        s/d
        <b><?= $date_sampai ? Yii::$app->formatter->asDate($date_sampai) : 'Akhir' ?></b>
    </div>
<?php } ?>

<div>
    <?php
    echo Highcharts::widget([
        'options' => [
            'title' => ['text' => 'Grafik Laba Rugi'],
            'xAxis' => [
                'categories' => $label
            ],
            'yAxis' => [
                'title' => ['text' => $label_name],
                'labels'=> [
                    'format'=> '{value} juta',
                ]
            ],
            'series' => $data,

            'tooltip'=> [
                'shared'=> true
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
    ?>
</div>

<table class="table table-striped table-hover align-middle">
    <thead class="table-light">
    <tr>
        <th class="text-center" align="center" width="50">#</th>
        <th>Sumber</th>
        <th class="text-end" align="right">Pendapatan</th>
        <th class="text-end" align="right">Pengeluaran</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $total_pendapatan = 0;
    $total_pengeluaran = 0;
    $n = 1;
    ?>
    <tr class="table-light">
        <td colspan="4">
            <b>PENDAPATAN</b>
        </td>
    </tr>
    <?php
    if (count($transaksiPendapatans) == 0) {
        echo '<tr><td colspan="6">- Belum ada penjualan - </td></tr>';
    }
    foreach ($transaksiPendapatans as $trans) {
        $total_pendapatan += $trans['total'];
        ?>
        <tr>
            <td class="text-center" align="center"><?= $n ?></td>
            <td class="text-left"><?= $trans['name'] ?></td>
            <td class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($trans['total']) ?></td>
            <td></td>
        </tr>
        <?php
        $n++;
    }
    ?>
    <tr class="table-light">
        <td colspan="4">
            <b>PENGELUARAN</b>
        </td>
    </tr>
    <?php
    if (count($transaksiPengeluarans) == 0) {
        echo '<tr><td colspan="6">- Belum ada penjualan - </td></tr>';
    }
    foreach ($transaksiPengeluarans as $trans) {
        $total_pengeluaran += $trans['total'];
        ?>
        <tr>
            <td class="text-center" align="center"><?= $n ?></td>
            <td class="text-left"><?= $trans['name'] ?></td>
            <td></td>
            <td class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($trans['total']) ?></td>
        </tr>
        <?php
        $n++;
    }
    ?>
    <tr class="table-secondary">
        <th colspan="2" class="text-end">
            TOTAL
        </th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total_pendapatan) ?>
        </th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total_pengeluaran) ?>
        </th>
    </tr>
    <?php
    $laba_rugi = ($total_pendapatan) - ($total_pengeluaran);
    ?>
    <tr class="<?= $laba_rugi > 0 ? 'table-success' : 'table-danger' ?>">
        <th colspan="2" class="text-end">
            LABA RUGI ( INCOME - EXPENSE )
        </th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($laba_rugi) ?>
        </th>
        <td class="text-end" align="right">
            (<?php echo $laba_rugi > 0 ? 'LABA / UNTUNG' : 'RUGI' ?>)
        </td>
    </tr>

    </tbody>
</table>
