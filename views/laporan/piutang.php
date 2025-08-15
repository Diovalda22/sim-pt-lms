<?php

use app\models\Contact;
use app\models\FakturPenjualan;
use kartik\date\DatePicker;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Laporan Piutang";
/* @var $customer_id string */
/* @var $company_id string */
/* @var $fakturPenjualan FakturPenjualan[] */
/* @var $fakturPenjualanJatuhTempo FakturPenjualan[] */

$list_customers = [];
$list_company = [];

foreach (Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all() as $customer) {
    $list_customers[$customer->id] = $customer->name . ' - ' . $customer->company;

    // check if exists company
    if (!array_key_exists($customer->company, $list_company)) {
        $list_company[$customer->company] = $customer->company;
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
        <?= Html::beginForm(Url::to(['piutang']), 'GET') ?>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="date_mulai" class="form-label">Customer</label>
                    <?= \kartik\select2\Select2::widget([
                        'name' => 'customer_id',
                        'id' => 'customer_id',
                        'value' => $customer_id,
                        'data' => $list_customers,
                        'options' => ['placeholder' => 'Pilih Customer'],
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
                        'data' => $list_company,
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
            <a href="<?= Url::to(['piutang']) ?>" class="btn btn-secondary">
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
            Laporan Piutang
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
        echo $this->render('_piutang', [
            'customer_id' => $customer_id,
            'company_id' => $company_id,
            'date' => $date,
            'fakturPenjualanJatuhTempo' => $fakturPenjualanJatuhTempo,
            'fakturPenjualan' => $fakturPenjualan,
        ]);
        ?>

    </div>
</div>