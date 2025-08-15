<?php

use app\models\Batch;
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
            <a href="<?= \yii\helpers\Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="block-content pb-4">
        <table class="table table-hover align-middle">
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
                <th>Jml. Sama</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            foreach ($duplicates as $duplicate):
                $batch = Batch::findOne($duplicate->id);
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $batch->no ?></td>
                    <td><?= $batch->product->getFullname() ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->date) ?></td>
                    <td><?= $batch->gudang->fullname ?></td>
                    <td><?= $batch->serial_number ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->expired_date) ?></td>
                    <td><?= Yii::$app->formatter->asDate($batch->tanggal_produksi) ?></td>
                    <td><?= $batch->no_izin_edar ?></td>
                    <td><?= $batch->supplier?->name ?></td>
                    <td><?= $duplicate->count ?></td>
                    <td>
                        <a href="<?= \yii\helpers\Url::to(['merge-batch', 'id'=>$batch->id]) ?>" class="btn btn-primary">
                            Merge
                        </a>
                    </td>
                </tr>
            <?php
            endforeach;
            ?>
            </tbody>
        </table>
    </div>
</div>