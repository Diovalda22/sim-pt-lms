<?php

use app\models\Contact;
use app\models\FakturPenjualan;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\SupplierRetur $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="customer-retur-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?php
            echo $form->field($model, 'contact_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all(), 'id', 'name'),
                'pluginOptions' => [
                    'allowClear' => true,
                    'dropdownParent'=>'#form_tambah'
                ],
                'options' => ['placeholder' => 'Pilih Contact Supplier ...'],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true
                ],
            ]) ?>
        </div>
    </div>


    <div class="form-group">
        <?= Html::submitButton('Simpan & Isi Detail', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
