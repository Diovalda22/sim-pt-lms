<?php

use app\models\Product;
use app\models\ProductCategory;
use app\models\Unit;
use kartik\depdrop\DepDrop;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Product */
/* @var $form kartik\form\ActiveForm */
?>

<div class="product-form">

    <?php $form = ActiveForm::begin(); ?>


    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'type', )->dropDownList(Product::getTypeList(), ['class'=>'form-select']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'sku')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-8">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'izin_edar')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'tanggal_terbit_izin_edar')
                ->input('date') ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'tanggal_berlaku_izin_edar')
                ->input('date') ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'pemilik_izin_edar')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'pabrik')->textInput(['maxlength' => true]) ?>
        </div>

    </div>
    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'cat')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'supplier')->textInput(['maxlength' => true]) ?>
        </div>

    </div>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'kemasan')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'isi_kemasan')->input('number') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'product_category_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(ProductCategory::find()->all(), 'id', 'fullname'),
                'options' => ['placeholder' => 'Pilih Product Category ...'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'unit_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Unit::find()->all(), 'id', 'fullname'),
                'options' => ['placeholder' => 'Pilih Unit / Satuan ...'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>

        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'sale_price', [
                'addon' => [
                    'prepend' => [
                        'content' => 'Rp'
                    ]
                ]
            ])->input('number') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'buy_price', [
                'addon' => [
                    'prepend' => [
                        'content' => 'Rp'
                    ]
                ]
            ])->input('number') ?>
        </div>
    </div>


    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>


    <div class="form-group mb-3">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
