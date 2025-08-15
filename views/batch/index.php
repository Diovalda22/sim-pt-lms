<?php

use app\models\Batch;
use app\models\Gudang;
use app\models\Lokasi;
use app\models\Product;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BatchSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Batch';
$this->params['sub_title'] = 'Modul untuk mengelompokan stock produk';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="batch-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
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
                'content' => Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], [
                        'class' => 'btn btn-success',
                        'title' => 'Add Data',
                    ]) . ' ' .Html::a('<i class="fa fa-layer-group"></i> Gabungkan Batch', ['merge'], [
                        'class' => 'btn btn-primary',
                        'title' => 'Merge',
                    ]) . ' ' .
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
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            ['class' => 'kartik\grid\SerialColumn'],

//            'id',
            'no',
            [
                'attribute' => 'date',
                'format'=>'date',
                'filterType' => GridView::FILTER_DATE,
                'filterWidgetOptions' => [
                    'pluginOptions' => [
                        'todayHighlight' => true,
                        'todayBtn' => true,
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd'
                    ]
                ]
            ],
            [
                'attribute' => 'product_id',
                'filter' => ArrayHelper::map(Product::find()->all(), 'id', 'fullname'),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => ['placeholder' => 'Pilih Product ..'],
                    'pluginOptions' => [
                        'allowClear' => true,
                    ],
                ],
                'format'=>'raw',
                'value' => function ($model) {
                    return Html::a($model->product->name, ['/product/view', 'id'=>$model->product->id]);
                }
            ],
            [
                'attribute' => 'gudang_id',
                'filter' => ArrayHelper::map(Gudang::find()->all(), 'id', 'fullname'),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => ['placeholder' => 'Pilih Gudang ..'],
                    'pluginOptions' => [
                        'allowClear' => true,
                    ],
                ],
                'value' => function ($model) {
                    return $model->gudang->name;
                }
            ],
//            [
//                'attribute' => 'lokasi_id',
//                'filter' => ArrayHelper::map(Lokasi::find()->all(), 'id', 'fullname'),
//                'filterType' => GridView::FILTER_SELECT2,
//                'filterWidgetOptions' => [
//                    'options' => ['placeholder' => 'Pilih Lokasi ..'],
//                    'pluginOptions' => [
//                        'allowClear' => true,
//                    ],
//                ],
//                'value' => function ($model) {
//                    return $model->gudang->name;
//                }
//            ],
//            [
//                'attribute' => 'expired_date',
//                'format'=>'date',
//                'filterType' => GridView::FILTER_DATE,
//                'filterWidgetOptions' => [
//                    'pluginOptions' => [
//                        'todayHighlight' => true,
//                        'todayBtn' => true,
//                        'autoclose' => true,
//                        'format' => 'yyyy-mm-dd'
//                    ]
//                ]
//            ],
            'qty',
            'harga_beli:currency',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Batch $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'visibleButtons'=>[
                    'update'=>function($model){
                        return $model->is_archived == 0;
                    },
                    'delete'=>function($model){
                        return $model->is_archived == 0;
                    },
                ]
            ],
        ],
    ]); ?>


</div>
