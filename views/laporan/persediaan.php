<?php

use app\models\Gudang;
use app\models\Lokasi;
use app\models\ProductCategory;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Laporan Persediaan";
/* @var $date_mulai string */
/* @var $date_sampai string */
/* @var $gudang_id int */
/* @var $gudang Gudang */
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
        <?= Html::beginForm(Url::to(['persediaan']), 'GET') ?>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group mb-3">
                    <label for="date_mulai" class="form-label">Gudang</label>
                    <?= Select2::widget([
                        'name' => 'gudang_id',
                        'id' => 'gudang_id',
                        'value' => $gudang_id,
                        'data' => \yii\helpers\ArrayHelper::map(Gudang::find()->all(), 'id', 'fullname'),
                        'options' => ['placeholder' => 'Pilih Gudang ...'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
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
            <a href="<?= Url::to(['persediaan']) ?>" class="btn btn-secondary">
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
            <?php
            if ($gudang) { ?>
                <a href="<?= Url::current(['pdf' => 1]) ?>" class="btn btn-sm btn-info">
                    <i class="fa fa-download"></i> Download PDF
                </a>
                <a href="<?= Url::current(['xlsx' => 1]) ?>" class="btn btn-sm btn-success">
                    <i class="fa fa-file-excel"></i> Download Excel
                </a>
                <?php
            }
            ?>
        </div>
    </div>
    <div class="block-content pb-4">
        <?php

        if ($gudang) {

            echo $this->render('_persediaan_gudang', [
                'date_mulai' => $date_mulai,
                'date_sampai' => $date_sampai,
                'gudang' => $gudang,
            ]);
        } else {
            echo "<div class='text-center'>Silahkan pilih gudang terlebih dahulu.</div>";
        }
        ?>

    </div>
</div>
