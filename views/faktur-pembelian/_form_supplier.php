<?php

use app\models\Contact;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Contact */
/* @var $form kartik\form\ActiveForm */
?>

<div class="contact-form">

    <?php $form = ActiveForm::begin([
        'id' => 'form-supplier',
        'validateOnSubmit' => false,
        'options' => [
            'onsubmit' => 'return onFormSupplierSubmit()'
        ]
    ]); ?>

    <div class="alert alert-danger d-none" id="form_supplier_error">

    </div>

    <h5 class="mb-2 border-bottom">Informasi Umum</h5>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'company')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <?= $form->field($model, 'province')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-5">
            <?= $form->field($model, 'city')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'postal_code')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'address')->textarea(['rows' => 2]) ?>
        </div>
    </div>

    <h5 class="mb-2 border-bottom">Informasi Contact</h5>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'telp')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'whatsapp')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'npwp')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'npwp_nama')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'note')->textarea(['rows' => 2]) ?>
        </div>
    </div>
    <div class="form-group ">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<script>
    const form_supplier = document.getElementById("form-supplier");
    const mdl_cust_button = document.querySelector("#form_tambah_supplier .btn-close")
    const error_message = document.querySelector("#form_supplier_error")

    function resetForm(){

    }

    function onFormSupplierSubmit() {
        error_message.innerHTML = "";
        error_message.classList.add("d-none")
        let data = new FormData(form_supplier);
        fetch('<?= Url::to(['create-supplier']) ?>', {
            method: 'POST', // *GET, POST, PUT, DELETE, etc.
            mode: 'cors', // no-cors, *cors, same-origin
            cache: 'no-cache', // *default, no-cache, reload, force-cache, only-if-cached
            credentials: 'same-origin', // include, *same-origin, omit
            headers: {
                // 'Content-Type': 'application/x-www-form-urlencoded',
            },
            redirect: 'follow', // manual, *follow, error
            referrerPolicy: 'no-referrer', // no-referrer, *no-referrer-when-downgrade, origin, origin-when-cross-origin, same-origin, strict-origin, strict-origin-when-cross-origin, unsafe-url
            body: data // body data type must match "Content-Type" header
        })
        .then(res => res.json())
        .then(res => {
            console.log(res)
            if(res && res.name === "Exception"){

                error_message.innerHTML = res.message;
                error_message.classList.remove("d-none")
            }else {

                const contact_id = document.getElementById("fakturpembelian-contact_id")

                var newOption = new Option(res.name, res.id, true, true);
                contact_id.appendChild(newOption)
                    .dispatchEvent(new Event('change'));
                contact_id.dispatchEvent(new Event('select2:select'));

                mdl_cust_button.click()
                form_supplier.reset();
                return true;
            }
        })


        return false;
    }
</script>