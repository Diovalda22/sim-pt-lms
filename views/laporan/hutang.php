<?php

use app\models\Contact;
use app\models\FakturPembelian;
use kartik\date\DatePicker;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Laporan Hutang";
/* @var $supplier_id string */
/* @var $fakturPembelian FakturPembelian[] */
/* @var $fakturPembelianJatuhTempo FakturPembelian[] */

$data_suppliers = [];
$data_company = [];
foreach (Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all() as $sup) {
    $data_suppliers[$sup->id] = $sup->name;

    // check if exists company
    if (!array_key_exists($sup->company, $data_company)) {
        $data_company[$sup->company] = $sup->company;
    }
}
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
        <?= Html::beginForm(Url::to(['hutang']), 'GET') ?>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="date_mulai" class="form-label">Supplier</label>
                    <?= \kartik\select2\Select2::widget([
                        'name' => 'supplier_id',
                        'id' => 'supplier_id',
                        'value' => $supplier_id,
                        'data' => $data_suppliers,
                        'options' => ['placeholder' => 'Pilih Supplier'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ]) ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="date_mulai" class="form-label">Company</label>
                    <?= \kartik\select2\Select2::widget([
                        'name' => 'company_id',
                        'id' => 'company_id',
                        'value' => $company_id,
                        'data' => $data_company,
                        'options' => ['placeholder' => 'Pilih Company'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ]) ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="date" class="form-label">Tanggal Akhir</label>
                    <?= DatePicker::widget([
                        'name' => 'date',
                        'id' => 'date',
                        'value' => $date,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayBtn' => true,
                            'todayHighlight' => true
                        ],
                    ]) ?>
                </div>
            </div>

        </div>

        <div>
            <button class="btn btn-primary">
                <i class="fa fa-filter"></i>
                Filter
            </button>
            <a href="<?= Url::to(['hutang']) ?>" class="btn btn-secondary">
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
            Laporan Hutang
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
        echo $this->render('_hutang', [
            'supplier_id' => $supplier_id,
            'company_id' => $company_id,
            'date' => $date,
            'fakturPembelianJatuhTempo' => $fakturPembelianJatuhTempo,
            'fakturPembelian' => $fakturPembelian,
        ]);
        ?>

    </div>
</div>