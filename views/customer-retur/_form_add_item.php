<?php

use app\models\Batch;
use app\models\Contact;
use app\models\CustomerReturItem;
use app\models\FakturPenjualan;
use app\models\Gudang;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\CustomerRetur $customerRetur */
/** @var app\models\CustomerReturItem $model */
/** @var kartik\form\ActiveForm $form */

$fakturPenjualanItems = $customerRetur->fakturPenjualan->getFakturPenjualanItems()
    ->andWhere('NOT EXISTS (SELECT * FROM customer_retur_item where customer_retur_id=:id)', [
        ':id' => $customerRetur->id
    ])
    ->all();
?>

<div class="customer-retur-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php
    echo $form->field($model, 'faktur_penjualan_item_id')->widget(Select2::class, [
        'data' => ArrayHelper::map($fakturPenjualanItems, 'id', 'fullname'),
        'pluginOptions' => [
            'allowClear' => true,
            'dropdownParent' => '#form_tambah_item'
        ],
        'options' => ['placeholder' => 'Pilih Product ...'],
    ])->label("Pilih Product dari Faktur : " . $customerRetur->fakturPenjualan->no) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'qty_bagus')->input('number', ['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'qty_rusak')->input('number', ['maxlength' => true]) ?>
        </div>
    </div>
    <?= $form->field($model, 'catatan')->textarea() ?>
    <?= $form->field($model, 'jenis_retur')->dropDownList(CustomerReturItem::getJenisList(), ['class' => 'form-select']) ?>

    <div id="jenis-retur-barang" class="<?= $model->jenis_retur == CustomerReturItem::JENIS_RETUR_BARANG ? '' : 'd-none' ?>">
        <?= $form->field($model, 'ganti_product_id')->widget(Select2::class, [
            'data' => ArrayHelper::map(\app\models\Product::find()->where(['type' => \app\models\Product::TYPE_PRODUCT])->all(), 'id', 'fullname'),
            'pluginOptions' => [
                'allowClear' => true,
                'dropdownParent' => '#form_tambah_item'
            ],
            'options' => ['placeholder' => 'Pilih Produk ...'],
        ]) ?>
        <?= $form->field($model, 'ganti_qty')->input('number', ['maxlength' => true]) ?>

        <div class="row">
            <div class="col-md-6">
                <?php
                echo $form->field($model, 'ganti_gudang_id')->widget(Select2::class, [
                    'data' => ArrayHelper::map(Gudang::find()->all(), 'id', 'fullname'),
                    'pluginOptions' => [
                        'allowClear' => true,
                        'dropdownParent'=>'#form_tambah_item'
                    ],
                    'options' => ['placeholder' => 'Pilih Gudang ...'],
                ]) ?>
            </div>
            <div class="col-md-6">
                <?php

                $data_batch = [];
                if (!$model->isNewRecord && $model->gantiGudang) {
                    $data_batch = [$model->gantiGudang->id => $model->gantiGudang->fullname];
                }
                if ($model->ganti_gudang_id) {
                    $data_batch = ArrayHelper::map(Batch::find()->where(['gudang_id' => $model->ganti_gudang_id])->andWhere('qty > 0')->all(), 'id', 'fullname');
                }


                echo $form->field($model, 'ganti_batch_id')->widget(DepDrop::class, [
                    'options' => ['placeholder' => 'Pilih Batch ...'],
                    'data' => $data_batch,
                    'type' => DepDrop::TYPE_SELECT2,
                    'pluginOptions' => [
                        'depends' => ['customerreturitem-ganti_gudang_id','customerreturitem-ganti_product_id'],
                        'placeholder' => 'Pilih Batch ...',
                        'url' => Url::to(['/batch/list-by-gudang-product']),
                        'allowClear' => true,
                        'dropdownParent' => '#form_tambah_item'
                    ],
                ]) ?>
            </div>
        </div>

    </div>

    <div id="jenis-retur-tunai" class="<?= $model->jenis_retur == CustomerReturItem::JENIS_RETUR_TUNAI ? '' : 'd-none' ?>">
        <?= $form->field($model, 'ganti_tunai', [
            'addon' => ['prepend' => ['content' => 'Rp']]
        ])
            ->input('number', ['maxlength' => true]) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Tambahkan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<script>
    const jenis_retur = document.getElementById("customerreturitem-jenis_retur");
    const jenis_retur_barang = document.getElementById("jenis-retur-barang");
    const jenis_retur_tunai = document.getElementById("jenis-retur-tunai");
    jenis_retur.addEventListener("change", ()=>{
        if(parseInt(jenis_retur.value) === 0){
            jenis_retur_barang.classList.remove("d-none");
            jenis_retur_tunai.classList.add("d-none");
        }else{
            jenis_retur_tunai.classList.remove("d-none");
            jenis_retur_barang.classList.add("d-none");
        }
    })
</script>
