<?php

use app\models\Contact;
use app\models\Gudang;
use app\models\Lokasi;
use app\models\Product;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Batch $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="batch-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'product_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(Product::find()->all(), 'id', 'fullname')
    ]) ?>

    <?= $form->field($model, 'gudang_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(Gudang::find()->all(), 'id', 'fullname'),
        'options' => ['placeholder' => 'Pilih Gudang ...'],
        'pluginOptions' => [
            'allowClear' => true,
        ],
    ]) ?>

    <?= $form->field($model, 'supplier_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all(), 'id', 'name'),
        'pluginOptions' => [
            'allowClear' => true
        ],
        'options' => ['placeholder' => 'Pilih Supplier ...'],
    ]) ?>

    <?php
    $data_lokasi = [];
    if (!$model->isNewRecord && $model->lokasi) {
        $data_lokasi = [$model->lokasi->id => $model->lokasi->fullname];
    }
    if ($model->gudang_id) {
        $data_lokasi = ArrayHelper::map(Lokasi::find()->where(['gudang_id' => $model->gudang_id])->all(), 'id', 'fullname');
    }

    echo $form->field($model, 'lokasi_id')->widget(DepDrop::class, [
        'options' => ['placeholder' => 'Pilih Lokasi ...'],
        'data' => $data_lokasi,
        'pluginOptions' => [
            'depends' => ['batch-gudang_id'],
            'url' => Url::to(['/lokasi/list-by-gudang']),
            'placeholder' => 'Select...',
            'allowClear' => true
        ],
    ]) ?>

    <?= $form->field($model, 'date')->widget(DatePicker::class, [
        'pluginOptions' => [
            'todayHighlight' => true,
            'todayBtn' => true,
            'autoclose' => true,
            'format' => 'yyyy-mm-dd'
        ]
    ]) ?>


    <?= $form->field($model, 'serial_number') ?>
    <?= $form->field($model, 'no_izin_edar') ?>
    <?= $form->field($model, 'expired_date')->widget(DatePicker::class, [
        'pluginOptions' => [
            'todayHighlight' => true,
            'todayBtn' => true,
            'autoclose' => true,
            'format' => 'yyyy-mm-dd'
        ]
    ]) ?>
    <?= $form->field($model, 'tanggal_produksi')->widget(DatePicker::class, [
        'pluginOptions' => [
            'todayHighlight' => true,
            'todayBtn' => true,
            'autoclose' => true,
            'format' => 'yyyy-mm-dd'
        ]
    ]) ?>

    <?= $form->field($model, 'harga_beli', [
        'addon' => [
            'prepend' => [
                'content' => 'Rp'
            ]
        ]
    ])->input('number') ?>


    <?= $form->field($model, 'note')->textarea([
        'rows' => 3
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
