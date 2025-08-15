<?php

use app\models\Product;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Laporan Stock Product";
/* @var $date_mulai string */
/* @var $date_sampai string */
/* @var $product_id int */
/* @var $product Product */
/* @var $data array */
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
        <?= Html::beginForm(Url::to(['stock-product']), 'GET') ?>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group mb-3">
                    <label for="date_mulai" class="form-label">
                        Product
                        <span class="text-danger">*</span>
                    </label>
                    <?= Select2::widget([
                        'data' => ArrayHelper::map(Product::find()->all(), 'id', 'name'),
                        'name' => 'product_id',
                        'value' => $product_id,
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                        'options' => ['placeholder' => 'Pilih Product ...'],
                    ]) ?>
                </div>
            </div>
            <div class="col-md-3">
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

            <div class="col-md-3">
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
            <div class="col-md-3">
                <?= $this->render('_field_periode') ?>
            </div>
        </div>

        <div>
            <button class="btn btn-primary">
                <i class="fa fa-filter"></i>
                Filter
            </button>
            <a href="<?= Url::to(['stock-penjualan']) ?>" class="btn btn-secondary">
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
            Laporan Stock Product
        </h3>
        <div class="block-options">
            <a href="<?= Url::current(['xlsx' => 1]) ?>" class="btn btn-sm btn-success">
                <i class="fa fa-file-excel"></i> Download Excel
            </a>
            <a href="<?= Url::current(['pdf' => 1]) ?>" class="btn btn-sm btn-info">
                <i class="fa fa-download"></i> Download PDF
            </a>
        </div>
    </div>
    <div class="block-content pb-4">
        <?php
        echo $this->render('_stock_product', [
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'data' => $data,
            'product' => $product,
        ]);
        ?>

    </div>
</div>
