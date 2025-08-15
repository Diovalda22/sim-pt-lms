<?php

use app\models\Contact;
use app\models\CustomerRetur;
use app\models\FakturPenjualan;
use app\models\FakturPenjualanPayment;
use app\models\SuratJalan;
use kartik\date\DatePicker;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Laporan Customer";
/* @var $customer Contact */
/* @var $customer_id string */
/* @var $fakturPenjualan FakturPenjualan[] */
/* @var $fakturPenjualanPayment  FakturPenjualanPayment[] */
/* @var $suratJalan SuratJalan[] */
/* @var $customerRetur CustomerRetur[] */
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
            <?= Html::beginForm(Url::to(['customer']), 'GET') ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="date_mulai" class="form-label">Customer</label>
                        <?= \kartik\select2\Select2::widget([
                            'name' => 'customer_id',
                            'id' => 'customer_id',
                            'value' => $customer_id,
                            'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all(), 'id', 'name'),
                            'options' => ['placeholder' => 'Pilih Customer'],
                            'pluginOptions' => [
                                'allowClear' => true,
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
                <a href="<?= Url::to(['customer']) ?>" class="btn btn-secondary">
                    <i class="fa fa-times"></i>
                    Reset
                </a>
            </div>

            <?= Html::endForm() ?>

        </div>
    </div>

<?php if ($customer) { ?>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Laporan Customer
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
            echo $this->render('_customer', [
                'customer' => $customer,
                'customer_id' => $customer_id,
                'fakturPenjualan' => $fakturPenjualan,
                'fakturPenjualanPayment' => $fakturPenjualanPayment,
                'suratJalan' => $suratJalan,
                'customerRetur' => $customerRetur,
            ]);
            ?>

        </div>
    </div>

<?php } ?>