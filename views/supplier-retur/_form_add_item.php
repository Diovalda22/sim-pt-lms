<?php

use app\models\Batch;
use app\models\Contact;
use app\models\CustomerReturItem;
use app\models\FakturPenjualan;
use app\models\Gudang;
use app\models\Product;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\SupplierRetur $supplierRetur */
/** @var app\models\SupplierReturItem $model */
/** @var kartik\form\ActiveForm $form */

?>

<div class="customer-retur-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php
    echo $form->field($model, 'product_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(Product::find()->all(), 'id', 'fullname'),
        'pluginOptions' => [
            'allowClear' => true,
            'dropdownParent' => '#form_tambah_item'
        ],
        'options' => ['placeholder' => 'Pilih Product ...'],
    ]) ?>

    <?= $form->field($model, 'gudang_id')->widget(Select2::class, [
        'options' => [
            'placeholder' => 'Pilih Gudang # ...',
        ],
        'pluginOptions' => [
            'allowClear' => true,
            'dropdownParent' => '#form_tambah_item'
        ],
        'data' => ArrayHelper::map(Gudang::find()->all(), 'id', 'fullname'),
    ]) ?>

    <?php
    $data_batch = [];
    if (!$model->isNewRecord) {
        $data_batch = [$model->batch->id => $model->batch->fullname];
    }
    if ($model->gudang_id || $model->product_id) {
        $data_batch = ArrayHelper::map(Batch::find()->where(['gudang_id' => $model->gudang_id, 'product_id' => $model->product_id, 'is_archived'=>0])->all(), 'id', 'fullname');
    }

    echo $form->field($model, 'batch_id')->widget(DepDrop::class, [
        'options' => ['placeholder' => 'Pilih Batch ...'],
        'data' => $data_batch,
        'pluginOptions' => [
            'depends' => ['supplierreturitem-gudang_id', 'supplierreturitem-product_id'],
            'placeholder' => 'Select...',
            'url' => Url::to(['/batch/list-by-gudang-product']),
            'allowClear' => true,
            'dropdownParent' => '#form_tambah_item'
        ],
    ]) ?>


    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'qty_bagus')->input('number', ['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'qty_rusak')->input('number', ['maxlength' => true]) ?>
        </div>
    </div>
    <?= $form->field($model, 'catatan')->textarea() ?>

    <div class="form-group">
        <?= Html::submitButton('Tambahkan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
