<?php

use app\models\FakturPembelian;
use app\models\FakturPenjualan;
use kartik\date\DatePicker;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Laporan Laba Rugi";
/* @var $date_mulai string */
/* @var $date_sampai string */
/* @var $fakturPenjualans FakturPenjualan[] */
/* @var $fakturPembelians FakturPembelian[] */
/* @var $transaksiPendapatans array */
/* @var $transaksiPengeluarans array */
/* @var $data array */
/* @var $label array */
/* @var $label_name string */
?>

<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">
            Filter
        </h3>
        <div class="block-options">
        </div>
    </div>
    <div class="block-content pb-4">
        <?= Html::beginForm(Url::to(['laba-rugi']), 'GET') ?>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="date_mulai" class="form-label">Tanggal Mulai</label>
                    <?= DatePicker::widget([
                        'name' => 'date_mulai',
                        'id' => 'date_mulai',
                        'value' => $date_mulai,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayBtn' => true,
                            'todayHighlight' => true
                        ],
                    ]) ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="date_sampai" class="form-label">Tanggal Sampai</label>
                    <?= DatePicker::widget([
                        'name' => 'date_sampai',
                        'id' => 'date_sampai',
                        'value' => $date_sampai,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayBtn' => true,
                            'todayHighlight' => true
                        ],
                    ]) ?>
                </div>
            </div>
            <div class="col-md-4">
                <?= $this->render('_field_periode') ?>
            </div>
        </div>

        <div>
            <button class="btn btn-primary">
                <i class="fa fa-filter"></i>
                Filter
            </button>
            <a href="<?= Url::to(['laba-rugi']) ?>" class="btn btn-secondary">
                <i class="fa fa-times"></i>
                Reset
            </a>
        </div>

        <?= Html::endForm() ?>

    </div>
</div>


<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">
            Summary
        </h3>
        <div class="block-options">
            <a href="<?= Url::current(['pdf' => 1]) ?>" class="btn btn-sm btn-info">
                <i class="fa fa-download"></i> Download PDF
            </a>
            <a href="<?= Url::current(['xlsx' => 1]) ?>" class="btn btn-sm btn-success">
                <i class="fa fa-file-excel"></i> Download Excel
            </a>
        </div>
    </div>
    <div class="block-content pb-4">
        <?php
        echo $this->render('_laba_rugi', [
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'fakturPenjualans'=>$fakturPenjualans,
            'fakturPembelians'=>$fakturPembelians,
            'transaksiPengeluarans' => $transaksiPengeluarans,
            'transaksiPendapatans' => $transaksiPendapatans,
            'data' => $data,
            'label' => $label,
            'label_name' => $label_name,
        ]);
        ?>

    </div>
</div>
