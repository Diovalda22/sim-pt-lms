<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

$this->title = 'Merge Batch';

/** @var View $this */
/** @var array $duplicates */
?>

<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">
            <?= $this->title ?> - Daftar Batch yang memiliki duplikat
        </h3>
        <div class="block-options">
            <a href="<?= Url::to(['merge']) ?>" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="block-content pb-4">
        <?php
        echo Html::beginForm(['merge-batch', 'id' => $duplicates[0]->id], 'post');
        ?>
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>No. Batch</th>
                <th>Product</th>
                <th>Tanggal</th>
                <th>Gudang</th>
                <th>SN</th>
                <th>ED</th>
                <th>Tanggal Produksi</th>
                <th>No. Izin Edar</th>
                <th>Supplier</th>
                <th>Harga Beli</th>
                <th>Qty</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $total_qty = 0;
            foreach ($duplicates as $batch):
                $total_qty += $batch->qty;
                ?>
                <tr>
                    <td>
                        <input type="checkbox" class="form-check-input" name="batch_id[]" value="<?= $batch->id ?>">
                    </td>
                    <td><?= Html::a($batch->no, ['view', 'id'=>$batch->id]) ?></td>
                    <td><?= $batch->product->getFullname(); ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->date) ?></td>
                    <td><?= $batch->gudang->fullname ?></td>
                    <td><?= $batch->serial_number ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->expired_date) ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->tanggal_produksi) ?></td>
                    <td><?= $batch->no_izin_edar ?></td>
                    <td><?= $batch->supplier?->name ?></td>
                    <td><?= Yii::$app->formatter->asCurrency($batch->harga_beli) ?></td>
                    <td><?= $batch->qty ?></td>
                </tr>
            <?php
            endforeach;
            ?>
            </tbody>
            <tfoot>
            <tr>
                <th class="text-start" colspan="10">TOTAL</th>
                <th class="text-center"><?= $total_qty ?></th>
            </tfoot>
        </table>

        <?php
        if ($total_qty > 0) {
            // create button merge with form action to merge action
            echo Html::submitButton('Merge', ['name'=>'act', 'value'=>'merge', 'class' => 'btn btn-primary', 'onclick'=>'return confirm("Apakah anda yakin ingin melakukan merge batch ini?")']);
        } else {
            // create warning bs5 alert if total qty is 0 using raw html
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                    Total qty = 0. Tidak dapat melakukan merge batch. Anda bisa mengarsipkan batch ini.
                  </div>';

            echo Html::submitButton('Arsipkan', ['name'=>'act', 'value'=>'archive', 'class' => 'btn btn-primary', 'onclick'=>'return confirm("Apakah anda yakin ingin melakukan merge batch ini?")']);
        }

        echo Html::endForm();
        ?>
    </div>
</div>