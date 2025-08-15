<?php

use app\models\Contact;
use app\models\FakturPenjualan;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\FakturPenjualanSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Faktur Penjualan';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="faktur-penjualan-index">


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
                'attribute' => 'contact_id',
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Customer ...',
//                            'class'       => 'form-control form-control-sm'
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'width' => '120px',
                'filter' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all(), 'id', 'name'),
                'value' => function ($model) {
                    return $model->contact ? $model->contact->name : null;
                }
            ],
//            [
//                'attribute' => 'date',
//                'format' => 'date',
//                'filterType' => GridView::FILTER_DATE,
//                'filterWidgetOptions' => [
//                    'pluginOptions' => [
//                        'autoclose' => true,
//                        'format' => 'yyyy-mm-dd',
//                        'todayBtn' => true,
//                        'todayHighlight' => true,
//                    ],
//                ],
//                'width' => '220px'
//            ],
//            [
//                'attribute' => 'due_date',
//                'format' => 'date',
//                'filterType' => GridView::FILTER_DATE,
//                'filterWidgetOptions' => [
//                    'pluginOptions' => [
//                        'autoclose' => true,
//                        'format' => 'yyyy-mm-dd',
//                        'todayBtn' => true,
//                        'todayHighlight' => true,
//                    ],
//                ],
//                'width' => '220px'
//            ],


            [
                'attribute' => 'date',
                'format' => 'date',
                'filterType' => GridView::FILTER_DATE_RANGE,
                'filterWidgetOptions' => [
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'opens' => 'right',
                        'locale' => [
                            'cancelLabel' => 'Clear',
                            'separator' => ' to ',
                            'format' => 'Y-m-d',
                        ]
                    ],
                ]
            ],
            [
                'attribute' => 'due_date',
                'format' => 'date',
                'filterType' => GridView::FILTER_DATE_RANGE,
                'filterWidgetOptions' => [
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'opens' => 'right',
                        'locale' => [
                            'cancelLabel' => 'Clear',
                            'separator' => ' to ',
                            'format' => 'Y-m-d',
                        ]
                    ],
                ]
            ],
            //'note:ntext',
            //'sub_amount',
            //'tax_percent',
            //'tax_total',
            //'discount',
            'amount:currency',
//            'amount_paid:currency',
            [
                'attribute' => 'amount_paid',
                'format' => 'currency',
                'value' => function ($model) {
                    return (float)$model->amount_paid;
                }
            ],
            [
                'attribute' => 'status_payment',
                'filter' => FakturPenjualan::getStatusPaymentList(),
                'format' => 'raw',
                'value' => function ($model) {
                    return $model->getStatusPaymentHtml();
                }
            ],
            //'ref:ntext',
            //'file:ntext',
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FakturPenjualan $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
