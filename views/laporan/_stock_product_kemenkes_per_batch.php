<?php
/** @var $data array */

/** @var $product Product */
/** @var $date_mulai string */

/** @var $date_sampai string */

use app\models\Batch;
use app\models\Product;
use app\models\WarehouseTransaction;

$date_mulai_m1h = date('Y-m-d', strtotime($date_mulai . '  -1 days'));


?>
<?php if ($product) { ?>
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle text-center">
            <thead class="table-light">
            <tr>
                <th rowspan="2">NO.</th>
                <th rowspan="2">SN</th>
                <th rowspan="2">BATCH</th>
                <th rowspan="2">TGL PRODUKSI</th>
                <th rowspan="2">TGL EXPIRED</th>
                <th rowspan="2">STOCK AWAL</th>
                <th style="background: #deffd2" colspan="4" class="text-center">STOCK MASUK</th>
                <th style="background: #ffcaca" colspan="5" class="text-center">STOCK KELUAR</th>
                <th rowspan="2">SISA</th>
            </tr>
            <tr>
                <th>NO SURAT JALAN MASUK</th>
                <th>SUPPLIER</th>
                <th>JML BARANG MASUK</th>
                <th>TGL MASUK</th>
                <th>NO SJ</th>
                <th>NO FAKTUR KELUAR</th>
                <th>CUSTOMER</th>
                <th>JML BARANG KELUAR</th>
                <th>TGL KELUAR</th>
            </tr>
            </thead>
            <tbody>
            <?php
            foreach ($product->getBatches()->orderBy('date ASC')->all() as $batch) {
                /* @var $batch Batch */
                $warehouseTransactions = $batch->getWarehouseTransactions()
                    ->where('date >= :date_mulai AND date <= :date_sampai', [
                        ':date_mulai' => $date_mulai,
                        ':date_sampai' => $date_sampai
                    ])
                    ->orderBy('date ASC')
                    ->all();

                if (count($warehouseTransactions) == 0) {
                    continue;
                }

                $stock_awal = $product->getPersediaan($batch->gudang_id, null, $date_mulai_m1h);
                ?>
                <tr class="table-info">
                    <th colspan="16" class="text-start">
                        BATCH : <?= $batch->no ?>
                        | SN : <?= $batch->serial_number ?>
                        | Tgl. Produksi : <?= Yii::$app->formatter->asDate($batch->tanggal_produksi) ?>
                        | Tgl. Expired : <?= Yii::$app->formatter->asDate($batch->expired_date) ?>
                    </th>
                </tr>
                <?php
                $stock = 0;
                foreach ($batch->warehouseTransactions as $warehouseTransaction) {

                    if ($warehouseTransaction->type == WarehouseTransaction::TYPE_DEBIT) {
                        $stock += $warehouseTransaction->qty;
                    } else {
                        $stock -= $warehouseTransaction->qty;
                    }

                    // get penerimaan barang product
                    $penProduct = $warehouseTransaction->getPenerimaanBarangProduct();

                    ?>
                    <tr>
                        <td><?= $warehouseTransaction->id ?></td>
                        <td><?= $batch->serial_number ?></td>
                        <td><?= $batch->no ?></td>
                        <td><?= $batch->tanggal_produksi ? Yii::$app->formatter->asDate($batch->tanggal_produksi) : '' ?></td>
                        <td><?= $batch->expired_date ? Yii::$app->formatter->asDate($batch->expired_date) : '' ?></td>
                        <td><?= $stock_awal ?></td>

                        <?php
                        if ($warehouseTransaction->type == WarehouseTransaction::TYPE_DEBIT) {
                            $tgl_masuk = $penProduct ? $penProduct->penerimaanBarang->date : ''
                            ?>
                            <td><?= $penProduct ? $penProduct->penerimaanBarang->no_surat_jalan : '' ?></td>
                            <td><?= $penProduct ? $penProduct->penerimaanBarang->contact->name : '' ?></td>
                            <td><?= $warehouseTransaction->qty ?></td>
                            <td><?= $tgl_masuk ? Yii::$app->formatter->asDate($tgl_masuk) : '' ?></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <?php
                        } else {
                            ?>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><?= $penProduct ? $penProduct->penerimaanBarang->no_surat_jalan : '' ?></td>
                            <td><?= $warehouseTransaction->getSuratJalan()?->fakturPenjualan?->no ?></td>
                            <td><?= $warehouseTransaction->getSuratJalan()?->contact?->name ?></td>
                            <td><?= $warehouseTransaction->qty ?></td>
                            <td><?= $warehouseTransaction->date ? Yii::$app->formatter->asDate($warehouseTransaction->date) : '' ?></td>
                            <?php
                        }
                        ?>
                        <td><?= $stock ?></td>
                    </tr>
                    <?php
                }

                ?>
                    <tr class="table-light">
                        <th colspan="15" class="text-start">STOCK AKHIR</th>
                        <th><?= $stock ?></th>
                    </tr>
                    <?php
            }
            ?>
            </tbody>
        </table>
    </div>
<?php } else {
    echo '<div class="text-center mt-4 mb-4">Pilih Gudang & Product terlebih dahulu</div>';
} ?>