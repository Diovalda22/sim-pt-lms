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
/** @var app\models\CustomerRetur $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="customer-retur-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'date')->widget(DatePicker::class, [
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd',
            'todayBtn' => true,
            'todayHighlight' => true
        ],
    ]) ?>
    <div class="row">
        <div class="col-md-6">
            <?php
            echo $form->field($model, 'contact_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all(), 'id', 'name'),
                'pluginOptions' => [
                    'allowClear' => true,
                    'dropdownParent'=>'#form_tambah'
                ],
                'options' => ['placeholder' => 'Pilih Contact Customer ...'],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?php

            $data_faktur_penjualan = [];
            if (!$model->isNewRecord && $model->fakturPenjualan) {
                $data_faktur_penjualan = [$model->fakturPenjualan->id => $model->fakturPenjualan->fullname];
            }
            if ($model->contact_id) {
                $data_faktur_penjualan = ArrayHelper::map(FakturPenjualan::find()->where(['contact_id' => $model->contact_id])->all(), 'id', 'fullname');
            }


            echo $form->field($model, 'faktur_penjualan_id')->widget(DepDrop::class, [
                'options' => ['placeholder' => 'Pilih Faktur Penjualan ...'],
                'data' => $data_faktur_penjualan,
                'type' => DepDrop::TYPE_SELECT2,
                'pluginOptions' => [
                    'depends' => ['customerretur-contact_id'],
                    'placeholder' => 'Pilih Faktur Penjualan ...',
                    'url' => Url::to(['/faktur-penjualan/list-by-contact']),
                    'allowClear' => true,
                    'dropdownParent' => '#form_tambah'
                ],
            ]) ?>
        </div>
    </div>


    <div class="form-group">
        <?= Html::submitButton('Simpan & Isi Detail', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
