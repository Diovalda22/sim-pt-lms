<?php

use app\models\Contact;
use app\models\FakturPembelian;
use app\models\FakturPembelianPayment;
use app\models\PenerimaanBarang;
use app\models\PurchaseOrder;
use app\models\SupplierRetur;


/* @var $supplier Contact */
/* @var $supplier_id string|int */
/* @var $purchaseOrder PurchaseOrder[] */
/* @var $fakturPembelian FakturPembelian[] */
/* @var $fakturPembelianPayment FakturPembelianPayment[] */
/* @var $penerimaanBarang PenerimaanBarang[] */
/* @var $supplierRetur SupplierRetur[] */

if (!isset($pdf)) {
    $pdf = false;
}
?>

<?php
if ($pdf) {
    ?>
    <h2>Laporan Supplier</h2>

    <div style="margin-bottom: 14px; border-bottom: 0.3px solid #000; padding-bottom: 10px;">
        Supplier :
        <b><?= $supplier ? $supplier->name : 'Semua' ?></b>
    </div>
<?php } ?>

<?php if ($pdf): ?>
    <h4 class="mb-2">Daftar Purchase Order :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Purchase Order :</h5>
<?php endif; ?>
<table class="table table-hover table-bordered table-condesed">
    <thead class="table-light">
    <tr class="active">
        <th class="text-center" width="50">#</th>
        <th>No. Purchase Order</th>
        <th class="text-center">Date</th>
        <th class="text-center">Contact</th>
        <th class="text-end" align="right" width="160">Total</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $total = 0;

    if (count($purchaseOrder) == 0) {
        echo '<tr><td colspan="7" class="">Tidak ada data</td></tr>';
    }

    foreach ($purchaseOrder as $n => $purchase):
        /* @var $purchase FakturPembelian */
        $total += $purchase->total;
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div><?= $purchase->no ?></div>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDate($purchase->date) ?>
            </td>
            <td class="text-center">
                <?= $purchase->contact ? $purchase->contact->name : '-' ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($purchase->total) ?>
            </td>
        </tr>
    <?php endforeach; ?>


    </tbody>
    <tfoot>
    <tr class="bg-primary text-white">
        <th colspan="4" class="text-end" align="right">TOTAL</th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total) ?>
        </th>
    </tr>
    </tfoot>
</table>
<br />


<?php if ($pdf): ?>
    <h4 class="mb-2">Daftar Faktur Pembelian :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Faktur Pembelian :</h5>
<?php endif; ?>
<table class="table table-hover table-bordered table-condesed">
    <thead class="table-light">
    <tr class="active">
        <th class="text-center" width="50">#</th>
        <th>Faktur Pembelian</th>
        <th class="text-center">Due Date</th>
        <th class="text-center">Contact</th>
        <th class="text-end" align="right" width="160">Total</th>
        <th class="text-end" align="right" width="160">Terbayar</th>
        <th class="text-end" align="right" width="160">Belum Terbayar</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $total = 0;
    $total_paid = 0;
    $total_unpaid = 0;

    if (count($fakturPembelian) == 0) {
        echo '<tr><td colspan="7" class="">Tidak ada data</td></tr>';
    }

    foreach ($fakturPembelian as $n => $pembelian):
        /* @var $pembelian FakturPembelian */
        $total += $pembelian->amount;
        $total_paid += $pembelian->amount_paid;
        $total_unpaid += $pembelian->amount - $pembelian->amount_paid;
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div><?= $pembelian->no ?></div>
                <?= $pdf ? $pembelian->getStatusPaymentString() : $pembelian->getStatusPaymentHtml() ?>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDate($pembelian->due_date) ?>
            </td>
            <td class="text-center">
                <?= $pembelian->contact ? $pembelian->contact->name : '-' ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($pembelian->amount) ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($pembelian->amount_paid) ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($pembelian->amount - $pembelian->amount_paid) ?>
            </td>
        </tr>
    <?php endforeach; ?>


    <tr class="bg-light-primary ">
        <td colspan="4" class="text-end" align="right">
            <b>TOTAL</b>
        </td>
        <td class="text-end" align="right">
            <b><?= Yii::$app->formatter->asCurrency($total) ?></b>
        </td>
        <td class="text-end" align="right">
            <b><?= Yii::$app->formatter->asCurrency($total_paid) ?></b>
        </td>
        <td class="text-end" align="right">
            <b><?= Yii::$app->formatter->asCurrency($total_unpaid) ?></b>
        </td>
    </tr>

    </tbody>
    <tfoot>
    <tr class="bg-primary text-white">
        <th colspan="6" class="text-end" align="right">TOTAL HUTANG</th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total_unpaid) ?>
        </th>
    </tr>
    </tfoot>
