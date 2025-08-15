<?php

use app\models\KategoriTransaksi;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\KategoriTransaksiSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Kategori Pengeluaran';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kategori-pengeluaran-index">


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
                    Html::a('<i class="fa fa-list"></i> Tree View', ['tree'], [
                        'class' => 'btn btn-success',
                        'title' => 'Show Tree View',
                    ]) . ' ' .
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
            ['class' => 'kartik\grid\SerialColumn'],

//            'id',
            'code',
            'name',
            [
                'attribute' => 'parent_id',
                'filter'=> ArrayHelper::merge(['0'=>'- Tanpa Parent -'], KategoriTransaksi::listParent(KategoriTransaksi::TYPE_PENGELUARAN)),
                'filterType'=>GridView::FILTER_SELECT2,
                'filterWidgetOptions'=>[
                    'options' => [
                        'placeholder' => 'Pilih Parent ...',
                    ],
                    'pluginOptions'=>['allowClear'=>true],
                ],
                'label' => 'Parent Name', // label for parent_id
                'value' => function ($model) {
                    return $model->parent ? $model->parent->name : '';
                }
            ],
            'note:ntext',
            [
                'class' => ActionColumn::className(),
            ],
        ],
    ]); ?>


</div>
