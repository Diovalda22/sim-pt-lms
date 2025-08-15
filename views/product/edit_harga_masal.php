<?php

use app\models\Lokasi;
use app\models\Product;
use app\models\ProductCategory;
use app\models\Unit;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\money\MaskMoney;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Edit Harga Masal';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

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
            </div>
        </div>
        <div class="block-content pb-4">

            <?php echo $this->render('_search', ['model' => $searchModel]); ?>

            <hr />

            <?php echo Html::beginForm() ?>
            <table class="table table-hover table-sm table-bordered align-middle">
                <thead class="table-light">
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Product ID</th>
                    <th class="align-middle text-center">SKU</th>
                    <th class="align-middle text-center">Nama</th>
                    <th class="text-center">Satuan</th>
                    <th>Harga Jual</th>
                    <th>Harga Beli</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($searchModel->product_category_id)): ?>
                    <?php foreach ($dataProvider->getModels() as $k => $product): ?>
                        <tr>
                            <td class="align-middle text-center"><?= $k + 1 ?></td>
                            <td class="align-middle text-center"><?= $product->id ?></td>
                            <td class="align-middle text-center">
                                <a href="<?= Url::to(['/product/view', 'id' => $product->id]) ?>" target="_blank">
                                    <?= '<b>' . $product->getRealSku() . '</b>' ?></a>
                            </td>
                            <td class="align-middle text-center">
                                <?= $product->name ?>
                            </td>
                            <td class="align-middle text-center"><?= $product->unit ? $product->unit->name : '-' ?></td>
                            <td class="align-middle text-center">
                                <?php
                                echo MaskMoney::widget([
                                    'name' => 'product[' . $product->id . '][harga_jual]',
                                    'value' => $product->sale_price,
                                    'options' => [
                                        'placeholder' => 'Masukan harga jual...'
                                    ],
                                    'pluginOptions' => [
                                        'allowZero' => true,
                                        'prefix' => 'Rp ',
                                        'allowNegative' => false,
                                        'precision' => 0
                                    ]
                                ]); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?php
                                echo MaskMoney::widget([
                                    'name' => 'product[' . $product->id . '][harga_beli]',
                                    'value' => $product->buy_price,
                                    'options' => [
                                        'placeholder' => 'Mauskan harga beli...'
                                    ],
                                    'pluginOptions' => [
                                        'allowZero' => true,
                                        'prefix' => 'Rp ',
                                        'allowNegative' => false,
                                        'precision' => 0
                                    ]
                                ]); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center"><i class="fa fa-exclamation"></i> Pilih kategori produk
                            terlebih dahulu.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
            <p>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Harga</button>
            </p>
            <?php echo Html::endForm() ?>

        </div>
    </div>
</div>
