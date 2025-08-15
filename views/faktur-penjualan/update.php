<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FakturPenjualan $model */
/** @var app\models\Contact $modelCustomer */

$this->title = 'Update Faktur Penjualan: ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Faktur Penjualan', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->no, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="faktur-penjualan-update">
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
                'modelCustomer'=>$modelCustomer
            ]) ?>
        </div>
    </div>

</div>
