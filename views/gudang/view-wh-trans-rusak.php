<?php

use app\models\Lokasi;
use app\models\Product;
use app\models\Unit;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\WarehouseTransactionRusak $model */

$this->title = 'Detail : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Gudang', 'url' => ['view', 'id'=>$model->gudang->name]];
$this->params['breadcrumbs'][] = ['label' => 'WH Transaction Rusak', 'url' => ['wh-trans-rusak', 'id'=>$model->gudang_id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="gudang-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= Url::to(['wh-trans-rusak', 'id'=>$model->gudang_id]) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
        <div class="block-content pb-4">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'no',
                    'date:date',
                    'typeHtml:raw:Type',
                    [
                        'attribute' => 'product_id',
                        'format' => 'raw',
                        'value' => Html::a($model->product->getSkuNameDanUnit(), ['/product/view',
                            'id' => $model->product_id])
                    ],
                    [
                        'attribute' => 'gudang_id',
                        'format' => 'raw',
                        'value' => Html::a($model->gudang->fullname, ['/gudang/view',
                            'id' => $model->gudang_id])
                    ],
                    'qty',
                    'note:ntext',
                    'created_at:datetime',
                    'updated_at:datetime',
                    [
                        'attribute' => 'created_by',
                        'value' => $model->createdBy ? $model->createdBy->username : null
                    ],
                    [
                        'attribute' => 'updated_by',
                        'value' => $model->updatedBy ? $model->updatedBy->username : null
                    ],
                ],
            ]) ?>

        </div>
    </div>
</div>
