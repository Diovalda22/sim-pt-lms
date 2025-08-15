<?php

use kartik\form\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\form\GantiPassword $model */
/** @var app\models\User $user */

$this->title = 'Ganti Password : ' . $user->username;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'User', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $user->username, 'url' => ['view', 'id' => $user->id]];
$this->params['breadcrumbs'][] = 'Ganti Password';
?>
<div class="user-update">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['view', 'id' => $user->id]) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
        <div class="block-content pb-4">
            <div class="user-form">

                <?php $form = ActiveForm::begin(); ?>
                <?= $form->field($model, 'password')->passwordInput() ?>
                <?= $form->field($model, 're_password')->passwordInput() ?>
                <div class="form-group">
                    <?= Html::submitButton('Ganti Password', ['class' => 'btn btn-success']) ?>
                </div>

                <?php ActiveForm::end(); ?>

            </div>
        </div>
    </div>

</div>
