<?php

use app\models\Batch;
use app\models\Gudang;
use app\models\Product;
use app\models\WarehouseTransaction;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\WarehouseTransaction */
/* @var $form kartik\form\ActiveForm */
?>

<div class="warehouse-transaction-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'date')->widget(DatePicker::class, [
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd',
            'todayBtn' => true,
            'todayHighlight' => true
        ],
    ]) ?>

    <?= $form->field($model, 'type')->dropDownList(WarehouseTransaction::getTypeList()) ?>

    <?= $form->field($model, 'product_id')->widget(Select2::class, [
        'options' => [
            'placeholder' => 'Pilih Product # ...',
        ],
        'pluginOptions' => [
            'allowClear' => true
        ],
        'data' => ArrayHelper::map(Product::find()->all(), 'id', 'skuNameDanUnit'),
    ]) ?>
    <?= $form->field($model, 'gudang_id')->widget(Select2::class, [
        'options' => [
            'placeholder' => 'Pilih Gudang # ...',
        ],
        'pluginOptions' => [
            'allowClear' => true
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
            'depends' => ['warehousetransaction-gudang_id', 'warehousetransaction-product_id'],
            'placeholder' => 'Select...',
            'url' => Url::to(['/batch/list-by-gudang-product']),
            'allowClear' => true
        ],
    ]) ?>


    <?= $form->field($model, 'qty')->input('number') ?>
    <?= $form->field($model, 'note')->textarea() ?>

    <div class="form-group mb-3">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
