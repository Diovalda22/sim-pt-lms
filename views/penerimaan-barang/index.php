<?php

use app\models\Contact;
use app\models\FakturPenjualanPayment;
use app\models\PenerimaanBarang;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\web\JsExpression;

/** @var yii\web\View $this */
/** @var app\models\PenerimaanBarangSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Penerimaan Barang';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="penerimaan-barang-index">

    
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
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
            'content' => Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], [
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
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd',
                        'todayBtn' => true,
                        'todayHighlight' => true,
                    ],
                ]
            ],
            'no_surat_jalan',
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
                'value' => function (PenerimaanBarang $model) {
                    return $model->fakturPembelian ? Html::a($model->fakturPembelian->no, ['/faktur-pembelian/view','id'=>$model->faktur_pembelian_id]) : null;
                }
            ],

            [
                'attribute' => 'status',
                'format'=>'raw',
                'filter' => PenerimaanBarang::getStatusList(),
                'value' => function ($model) {
                    return $model->getStatusHtml();
                }
            ],
            //'nama_pengirim',
            //'no_hp_pengirim',
            //'note:ntext',
            //'file:ntext',
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, PenerimaanBarang $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 },
                'visibleButtons'=>[
                    'update'=>function($model){
                        return $model->isDraft();
                    },
                    'delete'=>function($model){
                        return $model->isDraft();
                    },
                ]
            ],
        ],
    ]); ?>


</div>
