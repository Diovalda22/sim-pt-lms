<?php

use app\models\Gudang;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\StockOpname $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="stock-opname-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'gudang_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(Gudang::find()->all(), 'id', 'fullname'),
        'options' => ['placeholder' => 'Pilih Gudang ...'],
        'pluginOptions' => [
            'allowClear' => true,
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

    <?= $form->field($model, 'penanggung_jawab_nama')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'penanggung_jawab_no_hp')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'note')->textarea(['rows' => 3]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Simpan & Pilih Produk': 'Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
