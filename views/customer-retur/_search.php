<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\CustomerReturSearch $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="customer-retur-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'faktur_penjualan_id') ?>

    <?= $form->field($model, 'no') ?>

    <?= $form->field($model, 'retur_amount') ?>

    <?php // echo $form->field($model, 'ganti_amount_cash') ?>

    <?php // echo $form->field($model, 'ganti_amount_product') ?>

    <?php // echo $form->field($model, 'ganti_amount') ?>

    <?php // echo $form->field($model, 'jenis_pajak_id') ?>

    <?php // echo $form->field($model, 'tax_percent') ?>

    <?php // echo $form->field($model, 'tax_total') ?>

    <?php // echo $form->field($model, 'amount') ?>

    <?php // echo $form->field($model, 'contact_id') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
