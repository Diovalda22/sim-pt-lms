<?php

use app\models\Contact;
use app\models\FakturPembelianPayment;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\web\JsExpression;

/** @var yii\web\View $this */
/** @var app\models\FakturPembelianPaymentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Faktur Pembelian Payment';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="faktur-pembelian-payment-index">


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
                        'placeholder' => 'Pilih Supplier ...',
//                            'class'       => 'form-control form-control-sm'
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'width' => '120px',
                'filter' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all(), 'id', 'name'),
                'value' => function ($model) {
                    return $model->contact ? $model->contact->name : null;
                }
            ],
            [
                'attribute' => 'faktur_pembelian_id',
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Faktur Pembelian ...',
//                            'class'       => 'form-control form-control-sm'
                    ],
                    'initValueText' => $searchModel->fakturPembelian ? $searchModel->fakturPembelian->fullname : null,
                    'pluginOptions' => [
                        'minimumInputLength' => 1,
                        'allowClear' => true,
                        'ajax' => [
                            'url' => Url::to(['/faktur-pembelian/list']),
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
                    return $model->fakturPembelian ? $model->fakturPembelian->no : null;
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
//            'note:ntext',
            [
                'attribute' => 'method',
                'filter' => FakturPembelianPayment::getMethodList(),
                'format'=>'raw',
                'value' => function ($model) {
                    return $model->getMethodString();
                }
            ],
            [
                'attribute' => 'status',
                'format'=>'raw',
                'filter' => FakturPembelianPayment::getStatusList(),
                'value' => function ($model) {
                    return $model->getStatusHtml();
                }
            ],
            'amount:currency',
            //'file:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FakturPembelianPayment $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'visibleButtons'=>[
                    'update'=>function($model){
                        return $model->status == FakturPembelianPayment::STATUS_DRAFT;
                    },
                    'delete'=>function($model){
                        return $model->status == FakturPembelianPayment::STATUS_DRAFT;
                    },
                ]
            ],
        ],
    ]); ?>


</div>
