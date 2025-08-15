<?php

/** @var yii\web\View $this */

/** @var string $date */
/** @var float $omset_hari_ini */
/** @var float $laba_rugi_hari_ini */
/** @var float $pendapatan_hari_ini */
/** @var float $pengeluaran_hari_ini */
/** @var string[] $label */
/** @var Array $data */
/** @var array $produk_terlaris */

/** @var float $hutang_dalam_7hari */
/** @var float $hutang_dalam_30hari */
/** @var float $hutang */

/** @var float $piutang_dalam_7hari */
/** @var float $piutang_dalam_30hari */
/** @var float $piutang */
/** @var array $grafik_sumber_pendapatan_data */
/** @var array $grafik_sumber_pengeluaran_data */
/** @var array $daftar_customer_terbaik */
/** @var array $daftar_supplier_terbanyak */

/** @var FakturPenjualan[] $faktur_penjualan_jatuh_tempo */

/** @var FakturPembelian[] $faktur_pembelian_jatuh_tempo */

use app\models\FakturPembelian;
use app\models\FakturPenjualan;
use app\models\Kas;
use kartik\date\DatePicker;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Dasboard Sistem POS - ' . Yii::$app->name;
$this->params['sub_title'] = 'Menampilkan summary keseluruhan sistem dalam satu tampilan';
$this->params['breadcrumbs'][] = 'Dashboard';
?>
<br/>
<div class="site-index">
    <div class="row align-items-center">
        <div class="col-md-9">
            <h4 class="mb-0"><?= $this->title ?></h4>
        </div>
        <div class="col-md-3 text-right">
            <?php
            echo DatePicker::widget([
                'id' => 'select-date',
                'name' => 'date',
                'type' => DatePicker::TYPE_COMPONENT_PREPEND,
                'value' => $date,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true
                ],
                'pluginEvents' => [
                    "changeDate" => "function(e) { let date = document.getElementById('select-date'); console.log(date.value); window.location.href='" . Url::to(['index']) . "?date='+date.value; }",
                ]
            ]);
            ?>
        </div>
    </div>
    <hr/>
    <?php /*
    <div class="row">
        <div class="col-md-4">
            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Pendapatan Hari ini
                </h6>

                <div class="h2 text-primary font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($pendapatan_hari_ini) ?>
                </div>
                <p class="text-muted small">
                    Omset dihitung dari jumlah pendapatan mulai pukul 00:00 hingga 23:59
                </p>
            </div>
            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Pengeluaran Hari ini
                </h6>

                <div class="h2 text-warning font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($pengeluaran_hari_ini) ?>
                </div>
                <p class="text-muted small">
                    Omset dihitung dari jumlah pendapatan mulai pukul 00:00 hingga 23:59
                </p>
            </div>
            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Laba Rugi Hari Ini
                </h6>

                <div class="h2 text-<?= $laba_rugi_hari_ini > 0 ? 'success' : 'danger' ?> font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($laba_rugi_hari_ini) ?>
                </div>
                <p class="text-muted small">
                    Laba Rugi di hitung dari pendapatan - pengeluaran
                </p>
            </div>
        </div>
        <div class="col-md-8">
            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Grafik Laba Rugi 7 Hari Terakhir
                    </h3>
                    <div class="block-options">
                        <a href="<?= Url::to(['/laporan/laba-rugi']) ?>" class="btn btn-light btn-sm">
                            Lihat Laporan Laba Rugi
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="block-content pb-4">

                    <?php
                    echo Highcharts::widget([
                        'options' => [
                            'title' => ['text' => 'Grafik Laba Rugi'],
                            'xAxis' => [
                                'categories' => $label
                            ],
                            'yAxis' => [
                                'title' => ['text' => 'Hari'],
                                'labels' => [
                                    'format' => '{value} juta',
                                ]
                            ],
                            'series' => $data,
                            'tooltip' => [
                                'shared' => true
                            ],
                            'chart' => [
                                'height' => 505,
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


                    <p class="text-muted small text-center">
                        Grafik ini di tampilkan dengan data penjualan dari tanggal
                        <span class="badge bg-info"><?= Yii::$app->formatter->asDate(date('Y-m-d', strtotime($date . ' -6 Days'))) ?></span>
                        s/d
                        <span class="badge bg-info"><?= Yii::$app->formatter->asDate(date('Y-m-d', strtotime($date))) ?></span>
                    </p>
                </div>
            </div>
        </div>
    </div>
 */ ?>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                10 Faktur Penjualan Jatuh Tempo
            </h3>
            <div class="block-options">
                <a href="<?= Url::to(['/faktur-penjualan']) ?>" class="btn btn-light btn-sm">
                    Lihat Semua Faktur Penjualan
                    <i class="fa fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-hover table-striped table-bordered">
                <thead class="table-dark">
                <tr>
                    <th class="text-center" width="50">#</th>
                    <th>No.</th>
                    <th class="text-center">Jatuh Tempo</th>
                    <th>Customer</th>
                    <th class="text-end" width="180">Total</th>
                    <th class="text-end" width="180">Terbayar</th>
                    <th class="text-end" width="180">Sisa</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $total = 0;
                $total_paid = 0;
                $total_unpaid = 0;
                foreach ($faktur_penjualan_jatuh_tempo as $n => $fp):
                    /* @var $fp FakturPenjualan */

                    $total += $fp->amount;
                    $total_paid += $fp->amount_paid;
                    $total_unpaid += $fp->amount - $fp->amount_paid;
                    ?>
                    <tr>
                        <td class="text-center"><?= $n + 1 ?></td>
                        <td><?= Html::a($fp->no, ['/faktur-penjualan/view', 'id' => $fp->id]) ?></td>
                        <td class="text-center"><?= Yii::$app->formatter->asDate($fp->due_date) ?></td>
                        <td><?= Html::a($fp->contact->name, ['/contact/view', 'id' => $fp->contact_id]) ?></td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($fp->amount); ?></td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($fp->amount_paid); ?></td>
                        <td class="text-end fw-semibold"><?= Yii::$app->formatter->asCurrency($fp->amount - $fp->amount_paid); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-primary">
                <tr>
                    <th colspan="4">TOTAL</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($total); ?></th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($total_paid); ?></th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($total_unpaid); ?></th>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">

            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Piutang Dalam 7 Hari
                </h6>

                <div class="h2 text-danger font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($piutang_dalam_7hari) ?>
                </div>
                <p class="text-muted small">
                    Piutang yang jatuh tempo dalam 7 hari kedepan
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Piutang Dalam 30 Hari
                </h6>

                <div class="h2 text-warning font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($piutang_dalam_30hari) ?>
                </div>
                <p class="text-muted small">
                    Piutang yang jatuh tempo dalam 30 hari kedepan
                </p>
            </div>

        </div>
        <div class="col-md-4">
            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Piutang Total
                </h6>

                <div class="h2 text-primary font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($piutang) ?>
                </div>
                <p class="text-muted small">
                    Semua Piutang
                </p>
            </div>
        </div>
    </div>


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                10 Faktur Pembelian Jatuh Tempo
            </h3>
            <div class="block-options">
                <a href="<?= Url::to(['/faktur-pembelian']) ?>" class="btn btn-light btn-sm">
                    Lihat Semua Faktur Pembelian
                    <i class="fa fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-hover table-striped table-bordered">
                <thead class="table-dark">
                <tr>
                    <th class="text-center" width="50">#</th>
                    <th>No.</th>
                    <th class="text-center">Jatuh Tempo</th>
                    <th>Supplier / Vendor</th>
                    <th class="text-end" width="180">Total</th>
                    <th class="text-end" width="180">Terbayar</th>
                    <th class="text-end" width="180">Sisa</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $total = 0;
                $total_paid = 0;
                $total_unpaid = 0;

                foreach ($faktur_pembelian_jatuh_tempo as $n => $fp):
                    /* @var $fp FakturPembelian */

                    $total += $fp->amount;
                    $total_paid += $fp->amount_paid;
                    $total_unpaid += $fp->amount - $fp->amount_paid;
                    ?>
                    <tr>
                        <td class="text-center"><?= $n + 1 ?></td>
                        <td><?= Html::a($fp->no, ['/faktur-pembelian/view', 'id' => $fp->id]) ?></td>
                        <td class="text-center"><?= Yii::$app->formatter->asDate($fp->due_date) ?></td>
                        <td><?= Html::a($fp->contact->name, ['/contact/view', 'id' => $fp->contact_id]) ?></td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($fp->amount); ?></td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($fp->amount_paid); ?></td>
                        <td class="text-end fw-semibold"><?= Yii::$app->formatter->asCurrency($fp->amount - $fp->amount_paid); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-primary">
                <tr>
                    <th colspan="4">TOTAL</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($total); ?></th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($total_paid); ?></th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($total_unpaid); ?></th>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Hutang Dalam 7 Hari
                </h6>

                <div class="h2 text-danger font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($hutang_dalam_7hari) ?>
                </div>
                <p class="text-muted small">
                    Hutang yang harus di bayar dalam 7 hari kedepan
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Hutang Dalam 30 Hari
                </h6>

                <div class="h2 text-warning font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($hutang_dalam_30hari) ?>
                </div>
                <p class="text-muted small">
                    Hutang yang harus di bayar dalam 30 hari kedepan
                </p>
            </div>

        </div>
        <div class="col-md-4">
            <div class="card card-body mb-4">
                <h6 class="card-title">
                    Hutang Total
                </h6>

                <div class="h2 text-primary font-weight-bold">
                    <?= Yii::$app->formatter->asCurrency($hutang) ?>
                </div>
                <p class="text-muted small">
                    Semua Hutang
                </p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-7">

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Saldo Kas
                    </h3>
                    <div class="block-options">
                        <a href="<?= Url::to(['/kas']) ?>" class="btn btn-light btn-sm">
                            Lihat Semua Kas
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="block-content pb-4">
                    <table class="table table-hover table-striped table-bordered">
                        <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="50">#</th>
                            <th>Kas</th>
                            <th>Transaksi Terkahir</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-end">Balance</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach (Kas::find()->all() as $n => $kas):
                            /* @var $kas Kas */
                            ?>
                            <tr>
                                <td class="text-center"><?= $n + 1 ?></td>
                                <td><?= Html::a($kas->name, ['/kas/view', 'id' => $kas->id]) ?></td>
                                <td><?= $kas->lastTransaksiKas ? Html::a($kas->lastTransaksiKas->no, ['/transaksi-kas/view', 'id' => $kas->lastTransaksiKas->id]) : '-' ?></td>
                                <td class="text-center"><?= $kas->lastTransaksiKas ? Yii::$app->formatter->asDate($kas->lastTransaksiKas->date) : '-' ?></td>
                                <td class="text-end font-weight-bold"><?= Yii::$app->formatter->asCurrency($kas->getBalance()); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>


            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        10 Produk Terlaris
                    </h3>
                    <div class="block-options">
                        <a href="<?= Url::to(['/product']) ?>" class="btn btn-light btn-sm">
                            Lihat Semua Produk
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="block-content pb-4">
                    <?php

                    echo Highcharts::widget([
                        'options' => [
                            'title' => false,
                            'credits' => ['enabled' => false],
                            'chart' => [
                                'plotBackgroundColor' => null,
                                'plotBorderWidth' => null,
                                'plotShadow' => false,
                                'type' => 'pie'
                            ],
                            'tooltip' => [
                                'pointFormat' => '{series.name}: <b>{point.percentage:.1f}%</b>'
                            ],
                            'accessibility' => [
                                'point' => [
                                    'valueSuffix' => '%'
                                ]
                            ],
                            'plotOptions' => [
                                'pie' => [
                                    'allowPointSelect' => true,
                                    'cursor' => 'pointer',
                                    'dataLabels' => [
                                        'enabled' => true,
                                        'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                                    ]
                                ]
                            ],
                            'series' => [
                                [
                                    'name' => 'Produk',
                                    'colorByPoint' => true,
                                    'data' => $produk_terlaris
                                ]
                            ]
                        ]
                    ])
                    ?>
                </div>
            </div>


            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        10 Customer Dengan Penjualan Terbanyak
                    </h3>
                    <div class="block-options">
                        <a href="<?= Url::to(['/faktur-penjualan']) ?>" class="btn btn-light btn-sm">
                            Lihat Semua Penjualan
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="block-content pb-4">
                    <table class="table table-hover table-striped table-bordered">
                        <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="50">#</th>
                            <th>Nama</th>
                            <th>Perusahaan</th>
                            <th class="text-center">Kota</th>
                            <th class="text-center">Phone</th>
                            <th class="text-end">Total Penjualan</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        if (count($daftar_customer_terbaik) == 0) {
                            echo '<tr><td colspan="6">Belum ada data customer</td></tr>';
                        }
                        ?>
                        <?php foreach ($daftar_customer_terbaik as $n => $cust): ?>
                            <tr>
                                <td class="text-center"><?= $n + 1 ?></td>
                                <td><?= $cust['name'] ?></td>
                                <td><?= $cust['company'] ?></td>
                                <td class="text-center"><?= $cust['city'] ?></td>
                                <td class="text-center"><?= $cust['phone'] ?></td>
                                <td class="text-end"><?= Yii::$app->formatter->asCurrency($cust['total_penjualan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>


            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        10 Supplier Dengan Pembelian Terbanyak
                    </h3>
                    <div class="block-options">
                        <a href="<?= Url::to(['/faktur-pembelian']) ?>" class="btn btn-light btn-sm">
                            Lihat Semua Pembelian
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="block-content pb-4">
                    <table class="table table-hover table-striped table-bordered">
                        <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="50">#</th>
                            <th>Nama</th>
                            <th>Perusahaan</th>
                            <th class="text-center">Kota</th>
                            <th class="text-center">Phone</th>
                            <th class="text-end" width="200">Total Pembelian</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        if (count($daftar_supplier_terbanyak) == 0) {
                            echo '<tr><td colspan="6">Belum ada data supplier</td></tr>';
                        }
                        ?>
                        <?php foreach ($daftar_supplier_terbanyak as $n => $sup): ?>
                            <tr>
                                <td class="text-center"><?= $n + 1 ?></td>
                                <td><?= $sup['name'] ?></td>
                                <td><?= $sup['company'] ?></td>
                                <td class="text-center"><?= $sup['city'] ?></td>
                                <td class="text-center"><?= $sup['phone'] ?></td>
                                <td class="text-end"
                                    width="200"><?= Yii::$app->formatter->asCurrency($sup['total_pembelian']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-5">

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Grafik Sumber Pendapatan
                    </h3>
                    <div class="block-options">
                        <a href="<?= Url::to(['/kas']) ?>" class="btn btn-light btn-sm">
                            Lihat Transaki Kas
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="block-content pb-4">
                    <?php
                    echo Highcharts::widget([
                        'options' => [
                            'title' => false,
                            'credits' => ['enabled' => false],
                            'chart' => [
                                'plotBackgroundColor' => null,
                                'plotBorderWidth' => null,
                                'plotShadow' => false,
                                'type' => 'pie'
                            ],
                            'tooltip' => [
                                'pointFormat' => '{series.name}: <b>{point.percentage:.1f}%</b><br /> ' . 'Jumlah Pendapatan : <b>RP {point.y}</b><br/>'
                            ],
                            'accessibility' => [
                                'point' => [
                                    'valueSuffix' => '%'
                                ]
                            ],
                            'plotOptions' => [
                                'pie' => [
                                    'allowPointSelect' => true,
                                    'cursor' => 'pointer',
                                    'dataLabels' => [
                                        'enabled' => true,
                                        'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                                    ]
                                ]
                            ],
                            'series' => [
                                [
                                    'name' => 'Kategori Pendapatan',
                                    'colorByPoint' => true,
                                    'data' => $grafik_sumber_pendapatan_data
                                ]
                            ]
                        ]
                    ])
                    ?>
                </div>
            </div>

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Grafik Pengeluaran
                    </h3>
                    <div class="block-options">
                        <a href="<?= Url::to(['/kas']) ?>" class="btn btn-light btn-sm">
                            Lihat Transaki Kas
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="block-content pb-4">

                    <?php
                    echo Highcharts::widget([
                        'options' => [
                            'title' => false,
                            'credits' => ['enabled' => false],
                            'chart' => [
                                'plotBackgroundColor' => null,
                                'plotBorderWidth' => null,
                                'plotShadow' => false,
                                'type' => 'pie'
                            ],
                            'tooltip' => [
                                'pointFormat' => '{series.name}: <b>{point.percentage:.1f}%</b><br /> ' . 'Jumlah Pengeluaran : <b>RP {point.y}</b><br/>'
                            ],
                            'accessibility' => [
                                'point' => [
                                    'valueSuffix' => '%'
                                ]
                            ],
                            'plotOptions' => [
                                'pie' => [
                                    'allowPointSelect' => true,
                                    'cursor' => 'pointer',
                                    'dataLabels' => [
                                        'enabled' => true,
                                        'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                                    ]
                                ]
                            ],
                            'series' => [
                                [
                                    'name' => 'Kategori Pengeluaran',
                                    'colorByPoint' => true,
                                    'data' => $grafik_sumber_pengeluaran_data
                                ]
                            ]
                        ]
                    ])
                    ?>
                </div>
            </div>


        </div>
    </div>

</div>
