<?php

use app\models\Contact;
use app\models\SuratJalan;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\web\JsExpression;

/** @var yii\web\View $this */
/** @var app\models\SuratJalanSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

if(!isset($is_belum_faktur)){
    $is_belum_faktur = false;
}

$this->title = $is_belum_faktur ? 'Surat Jalan Belum Di Faktur' : 'Surat Jalan';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="surat-jalan-index">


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
                'content' => ($is_belum_faktur ? '' : Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], [
                        'class' => 'btn btn-success',
                        'title' => 'Add Data',
                    ]))
                    . ' ' .
                    ($is_belum_faktur ? '' : Html::a('<i class="fa fa-receipt"></i> Ubah ke Faktur Penjualan', ['ubah-faktur-penjualan'], [
                        'class' => 'btn btn-primary',
                        'title' => 'Ubah ke Faktur Penjualan',
                    ]))
                    . ' ' .
                    ($is_belum_faktur ? '' :  Html::a('<i class="fa fa-list"></i> SJ Belum ada Faktur', ['belum-faktur'], [
                        'class' => 'btn btn-warning',
                        'title' => 'SJ Belum ada Faktur',
                    ]))
                    . ' ' .
                    Html::a(($is_belum_faktur ? '<i class="fa fa-arrow-left"></i> Kembali':'<i class="fas fa-redo"></i>'), ['index'], [
                        'class' => $is_belum_faktur ? 'btn btn-secondary float-left': 'btn btn-outline-secondary',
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
                'attribute' => 'type',
                'filter'=>SuratJalan::getTypeList(),
                'value'=>function ($model) {
                    return $model->getTypeString();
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
                ],
                'width' => '220px'
            ],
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
                'width' => '220px',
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
            //'nama_pengirim',
            //'no_hp_pengirim',
            //'nama_penerima',
            //'no_hp_penerima',
            //'note:ntext',
//            'status',
            [
                'attribute' => 'status',
                'format'=>'raw',
                'filter' => SuratJalan::getStatusList(),
                'value' => function ($model) {
                    return $model->getStatusHtml();
                }
            ],
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, SuratJalan $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'visibleButtons'=>[
                    'update'=>function($model){
                        return $model->status != SuratJalan::STATUS_CLOSE;
                    },
                    'delete'=>function($model){
                        return $model->status != SuratJalan::STATUS_CLOSE;
                    },
                ]
            ],
        ],
    ]); ?>


</div>
