<?php

use app\models\Lokasi;
use app\models\ProductCategory;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\ProductSearch */
/* @var $form kartik\form\ActiveForm */
?>

<div class="product-search">

    <?php $form = ActiveForm::begin([
        'action' => ['edit-harga-masal'],
        'method' => 'get',
    ]); ?>

<div class="row">
    <div class="col-md-4">
        <?= $form->field($model, 'name') ?>
    </div>
    <div class="col-md-4">
        <?php echo $form->field($model, 'product_category_id')->widget(Select2::class, [
            'data'=>ArrayHelper::map(ProductCategory::find()->all(), 'id', 'fullname'),
            'pluginOptions' => [
                'allowClear' => true
            ],
            'options' => [
                'placeholder' => 'Pilih lokasi',
            ],
        ]) ?>
    </div>
</div>

    <div class="form-group mb-3">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Reset', ['edit-harga-masal'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
