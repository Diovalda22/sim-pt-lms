<?php

/* @var \app\models\PurchaseOrder $model */

use yii\helpers\Html;

?>
<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">
            Penerimaan Barang
        </h3>
        <div class="block-options">
        </div>
    </div>
    <div class="block-content pb-4">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>No.</th>
                <th>Tanggal</th>
                <th>No. Surat Jalan</th>
                <th>Nama Pengirim</th>
                <th>No. HP Pengirim</th>
                <th>Nama Penerima</th>
                <th>Catatan</th>
            </tr>
            </thead>
            <tbody>
            <?php if(count($model->penerimaanBarangs) == 0): ?>
                <tr>
                    <td colspan="8">Tidak data data.</td>
                </tr>
            <?php endif; ?>
            <?php foreach($model->penerimaanBarangs as $index=>$penerimaanBarang): ?>
                <tr>
                    <td><?= $index+1 ?></td>
                    <td><?= Html::a($penerimaanBarang->no, ['/penerimaan-barang/view', 'id'=>$penerimaanBarang->id]) ?></td>
                    <td><?= Yii::$app->formatter->asDate($penerimaanBarang->date) ?></td>
                    <td><?= $penerimaanBarang->no_surat_jalan  ?></td>
                    <td><?= $penerimaanBarang->nama_pengirim  ?></td>
                    <td><?= $penerimaanBarang->no_hp_pengirim  ?></td>
                    <td><?= $penerimaanBarang->nama_penerima  ?></td>
                    <td><?= $penerimaanBarang->note  ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>