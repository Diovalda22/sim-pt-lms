<?php

use app\models\Contact;
use app\models\PurchaseOrder;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\PenerimaanBarang $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="penerimaan-barang-form">

    <?php $form = ActiveForm::begin(); ?>


    <div class="row">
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
        <div class="col-md-6">
            <?= $form->field($model, 'no_surat_jalan')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'contact_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all(), 'id', 'name'),
                'pluginOptions' => [
                    'allowClear' => true
                ],
                'options' => ['placeholder' => 'Pilih Contact Supplier ...'],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?php
            $data_po = [];
            if (!$model->isNewRecord && $model->fakturPembelian) {
                $data_po = [$model->fakturPembelian->id => $model->fakturPembelian->fullname];
            }
            if ($model->contact_id) {
                $data_po = ArrayHelper::map(\app\models\FakturPembelian::find()->where(['contact_id' => $model->contact_id])->all(), 'id', 'fullname');
            }

            echo $form->field($model, 'faktur_pembelian_id')->widget(DepDrop::class, [
                'options' => ['placeholder' => 'Pilih Faktur Pembelian ...'],
                'data' => $data_po,
                'type' => DepDrop::TYPE_SELECT2,
                'pluginOptions' => [
                    'depends' => ['penerimaanbarang-contact_id'],
                    'placeholder' => 'Pilih Faktur Pembelian ...',
                    'url' => Url::to(['/faktur-pembelian/list-by-contact']),
                    'allowClear' => true
                ],
            ]) ?>
        </div>
    </div>


    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'gudang_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(\app\models\Gudang::find()->all(), 'id', 'fullname'),
                'pluginOptions' => [
                    'allowClear' => true
                ],
                'options' => ['placeholder' => 'Pilih Gudang ...'],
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
    </div>

    <?= $form->field($model, 'note')->textarea(['rows' => 2]) ?>

    <?= $form->field($model, 'file')->fileInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Simpan & Isi Daftar Barang Yang Diterima': 'Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
