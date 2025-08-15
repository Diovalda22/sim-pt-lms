<?php

use app\models\Batch;
use app\models\Gudang;
use app\models\Product;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\SuratJalanProduct $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="surat-jalan-product-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'product_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(Product::find()->where(['type' => Product::TYPE_PRODUCT])->all(), 'id', 'fullname'),
        'pluginOptions' => [
            'allowClear' => true,
            "dropdownParent"=>"#form_tambah_barang"
        ],
        'options' => ['placeholder' => 'Pilih Produk ...'],
    ]) ?>
    <?= $form->field($model, 'gudang_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(Gudang::find()->all(), 'id', 'fullname'),
        'pluginOptions' => [
            'allowClear' => true,
            "dropdownParent"=>"#form_tambah_barang"
        ],
        'options' => ['placeholder' => 'Pilih Gudang ...'],
    ]) ?>
    <?php
    $data_batch = [];
    if (!$model->isNewRecord) {
        $data_batch = [$model->batch->id => $model->batch->fullname];
    }
    if ($model->gudang_id || $model->product_id) {
        $data_batch = ArrayHelper::map(Batch::find()->where(['gudang_id' => $model->gudang_id, 'product_id' => $model->product_id, 'is_archived' => 0])->all(), 'id', 'fullname');
    }

    echo $form->field($model, 'batch_id')->widget(DepDrop::class, [
        'options' => ['placeholder' => 'Pilih Batch ...'],
        'data' => $data_batch,
        'pluginOptions' => [
            'depends' => ['suratjalanproduct-gudang_id', 'suratjalanproduct-product_id'],
            'placeholder' => 'Select Batch...',
            'url' => Url::to(['/batch/list-by-gudang-product']),
            'allowClear' => true,
        ],
        'select2Options' => [
            "dropdownParent"=>"#form_tambah_barang"
        ],
    ]) ?>

    <?= $form->field($model, 'qty_dikirim')->input('number', [
            'step'=>0.01
    ]) ?>
    <?= $form->field($model, 'is_tampil_izin_edar')->checkbox() ?>
    <?= $form->field($model, 'note')->textarea(['rows' => 2]) ?>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Tambahkan' : 'Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>