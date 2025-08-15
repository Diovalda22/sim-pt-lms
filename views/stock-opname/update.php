<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StockOpname $model */

$this->title = 'Update Stock Opname: ' . $model->id;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Stock Opname', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="stock-opname-update">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?=  $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?=  \yii\helpers\Url::to(['view', 'id'=>$model->id]) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
        <div class="block-content pb-4">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
