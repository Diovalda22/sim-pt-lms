<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CustomerRetur $model */

$this->title = 'Create Customer Retur';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Customer Retur', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customer-retur-create">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?=  $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?=  \yii\helpers\Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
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
