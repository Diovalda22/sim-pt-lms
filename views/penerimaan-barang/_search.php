<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PenerimaanBarangSearch $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="penerimaan-barang-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'no') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'no_surat_jalan') ?>

    <?= $form->field($model, 'contact_id') ?>

    <?php // echo $form->field($model, 'purchase_order_id') ?>

    <?php // echo $form->field($model, 'nama_pengirim') ?>

    <?php // echo $form->field($model, 'no_hp_pengirim') ?>

    <?php // echo $form->field($model, 'note') ?>

    <?php // echo $form->field($model, 'file') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
