<?php

use app\models\PurchaseOrder;
use app\models\PurchasesPayment;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\form\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\PurchasesPayment */
/* @var $form kartik\form\ActiveForm */
?>

<div class="purchases-payment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'purchases_id')->widget(Select2::class, [
        'data'          => ArrayHelper::map(PurchaseOrder::find()->where(['<>', 'payment_status', PurchaseOrder::STATUS_PAYMENT_PAID])->all(), 'id', 'noContactDanTotal'),
        'options'       => [
            'placeholder' => 'Pilih PurchaseOrder # ...',
        ],
        'pluginOptions' => [
            'allowClear' => true
        ],
        'pluginEvents'=>[
            "change" => "function() {  cekSisaPembayaran(this.value); }",
        ]
    ]) ?>

    <?= $form->field($model, 'date_time')->widget(DatePicker::class, [
        'pluginOptions' => [
            'autoclose' => true,
            'format'    => 'yyyy-mm-dd',
            'todayBtn'=>true,
            'todayHighlight'=>true
        ],
    ]) ?>

    <?= $form->field($model, 'method')->dropDownList(PurchasesPayment::getMethodList()) ?>

    <div class="alert alert-info">
        Sisa Kekurangan Pembayaran : <br />
        <div id="sisa-pembayaran" class="h4 font-weight-bold">
        <?php
        if($model->purchases){
            echo Yii::$app->formatter->asCurrency($model->purchases->totalUnpaid);
        } ?>
        </div>
    </div>

    <?= $form->field($model, 'total')->input('number') ?>

    <?= $form->field($model, 'notes')->textarea(['rows' => 2]) ?>

    <div class="form-group mb-3">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>


<script>
    async function cekSisaPembayaran(id) {
        let wrapper = document.getElementById("sisa-pembayaran");
        let totalField = document.getElementById("purchasespayment-total");
        wrapper.innerHTML = 'Loading data ...';
        let res = await fetch('<?= Url::to(['/purchase-order/get-unpaid-amount'], true) ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: id
            })
        });
        wrapper.innerHTML = '...';

        let data = await res.json();
        console.log(data)
        wrapper.innerHTML = data['formatted'];
        totalField.setAttribute('max', data['value']);
    }
</script>
