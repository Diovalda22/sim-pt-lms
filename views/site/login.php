<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Login Sistem';
//$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row justify-content-center push">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <!-- Sign In Block -->
        <div class="block block-rounded mb-0">
            <div class="block-header block-header-default">
                <h3 class="block-title">Sign In</h3>
                <div class="block-options">
<!--                    <a class="btn-block-option fs-sm" href="op_auth_reminder.html">Forgot Password?</a>-->
<!--                    <a class="btn-block-option" href="op_auth_signup.html" data-bs-toggle="tooltip" data-bs-placement="left" title="New Account">-->
<!--                        <i class="fa fa-user-plus"></i>-->
<!--                    </a>-->
                </div>
            </div>
            <div class="block-content">
                <div class="p-sm-3 px-lg-4 px-xxl-5 py-lg-5">
                    <img src="<?= Url::base().'/images/logo.png' ?>" class="img-fluid mb-4" style="height: 120px" />
                    <h1 class="h2 mb-1"><?= Yii::$app->name ?></h1>
                    <p class="fw-medium text-muted">
                        Welcome, please login.
                    </p>

                    <!-- Sign In Form -->
                    <!-- jQuery Validation (.js-validation-signin class is initialized in js/pages/op_auth_signin.min.js which was auto compiled from _js/pages/op_auth_signin.js) -->
                    <!-- For more info and examples you can check out https://github.com/jzaefferer/jquery-validation -->
                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                    ]); ?>


                    <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                    <?= $form->field($model, 'password')->passwordInput() ?>

                    <?= $form->field($model, 'rememberMe')->checkbox([
//        'template' => "<div class=\"offset-lg-1 col-lg-3 custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
                    ]) ?>

                    <div class="form-group mb-3">
                        <?= Html::submitButton('Login', ['class' => 'btn btn-primary w-100',
                            'name'  => 'login-button']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
        <!-- END Sign In Block -->
    </div>
</div>