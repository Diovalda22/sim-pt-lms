<?php

use app\models\Product;
use app\models\ProductCategory;
use app\models\Unit;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Products & Services';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'striped' => true,
        'bsVersion' => '5.x',
        'hover' => true,
        'responsive' => true,
        'responsiveWrap' => true,
        'condensed' => true,
        'panel' => ['type' => 'dark', 'heading' => $this->title],
        'toggleDataContainer' => ['class' => 'btn-group mr-2 me-2'],
        'toolbar' => [
            [

                'content' =>
                    Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], [
                        'class' => 'btn btn-success',
                        'title' => 'Add Data',
                    ])
                    . ' ' .
                    Html::a('<i class="fa fa-edit"></i> Edit Harga Masal', ['edit-harga-masal'], ['class' => 'btn btn-primary'])
                    . ' ' .
                    Html::a('<i class="fas fa-redo"></i>', ['index'], [
                        'class' => 'btn btn-outline-secondary',
                        'title' => 'Reset Grid',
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
//            'sku',

            [
                'attribute' => 'sku',
                'format'=>'raw',
                'value' => function ($model) {
                    return Html::a($model->getRealSku(), ['view', 'id'=>$model->id]);
                },
                'width'=> '100px'
            ],
            'name',
            [
                'attribute' => 'type',
                'filter' => Product::getTypeList(),
                'value' => function (Product $model) {
                    return $model->getTypeString();
                }
            ],
//            'description:ntext',
//            'sale_price:currency',
            //'buy_price',
            [
                'attribute' => 'unit_id',
                'filter' => ArrayHelper::map(Unit::find()->all(), 'id', 'fullname'),
                'value' => function (Product $model) {
                    return $model->unit->name ?? null;
                }
            ],
            [
                'attribute' => 'product_category_id',
                'filter' => ArrayHelper::map(ProductCategory::find()->all(), 'id', 'fullname'),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options'       => ['placeholder' => 'Pilih Kategori ..'],
                    'pluginOptions' => [
                        'allowClear' => true,
                    ],
                ],
                'value' => function ($model) {
                    return $model->productCategory ? $model->productCategory->name : null;
                },
                'width'=> '100px'
            ],
            //'created_at',
            //'updated_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Product $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
