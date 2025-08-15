<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\StockOpname $model */

$this->title = 'Pilih Produk : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Stock Opname', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'View', 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="stock-opname-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['view', 'id' => $model->id]) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
        <div class="block-content pb-4">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'no',
                    'gudang.name:text:Gudang',
                    'date:date',
                ],
            ]) ?>

        </div>
    </div>
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Daftar Produk :
            </h3>
            <div class="block-options">

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="checkall">
                    <label class="form-check-label" for="checkall">Pilih Semua</label>
                </div>
            </div>
        </div>
        <div class="block-content pb-4">
            <?= Html::beginForm() ?>
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Satuan</th>
                    <th>Qty</th>
                    <th>Pilih</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($model->gudang->products as $index => $product):
                    $is_checked = false;
                    $sop = \app\models\StockOpnameProduct::find()->where(['product_id' => $product->id, 'stock_opname_id' => $model->id])
                        ->count();
                    if($sop){
                        $is_checked = true;
                    }
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $product->sku ?></td>
                        <td><?= $product->name ?></td>
                        <td><?= $product->unit ? $product->unit->name : '-' ?></td>
                        <td><?= $product->getQtyByGudang($model->gudang_id) ?></td>
                        <td>
                            <div class="form-check form-switch">
                                <input class="form-check-input checklist" type="checkbox" role="switch"
                                       name="products[]" value="<?= $product->id ?>"
                                       id="check-product-<?= $product->id ?>" <?= $is_checked ? 'checked' : '' ?>>
                                <label class="form-check-label" for="check-product-<?= $product->id ?>">Pilih </label>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary">
                Pilih & Input Stock
                <i class="fa fa-arrow-right"></i>
            </button>
            <?= Html::endForm() ?>
        </div>
    </div>

    <script>
        const checkall = document.getElementById("checkall");
        const checklist = document.querySelectorAll(".checklist")

        checkall.addEventListener('change', () => {
            checklist.forEach(e => {
                e.checked = checkall.checked
            })
        })
    </script>

</div>
