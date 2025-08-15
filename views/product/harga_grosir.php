<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $product app\models\Product */
/* @var $model app\models\ProductHargaGrosir */
/* @var $product_harga_grosir app\models\ProductHargaGrosir[] */

$this->title = 'Update Harga Grosir' ;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $product->name, 'url' => ['view', 'id'=>$product->id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="product-view">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">

                <a href="<?= \yii\helpers\Url::to(['view', 'id' => $product->id]) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>

            </div>
        </div>
        <div class="block-content pb-4">

            <?= DetailView::widget([
                'model' => $product,
                'attributes' => [
//            'id',
                    'sku',
                    'name',
                    ['attribute' => 'unit_id', 'value' => $product->unit->name ?? null],
                    'sale_price:currency:Harga Jual Normal',
                ],
            ]) ?>
        </div>
    </div>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Form Aturan Harga Grosir
            </h3>
            <div class="block-options">

            </div>
        </div>
        <div class="block-content pb-4">
            <?= $this->render('_form_harga_grosir', [
                'model' => $model,
                'product' => $product
            ]) ?>
        </div>
    </div>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Daftar Aturan harga Grosir
            </h3>
            <div class="block-options">

            </div>
        </div>
        <div class="block-content pb-4">
            <table class="table table-sm table-bordered table-hover table-striped">
                <thead class="table-light">
                <tr>
                    <th class="text-center align-middle" rowspan="2">#</th>
                    <th class="text-center align-middle" colspan="2">Aturan</th>
                    <th class="text-center align-middle" rowspan="2">Harga</th>
                    <th class="text-center align-middle" rowspan="2">Aksi</th>
                </tr>
                <tr>
                    <th class="text-center align-middle">Min Qty</th>
                    <th class="text-center align-middle">Max Qty</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if (count($product_harga_grosir) == 0) {
                    ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada aturan harga grosir
                        </td>
                    </tr>
                    <?php
                }
                foreach ($product_harga_grosir as $n => $harga): ?>
                    <tr>
                        <td class="text-center align-middle"><?= $n + 1 ?></td>
                        <td class="text-center align-middle"><?= $harga->min_quantity ?></td>
                        <td class="text-center align-middle"><?= $harga->max_quantity ?></td>
                        <td class="text-center align-middle"><?= Yii::$app->formatter->asCurrency($harga->price) ?></td>
                        <td class="text-center align-middle">
                            <a href="<?= Url::to(['delete-harga', 'id' => $harga->id]) ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Apakah anda yakin ingin menghapus item ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
