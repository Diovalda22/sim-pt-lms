<?php

use app\models\Gudang;
use app\models\StockOpname;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\StockOpnameSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Stock Opname';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-opname-index">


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
                'format' => 'date',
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
            [
                'attribute' => 'status',
                'format'=>'raw',
                'filter'=>StockOpname::getStatusList(),
                'value' => function ($model) {
                    /* @var $model StockOpname */
                    return $model->getStatusHtml();
                }
            ],
            'penanggung_jawab_nama',
            'penanggung_jawab_no_hp',
            //'note:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, StockOpname $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'visibleButtons'=>[
                    'update'=>function($model){
                        return $model->status == StockOpname::STATUS_DRAFT;
                    },
                    'delete'=>function($model){
                        return $model->status == StockOpname::STATUS_DRAFT;
                    },
                ]
            ],
        ],
    ]); ?>


</div>
