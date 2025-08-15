<?php

use app\models\Contact;
use app\models\FakturPenjualanPayment;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\web\JsExpression;

/** @var yii\web\View $this */
/** @var app\models\FakturPenjualanPaymentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Faktur Penjualan Payment';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="faktur-penjualan-payment-index">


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
            [
                'attribute' => 'faktur_penjualan_id',
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Faktur Pejualan ...',
//                            'class'       => 'form-control form-control-sm'
                    ],
                    'initValueText' => $searchModel->fakturPenjualan ? $searchModel->fakturPenjualan->fullname : null,
                    'pluginOptions' => [
                        'minimumInputLength' => 1,
                        'allowClear' => true,
                        'ajax' => [
                            'url' => Url::to(['/faktur-penjualan/list']),
                            'dataType' => 'json',
                            'data' => new JsExpression('function(params) { return {q:params.term}; }')
                        ],
                        'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                        'templateResult' => new JsExpression('function(item) { return item.text; }'),
                        'templateSelection' => new JsExpression('function (item) { return item.text; }'),
                    ],
                ],
                'width' => '120px',
                'value' => function ($model) {
                    return $model->fakturPenjualan ? $model->fakturPenjualan->no : null;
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
                        'todayHighlight' => true,
                    ],
                ]
            ],
            //'note:ntext',
            [
                'attribute' => 'method',
                'filter' => FakturPenjualanPayment::getMethodList(),
                'value' => function ($model) {
                    return $model->getMethodString();
                }
            ],
            [
                'attribute' => 'status',
                'format'=>'raw',
                'filter' => FakturPenjualanPayment::getStatusList(),
                'value' => function ($model) {
                    return $model->getStatusHtml();
                }
            ],
            'amount:currency',
            //'file:ntext',
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FakturPenjualanPayment $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'visibleButtons'=>[
                    'update'=>function($model){
                        return $model->status == FakturPenjualanPayment::STATUS_DRAFT;
                    },
                    'delete'=>function($model){
                        return $model->status == FakturPenjualanPayment::STATUS_DRAFT;
                    },
                ]
            ],
        ],
    ]); ?>


</div>
