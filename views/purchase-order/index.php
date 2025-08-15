<?php

use app\models\Contact;
use app\models\PurchaseOrder;
use app\models\Sales;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\PurchaseOrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Purchase Order';
$this->params['sub_title'] = 'Modul untuk mengelola purcahse order ke supplier / vendor.';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchases-index">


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
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            [
                'attribute' => 'no',
                'label' => 'No #',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::a($model->no, ['view', 'id' => $model->id]);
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
//                ]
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
//            [
//                'attribute'           => 'due_date',
//                'format'              => 'date',
//                'filterType'          => GridView::FILTER_DATE,
//                'filterWidgetOptions' => [
//                    'pluginOptions' => [
//                        'autoclose'      => true,
//                        'format'         => 'yyyy-mm-dd',
//                        'todayBtn'       => true,
//                        'todayHighlight' => true,
//                    ],
//                ]
//            ],
            [
                'attribute' => 'contact_id',
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Supplier ...',
//                            'class'       => 'form-control form-control-sm'
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'width' => '120px',
                'filter' => ArrayHelper::map(Contact::find()->where(['type'=>Contact::TYPE_VENDOR])->all(), 'id', 'name'),
                'value' => function ($model) {
                    return $model->contact ? $model->contact->name : null;
                }
            ],
            'total:currency',
//            'status',
//            [
//                'attribute' => 'payment_status',
//                'format'    => 'raw',
//                'filter'    => Sales::getPaymentStatusList(),
//                'value'     => function ($model) {
//                    return $model->getPaymentStatusHtml();
//                }
//            ],
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, PurchaseOrder $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
