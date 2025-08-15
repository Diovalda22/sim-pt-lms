<?php

use app\models\Contact;
use app\models\Kas;
use app\models\KategoriTransaksi;
use app\models\TransaksiKas;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\KategoriTransaksi */
/* @var $searchModel app\models\TransaksiKasSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Kategori Pengeluarans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="kategori-pengeluaran-view">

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
                    'id' => $model->id], ['class' => 'btn btn-primary btn-sm']) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="block-content">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'name',
                    'note:ntext',
                ],
            ]) ?>
        </div>
    </div>


    <h4>Transaksi Kas</h4>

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
                    return $model->kas->name;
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
            [
                'attribute' => 'date',
                'format' => 'date',
                'filterType' => GridView::FILTER_DATE,
                'filterWidgetOptions' => [
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd',
                        'todayBtn' => true,
                        'todayHighlight' => true
                    ],
                ]
            ],
            [
                'attribute' => 'type',
                'format' => 'raw',
                'filter' => TransaksiKas::getTypeList(),
                'value' => function ($model) {
                    return $model->getTypeHtml();
                }
            ],
            'note:ntext',
            'total:currency',
            [
                'attribute' => 'kategori_transaksi_id',
                'filter' => $model->getListChildIdName(),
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
            //'created_at',
            //'updated_at',
            //'created_by',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, $model, $key, $index, $ac) {
                    return Url::to(['/transaksi-kas/' . $action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>
