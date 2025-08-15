<?php

use app\models\Contact;
use app\models\Kas;
use app\models\KategoriTransaksi;
use app\models\TransaksiKas;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\models\TransaksiKasSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Transaksi Kas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transaksi-kas-index">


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
        'autoXlFormat' => false,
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

//            'id',
            [
                'attribute' => 'kas_id',
                'filter' => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Kas # ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'value' => function ($model) {
                    /* @var $model TransaksiKas */
                    return Html::a($model->kas->name, ['/kas/view', 'id' => $model->kas->id]);
                }
            ],
            [
                'attribute' => 'contact_id',
                'filter' => ArrayHelper::map(Contact::find()->all(), 'id', 'name'),
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Contact ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'value' => function ($model) {
                    /* @var $model TransaksiKas */
                    return $model->contact ? Html::a($model->contact->name, ['/contact/view', 'id' => $model->contact->id]) : '';
                }
            ],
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
//            'total:currency',
            [
                'class' => '\kartik\grid\FormulaColumn',
                'attribute' => 'total',
                'format' => 'decimal',
                'xlFormat' => '0\.00'
            ],
            [
                'attribute' => 'type',
                'format' => 'raw',
                'filter' => TransaksiKas::getTypeList(),
                'value' => function ($model) {
                    return $model->getTypeHtml();
                }
            ],
//            'is_withdraw',
            [
                'attribute' => 'kategori_transaksi_id',
                'filter' => ArrayHelper::map(KategoriTransaksi::find()->all(), 'id', 'fullname'),
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Kategori Transaksi # ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'value' => function ($model) {
                    /* @var $model TransaksiKas */
                    return $model->kategoriTransaksi ? $model->kategoriTransaksi->name : null;
                }
            ],
//            'note:ntext',
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
            ],
        ],
    ]); ?>


</div>
