<?php

use app\models\Lokasi;
use app\models\Product;
use app\models\ProductSearch;
use app\models\Unit;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\ProductCategory */
/* @var $dataProvider ActiveDataProvider */
/* @var $searchModel ProductSearch */

$this->title = 'Kategori : ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Product Category', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

?>
<div class="product-category-view">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
                <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="block-content pb-4">

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
//            'id',
            'name:text:Nama Kategori',
        ],
    ]) ?>
        </div>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'striped' => true,
        'bsVersion'=>'5.x',
        'hover' => true,
        'responsive'=>true,
        'responsiveWrap'=>true,
        'condensed'=>true,
        'panel' => ['type' => 'light', 'heading' => 'Daftar Produk di Dalam Kategori'],
        'toggleDataContainer' => ['class' => 'btn-group mr-2 me-2'],
        'toolbar' =>  [
            [

                'content' =>
                    '<a href="'.Url::to(['/product/create', 'product_category_id'=>$model->id]).'" class="btn btn-success" data-toggle="modal" data-target="#tambahProduk">
                    <i class="fa fa-plus"></i> Tambah Produk
                </a>'. ' '.
                    Html::a('<i class="fas fa-redo"></i>', ['index'], [
                        'class' => 'btn btn-outline-secondary',
                        'title'=>'Reset Grid',
                        'data-pjax' => 0,
                    ]),
                'options' => ['class' => 'mr-2 me-2']
            ],
            '{export} &nbsp;&nbsp;',
            '{toggleData}',
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

//            'id',
            [
                'attribute' => 'type',
                'filter' => Product::getTypeList(),
                'value' => function (Product $model) {
                    return $model->getTypeString();
                }
            ],
            [
                'attribute' => 'sku',
                'value' => function ($model) {
                    return $model->getRealSku();
                }
            ],
            'name',
//            'description:ntext',
            'sale_price:currency',
            //'buy_price',
            [
                'attribute' => 'unit_id',
                'filter' => ArrayHelper::map(Unit::find()->all(), 'id', 'fullname'),
                'value' => function (Product $model) {
                    return $model->unit->name ?? null;
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Product $model, $key, $index, $column) {
                    return Url::toRoute(['/product/' . $action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
