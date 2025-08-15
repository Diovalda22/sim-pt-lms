<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\FakturPembelian $model */
/** @var app\models\Contact $modelSupplier */

$this->title = 'Update Faktur Pembelian: ' . $model->id;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Faktur Pembelian', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="faktur-pembelian-update">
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
                'modelSupplier'=>$modelSupplier
            ]) ?>
        </div>
    </div>

</div>
