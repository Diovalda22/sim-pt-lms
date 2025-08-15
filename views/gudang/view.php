<?php

use app\models\Lokasi;
use app\models\Product;
use app\models\Unit;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Gudang $model */
/* @var $dataProvider \yii\data\ActiveDataProvider */
/* @var $searchModel \app\models\ProductSearch */

$this->title = 'Detail : ' . $model->name;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Gudang', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="gudang-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
                <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="block-content pb-4">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'code',
                    'name',
                    'description:ntext',
                    'alamat:ntext',
                    'penanggung_jawab:ntext',
                    'no_hp',
                    [
                        'label' => 'Warehouse Transaction Rusak',
                        'format' => 'raw',
                        'value' => Html::a('Riwayat Transaksi Gudang Barang Rusak <i class="fa fa-arrow-right"></i>', [
                                'wh-trans-rusak',
                                'id' => $model->id
                            ])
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
        'panel' => ['type' => 'light', 'heading' => 'Daftar Produk di Dalam Kategori'],
        'toggleDataContainer' => ['class' => 'btn-group mr-2 me-2'],
        'toolbar' => [
            [

                'content' =>
                    '<a href="' . Url::to(['/product/create', 'gudang_id' => $model->id]) . '" class="btn btn-success" data-toggle="modal" data-target="#tambahProduk">
                    <i class="fa fa-plus"></i> Tambah Produk
                </a>' . ' ' .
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
//            [
//                'attribute' => 'type',
//                'filter' => Product::getTypeList(),
//                'value' => function (Product $model) {
//                    return $model->getTypeString();
//                }
//            ],
            [
                'attribute' => 'sku',
                'value' => function ($model) {
                    return $model->getRealSku();
                },
                'width' => '130px'
            ],
            'name',
//            'description:ntext',
            [
                'attribute' => 'sale_price',
                'format' => 'currency',
                'width' => '140px'
            ],
            [
                'attribute' => 'unit_id',
                'filter' => ArrayHelper::map(Unit::find()->all(), 'id', 'fullname'),
                'value' => function (Product $product) {
                    return $product->unit->name ?? null;
                },
                'width' => '130px'
            ],
            [
                'header' => 'Qty. *',
                'hAlign' => 'center',
                'value'=>function($product) use ($model){
                    /* @var $product Product */
                    return $product->getQtyByGudang($model->id);
                }
            ],
            [
                'header' => 'Qty. Rusak *',
                'hAlign' => 'center',
                'value'=>function($product) use ($model){
                    /* @var $product Product */
                    return $product->getQtyRusakByGudang($model->id);
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Product $product, $key, $index, $column) {
                    return Url::toRoute(['/product/' . $action, 'id' => $product->id]);
                },
                'width' => '60px',
                'template' => '{view}'
            ],
        ],
    ]); ?>

    <p class="fs-sm text-muted">
        *) Qty yang ada di dalam gudang ini.
    </p>
</div>
