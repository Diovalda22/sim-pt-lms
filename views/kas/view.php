<?php

use app\models\Contact;
use app\models\Kas;
use app\models\KategoriTransaksi;
use app\models\TransaksiKas;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Kas */
/* @var $searchModel app\models\TransaksiKasSearch */
/* @var $dataProvider ActiveDataProvider */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Kas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="kas-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
                <?= Html::a('<i class="fa fa-edit"></i> Update', ['update',
                    'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
                |

                <?= Html::a('<i class="fa fa-money-bill-wave"></i> Withdraw', ['/transaksi-kas/withdraw', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) ?>
                <?= Html::a('<i class="fa fa-plus"></i> Deposit', ['/transaksi-kas/deposit', 'id' => $model->id], ['class' => 'btn btn-sm btn-success']) ?>
            </div>
        </div>
        <div class="block-content">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'name',
                    'is_bank:boolean',
                    'note:ntext',

                    [
                        'label' => 'Balance',
                        'format' => 'currency',
                        'value' => $model->getBalance()
                    ],
                ],
            ]) ?>

        </div>
    </div>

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
                    Html::a('<i class="fas fa-plus"></i> Tambah', ['/transaksi-kas/create', 'kas_id'=>$model->id], [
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
            [
                'attribute'           => 'contact_id',
                'filter'              => ArrayHelper::map(Contact::find()->all(), 'id', 'name'),
                'format'              => 'raw',
                'filterType'          => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options'       => [
                        'placeholder' => 'Pilih Contact ...',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'value'               => function ($model) {
                    /* @var $model TransaksiKas */
                    return $model->contact ? Html::a($model->contact->name,['/contact/view', 'id'=>$model->contact->id]) : '';
                }
            ],
//            'is_pengeluaran',
//            'is_withdraw',
            [
                'attribute' => 'kategori_transaksi_id',
                'filter' => ArrayHelper::map(KategoriTransaksi::find()->all(), 'id', 'fullname'),
                'format' => 'raw',
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => [
                        'placeholder' => 'Pilih Kategori Transaksi',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ],
                'value' => function ($model) {
                    /* @var $model TransaksiKas */
                    return $model->kategoriTransaksi ? $model->kategoriTransaksi->fullname : null;
                }
            ],
//            'note:ntext',
//            [
//                'header' => 'Tag',
//                'format' => 'raw',
//                'value' => function ($model) {
//                    /* @var $model TransaksiKas */
//                    $html = '';
//                    if ($model->is_pengeluaran == 1) {
//                        $html .= ' <span class="badge bg-warning">Pengeluaran</span>';
//                    }
//                    if ($model->is_withdraw == 1) {
//                        $html .= ' <span class="badge bg-info">Withdraw</span>';
//                    }
//                    return $html;
//                }
//            ],
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, $model, $key, $index, $ac) {
                    return Url::to(['/transaksi-kas/' . $action, 'id' => $model->id, 'from_kas'=>true]);
                }
            ],
        ],
    ]); ?>

</div>
