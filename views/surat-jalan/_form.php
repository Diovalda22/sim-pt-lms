<?php

use app\models\Contact;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\SuratJalan $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="surat-jalan-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'type')->dropDownList(\app\models\SuratJalan::getTypeList(), [
                    'class'=>'form-select'
            ]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'no')->textInput() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true,
                ],
            ]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'contact_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all(), 'id', 'name'),
                'pluginOptions' => [
                    'allowClear' => true
                ],
                'options' => ['placeholder' => 'Pilih Contact Customer ...'],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?php
            $data_po = [];
            if (!$model->isNewRecord && $model->fakturPenjualan) {
                $data_po = [$model->fakturPenjualan->id => $model->fakturPenjualan->fullname];
            }
            if ($model->contact_id) {
                $data_po = ArrayHelper::map(\app\models\FakturPenjualan::find()->where(['contact_id' => $model->contact_id])->all(), 'id', 'fullname');
            }

            echo $form->field($model, 'faktur_penjualan_id')->widget(DepDrop::class, [
                'options' => ['placeholder' => 'Pilih Faktur Penjualan ...'],
                'data' => $data_po,
                'type' => DepDrop::TYPE_SELECT2,
                'pluginOptions' => [
                    'depends' => ['suratjalan-contact_id'],
                    'placeholder' => 'Pilih PO ...',
                    'url' => Url::to(['/faktur-penjualan/list-by-contact']),
                    'allowClear' => true
                ],
                'select2Options'=>[
                    'pluginOptions' => ['allowClear' => true],
                ]
            ]) ?>
        </div>
    </div>


    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'nama_pengirim')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'no_hp_pengirim')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'nama_penerima')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'no_hp_penerima')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <?= $form->field($model, 'note')->textarea(['rows' => 2]) ?>


    <?= $form->field($model, 'is_tampil_sn')->checkbox() ?>
    <?= $form->field($model, 'is_berpajak')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>