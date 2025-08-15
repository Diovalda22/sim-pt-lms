<?php

use app\models\Contact;
use app\models\Kas;
use app\models\KategoriTransaksi;
use app\models\TransaksiKas;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\TransaksiKas */
/* @var $form kartik\form\ActiveForm */
?>

<div class="transaksi-kas-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'kas_id')->widget(Select2::class, [
                'data'          => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                'options'       => [
                    'placeholder' => 'Pilih Kas # ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'contact_id')->widget(Select2::class, [
                'data'          => ArrayHelper::map(Contact::find()->all(), 'id', 'name'),
                'options'       => [
                    'placeholder' => 'Pilih Contact ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>
        </div>
    </div>
    <div class="row">

        <div class="col-md-4">
            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose'      => true,
                    'format'         => 'yyyy-mm-dd',
                    'todayBtn'       => true,
                    'todayHighlight' => true
                ],
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'total', [
                'addon' => ['prepend' => ['content' => 'Rp']]
            ])->input('number', ['maxlength' => true, 'step'=>0.01]) ?>

        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'note')->textarea(['rows' => 3]) ?>
        </div>
    </div>
    <div class="mb-3">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <script>
        let type = document.getElementById('transaksikas-type');
        let credit_trans_wrap = document.getElementById('credit-trans');

        if(type){
            type.addEventListener('change', (e)=>{
                if(type.value == <?= TransaksiKas::TYPE_CREDIT ?>){
                    credit_trans_wrap.classList.remove('d-none')
                }else{
                    credit_trans_wrap.classList.add('d-none')
                }
            })
        }
    </script>

</div>
