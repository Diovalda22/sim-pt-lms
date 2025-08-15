<?php

use app\models\Contact;
use app\models\FakturPenjualan;
use app\models\FakturPenjualanPayment;
use app\models\Kas;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\FakturPenjualanPayment $model */
/** @var kartik\form\ActiveForm $form */
?>

<div class="faktur-penjualan-payment-form">

    <?php $form = ActiveForm::begin([
            'id'=>'faktur-penjualan-payment'
    ]); ?>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'contact_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all(), 'id', 'name'),
                'pluginOptions' => [
                    'allowClear' => true
                ],
                'options' => ['placeholder' => 'Pilih Contact Customer ...'],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?php

            $data_faktur_penjualan = [];
            if (!$model->isNewRecord && $model->fakturPenjualan) {
                $data_faktur_penjualan = [$model->fakturPenjualan->id => $model->fakturPenjualan->fullname];
            }
            if ($model->contact_id) {
                $data_faktur_penjualan = ArrayHelper::map(FakturPenjualan::find()->where(['contact_id' => $model->contact_id])->all(), 'id', 'fullname');
            }


            echo $form->field($model, 'faktur_penjualan_id')->widget(DepDrop::class, [
                'options' => ['placeholder' => 'Pilih Faktur Penjualan ...'],
                'data' => $data_faktur_penjualan,
                'type' => DepDrop::TYPE_SELECT2,
                'pluginOptions' => [
                    'depends' => ['fakturpenjualanpayment-contact_id'],
                    'placeholder' => 'Pilih Faktur Penjualan ...',
                    'url' => Url::to(['/faktur-penjualan/list-by-contact']),
                    'allowClear' => true
                ],
            ]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true,
                ],
            ]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'method')->dropDownList(FakturPenjualanPayment::getMethodList()) ?>
        </div>
        <div class="col-md-6">

            <?php

            $data_kas = [];
            if (!$model->isNewRecord && $model->kas) {
                $data_kas = [$model->kas->id => $model->kas->name];
            } else {
                $data_kas = ArrayHelper::map(Kas::find()->where(['is_bank' => $model->method != FakturPenjualanPayment::METHOD_TUNAI])->all(), 'id', 'name');
            }

            echo $form->field($model, 'kas_id')->widget(DepDrop::class, [
                'options' => ['placeholder' => 'Pilih Kas ...'],
                'data' => $data_kas,
                'type' => DepDrop::TYPE_SELECT2,
                'pluginOptions' => [
                    'depends' => ['fakturpenjualanpayment-method'],
                    'placeholder' => 'Pilih Kas ...',
                    'url' => Url::to(['/kas/list-by-method']),
                    'allowClear' => true
                ],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'amount', [
                'addon' => ['prepend' => ['content' => 'Rp']]
            ])->input('number', [
                    'step'=>0.01
            ]) ?>
        </div>
    </div>

    <br/>
    <h5 class="border-bottom pb-1">Keterangan Transfer Bank</h5>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'bank_nama')->textInput() ?>
            <?= $form->field($model, 'bank_no_rekening')->textInput() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'bank_nama_pemilik')->textInput() ?>
            <?= $form->field($model, 'bank_referensi')->textInput() ?>
        </div>
    </div>


    <hr/>
    <?= $form->field($model, 'note')->textarea(['rows' => 2]) ?>

    <?= $form->field($model, 'file')->fileInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>