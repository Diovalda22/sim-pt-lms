<?php

use app\models\KategoriTransaksi;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\KategoriTransaksi */
/* @var $form kartik\form\ActiveForm */

$list_kategori = [
        ''=>' - Tidak memiliki parent - '
];

$list_kategori = ArrayHelper::merge($list_kategori, KategoriTransaksi::listParent(KategoriTransaksi::TYPE_PENDAPATAN));

?>

<div class="kategori-Pendapatan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'parent_id')->widget(Select2::class, [
        'data' => $list_kategori,
    ]) ?>
    <?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'note')->textarea(['rows' => 6]) ?>

    <div class="form-group mb-3">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
