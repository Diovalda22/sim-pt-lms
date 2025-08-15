<?php

use app\models\User;
use yii\helpers\Html;
use kartik\form\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
    <?php if($model->isNewRecord){ ?>
    <?= $form->field($model, 'password')->passwordInput() ?>
    <?= $form->field($model, 're_password')->passwordInput() ?>

    <?php } ?>

    <?= $form->field($model, 'role')->dropDownList(User::getRoleList(), [
            'class'=>'form-select'
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
