<?php

use app\models\form\FormAdjustment;
use kartik\date\DatePicker;
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\StockOpname $stockOpname */
/** @var app\models\StockOpnameProduct $stockOpnameProduct */
/** @var app\models\form\FormAdjustment $model */

$this->title = 'Form Adjustment : ' . $stockOpname->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Stock Opname', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'View', 'url' => ['view', 'id' => $stockOpname->id]];
$this->params['breadcrumbs'][] = $this->title;

if($stockOpnameProduct->diff > 0) {
    $jenis = [
        FormAdjustment::JENIS_STOCK_IN=>'Stock Masuk'
    ];
}else{
    $jenis = [
        FormAdjustment::JENIS_STOCK_OUT=>'Stock Keluar',
        FormAdjustment::JENIS_STOCK_DAMAGED=>'Barang Rusak',
        FormAdjustment::JENIS_STOCK_LOST=>'Barang Hilang',
    ];
}
?>
<div class="stock-opname-view">

    <div class="row">
        <div class="col-md-6">

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Detail Stock Opname
                    </h3>
                    <div class="block-options">
                        <a href="<?= \yii\helpers\Url::to(['view', 'id' => $stockOpname->id]) ?>"
                           class="btn btn-secondary btn-sm">
                            <i class="fa fa-arrow-left"></i>
                            Kembali
                        </a>
                    </div>
                </div>
                <div class="block-content pb-4">

                    <?= DetailView::widget([
                        'model' => $stockOpname,
                        'attributes' => [
                            'no',
                            'gudang.name:text:Gudang',
                            'date:date',
                        ],
                    ]) ?>

                </div>
            </div>
            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Detail Product
                    </h3>
                    <div class="block-options">
                    </div>
                </div>
                <div class="block-content pb-4">

                    <?= DetailView::widget([
                        'model' => $stockOpnameProduct,
                        'attributes' => [
                            'product.fullname:text:Product',
                            'batch.fullname:text:Batch',
                            'system_stock:decimal',
                            'actual_stock:decimal',
                            [
                                'attribute' => 'diff',
                                'format' => 'raw',
                                'value' => Yii::$app->formatter->asDecimal($stockOpnameProduct->diff) . ' ' . ($stockOpnameProduct->diff > 0 ? '(Stock Kelebihan)' : '(Stock Kurang)')
                            ],
                        ],
                    ]) ?>

                </div>
            </div>
        </div>
        <div class="col-md-6">

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">
                        Form Adjustment
                    </h3>
                    <div class="block-options">

                    </div>
                </div>
                <div class="block-content pb-4">

                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($model, 'date')->widget(DatePicker::class, [
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayBtn' => true,
                            'todayHighlight' => true
                        ],
                    ]) ?>



                    <?= $form->field($model, 'qty')->input('number') ?>
                    <?= $form->field($model, 'jenis')->dropDownList($jenis, [
                            'class'=>'form-select'
                    ]) ?>
                    <?= $form->field($model, 'note')->textarea() ?>

                    <div class="form-group mb-3">
                        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>

</div>
