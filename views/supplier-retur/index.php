<?php

use app\models\Contact;
use app\models\CustomerRetur;
use app\models\SupplierRetur;
use yii\bootstrap5\Modal;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\SupplierRetur $model */
/** @var app\models\SupplierReturSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Supplier Retur';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="supplier-retur-index">


    <?php

    Modal::begin([
        'id' => 'form_tambah',
        'title' => 'Form Customer Retur',
        'size' => Modal::SIZE_LARGE,
        'options' => [
            'tabindex' => false
        ]
    ]);

    echo $this->render('_form_create', [
        'model' => $model
    ]);

    Modal::end();
    ?>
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
                'content' => Html::a('<i class="fas fa-plus"></i> Tambah', '#', [
                        'class' => 'btn btn-success',
                        'title' => 'Add Data',

                        'data-bs-toggle' => "modal",
                        'data-bs-target' => "#form_tambah"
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
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd',
                        'todayBtn' => true,
                        'todayHighlight' => true,
                    ],
                ]
            ],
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
            'note:ntext',
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'attribute' => 'status',
                'filter' => CustomerRetur::getStatusList(),
                'format' => 'raw',
                'value' => function ($model) {
                    return $model->getStatusHtml();
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, SupplierRetur $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'visibleButtons' => [
                    'update' => function ($model) {
                        return $model->status == CustomerRetur::STATUS_DRAFT;
                    },
                    'delete' => function ($model) {
                        return $model->status == CustomerRetur::STATUS_DRAFT;
                    },
                ]
            ],
        ],
    ]); ?>


</div>