</table>
<br />

<?php if ($pdf): ?>
    <h4 class="mb-2">Daftar Faktur Pembelian Payment :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Faktur Pembelian Payment :</h5>
<?php endif; ?>
<table class="table table-hover table-bordered table-condesed">
    <thead class="table-light">
    <tr class="active">
        <th class="text-center" width="50">#</th>
        <th>Faktur Pembelian</th>
        <th class="text-center">Date Payment</th>
        <th class="text-center">Method</th>
        <th>Note</th>
        <th class="text-end" align="right" width="160">Total</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $total = 0;

    if (count($fakturPembelianPayment) == 0) {
        echo '<tr><td colspan="6" class="">Tidak ada data</td></tr>';
    }

    foreach ($fakturPembelianPayment as $n => $payment):
        /* @var $payment FakturPembelianPayment */
        $total += $payment->amount;
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div><?= $payment->no ?></div>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDate($payment->date) ?>
            </td>
            <td class="text-center">
                <?= $payment->getMethodString() ?>
            </td>
            <td>
                <?= $payment->note ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($payment->amount) ?>
            </td>
        </tr>
    <?php endforeach; ?>


    </tbody>
    <tfoot>
    <tr class="bg-primary text-white">
        <th colspan="5" class="text-end" align="right">TOTAL PEMBAYARAN</th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total) ?>
        </th>
    </tr>
    </tfoot>
</table>


<br />

<?php if ($pdf): ?>
    <h4 class="mb-2">Daftar Penerimaan Barang :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Penerimaan Barang :</h5>
<?php endif; ?>
<table class="table table-hover table-bordered table-condesed">
    <thead class="table-light">
    <tr class="active">
        <th class="text-center" width="50">#</th>
        <th>No.</th>
        <th>Purchase Order</th>
        <th class="text-center">Date</th>
        <th>Pengirim</th>
        <th>Diterima Oleh</th>
        <th>Note</th>
        <th class="text-center">Status</th>
    </tr>
    </thead>
    <tbody>
    <?php

    if (count($penerimaanBarang) == 0) {
        echo '<tr><td colspan="7" class="">Tidak ada data</td></tr>';
    }

    foreach ($penerimaanBarang as $n => $sj):
        /* @var $sj PenerimaanBarang */
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div><?= $sj->no ?></div>
            </td>
            <td>
                <div><?= $sj->purchaseOrder?->no ?></div>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDate($sj->date) ?>
            </td>
            <td>
                <?= $sj->nama_pengirim ?>
            </td>
            <td>
                <?= $sj->nama_penerima ?>
            </td>
            <td>
                <?= $sj->note ?>
            </td>
            <td class="text-center">
                <?= $pdf ? $sj->getStatusString() : $sj->getStatusHtml() ?>
            </td>
        </tr>
    <?php endforeach; ?>

    </tbody>
</table>

<br />

<?php if ($pdf): ?>
    <h4 class="mb-2">Daftar Supplier Retur :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Supplier Retur :</h5>
<?php endif; ?>
<table class="table table-hover table-bordered table-condesed">
    <thead class="table-light">
    <tr class="active">
        <th class="text-center" width="50">#</th>
        <th>No.</th>
        <th class="text-center">Date</th>
        <th class="text-center">Status</th>
    </tr>
    </thead>
    <tbody>
    <?php

    if (count($supplierRetur) == 0) {
        echo '<tr><td colspan="7" class="">Tidak ada data</td></tr>';
    }

    foreach ($supplierRetur as $n => $cr):
        /* @var $cr SupplierRetur */
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div><?= $cr->no ?></div>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDate($cr->date) ?>
            </td>
            <td class="text-center">
                <?= $pdf ? $cr->getStatuString() : $cr->getStatusHtml() ?>
            </td>
        </tr>
    <?php endforeach; ?>

    </tbody>
</table>
