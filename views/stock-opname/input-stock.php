<?php

use app\models\StockOpname;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\StockOpname $model */

$this->title = 'Input Stock Produk : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Stock Opname', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'View', 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="stock-opname-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <?= $model->status == StockOpname::STATUS_PUBLISH ? '' : Html::a('<i class="fa fa-print"></i> Cetak Stock Opname', ['download', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) ?>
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
                Input Stock Produk :
            </h3>
            <div class="block-options">

            </div>
        </div>
        <div class="block-content pb-4">
            <?= Html::beginForm() ?>
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Batch</th>
                    <th>Stock System (A)</th>
                    <th>Stock Actual (B)</th>
                    <th>Diff (B-A)</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($model->stockOpnameProducts as $index => $sop):?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <?= Html::a($sop->product->getFullname(), ['/product/view', 'id'=>$sop->product->id]) ?>
                        </td>
                        <td>
                            <?= Html::a($sop->batch->getFullname(), ['/batch/view', 'id'=>$sop->batch->id]) ?>
                        </td>
                        <td>
                            <input type="number" step="0.01" readonly value="<?= $sop->system_stock ?>" class="form-control" id="system_stock-<?= $sop->id ?>" />
                        </td>
                        <td>
                            <input type="number" step="0.01" value="<?= $sop->actual_stock ?>" name="aktual_stock[<?= $sop->id ?>]" class="form-control" id="actual_stock-<?= $sop->id ?>" onchange="updateDiff(<?=$sop->id ?>)" />
                        </td>
                        <td>
                            <input type="number" step="0.01" readonly value="<?= $sop->diff ?>" class="form-control" id="diff-<?= $sop->id ?>" />
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-save"></i>
                Simpan
            </button>
            <?= Html::endForm() ?>
        </div>
    </div>

    <script>
        function getSystemStockEl(id){
            return document.getElementById("system_stock-"+id)
        }
        function getActualStockEl(id){
            return document.getElementById("actual_stock-"+id)
        }
        function getDiffEl(id){
            return document.getElementById("diff-"+id)
        }
        function updateDiff(id){
            const system_stock = getSystemStockEl(id)
            const actual_stock = getActualStockEl(id)
            const diff = getDiffEl(id)

            diff.value = parseFloat(actual_stock.value) - parseFloat(system_stock.value)
        }
    </script>


</div>
