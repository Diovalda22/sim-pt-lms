<?php

use app\models\Lokasi;
use app\models\Product;
use app\models\ProductCategory;
use app\models\Unit;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Product */
/* @var $form kartik\form\ActiveForm */
?>

<div class="product-form">

    <?php $form = ActiveForm::begin(); ?>


    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'min_quantity', [
                'addon' => [
                    'append' => [
                        'content' => $product->unit ? $product->unit->name : 'pc'
                    ]
                ]
            ])->input('number') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'max_quantity', [
                'addon' => [
                    'append' => [
                        'content' => $product->unit ? $product->unit->name : 'pc'
                    ]
                ]
            ])->input('number') ?>
        </div>
    </div>


    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'price', [
                'addon' => [
                    'prepend' => [
                        'content' => 'Rp'
                    ]
                ]
            ])->input('number') ?>
        </div>
    </div>

    <div class="alert alert-info fs-sm">
        Catatan :
        <ul class="mb-0">
            <li>
                Min Quantity wajib di isi.
            </li>
            <li>
                Max Quantity wajib di isi bila ada lebih dari 1 aturan harga grosir.
            </li>
            <li>
                Aturan harga grosir tidak boleh beririsan.
            </li>
        </ul>
    </div>
    <div class="form-group">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
