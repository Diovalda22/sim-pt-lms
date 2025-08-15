<?php

use app\models\Product;
use app\models\Sales;
use app\models\WarehouseTransaction;
use app\models\WarehouseTransactionRusak;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\WarehouseTransactionSearch */
/* @var $gudang app\models\Gudang */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Warehouse Transaction Rusak';
$this->params['breadcrumbs'][] = ['url'=>['view', 'id'=>$gudang->id], 'label'=>$gudang->name];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="warehouse-transaction-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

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
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'no',
                'format' => 'raw',
                'value' => function ($model) {
                    return $model->no;
                }
            ],
            [
                'attribute' => 'date',
                'format' => 'date',
                'filterType' => GridView::FILTER_DATE,
                'filterWidgetOptions' => [
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd',
                        'todayBtn' => true,
                        'todayHighlight' => true
                    ],
                ]
            ],
            [
                'attribute' => 'type',
                'filter' => WarehouseTransactionRusak::getTypeList(),
                'format' => 'raw',
                'value' => function ($model) {
                    return $model->getTypeHtml();
                }
            ],
            [
                'attribute' => 'product_id',
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Product # ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'width' => '250px',
                'filter' => ArrayHelper::map(Product::find()->all(), 'id', 'fullname'),
                'value' => function ($model) {
                    return Html::a($model->product->name, ['/product/view', 'id' => $model->product_id]);
                }
            ],
            [
                'attribute' => 'qty',
                'value' => function ($model) {
                    return $model->qty.' '.$model->product->unit->code;
                }
            ],
            'note:ntext',
            [
                'class' => ActionColumn::className(),
                'template'=>'{view}',
                'width' => '60px',
                'urlCreator' => function ($action, $model, $key, $index, $column) {
                    return Url::toRoute(['view-wh-trans-rusak', 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
