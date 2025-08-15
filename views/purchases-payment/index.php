<?php

use app\models\PurchaseOrder;
use app\models\PurchasesPayment;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\PurchasesPaymentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'PurchaseOrder Payments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchases-payment-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'striped' => true,
        'bsVersion'=>'5.x',
        'hover' => true,
        'responsive'=>true,
        'responsiveWrap'=>true,
        'condensed'=>true,
        'panel' => ['type' => 'dark', 'heading' => $this->title],
        'toggleDataContainer' => ['class' => 'btn-group mr-2 me-2'],
        'toolbar' =>  [
            [

                'content' =>
                    Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], [
                        'class' => 'btn btn-success',
                        'title' => 'Add Data',
                    ]) . ' '.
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
            ['class' => 'yii\grid\SerialColumn'],

//            'id',
            [
                'attribute' => 'id',
                'format'    => 'raw',
                'label'     => 'Payment #',
                'value'     => function ($model) {
                    return Html::a($model->getNo(), ['/purchase-order-payment/view', 'id' => $model->id]);
                }
            ],
            [
                'attribute'           => 'purchases_id',
                'format'              => 'raw',
                'filterType'          => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options'       => [
                        'placeholder' => 'Pilih PurchaseOrder # ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'width'               => '120px',
                'filter'              => ArrayHelper::map(PurchaseOrder::find()->all(), 'id', 'no'),
                'value'               => function ($model) {
                    return Html::a($model->purchases->getNo(), ['/purchase-order/view', 'id' => $model->purchases_id]);
                }
            ],
            [
                'attribute' => 'date_time',
                'format'    => 'date',
                'filterType'          => GridView::FILTER_DATE,
                'filterWidgetOptions'=>[
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format'    => 'yyyy-mm-dd',
                        'todayBtn'=>true,
                        'todayHighlight'=>true
                    ],
                ]
            ],
            [
                'attribute' => 'method',
                'filter'    => PurchasesPayment::getMethodList(),
                'value'     => function ($model) {
                    return $model->getMethodString();
                }
            ],
            [
                'attribute' => 'total',
                'format'    => 'currency',
                'hAlign'    => 'center'
            ],
            'notes:ntext',
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, PurchasesPayment $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
