<?php

use app\models\Contact;
use app\models\CustomerRetur;
use app\models\FakturPenjualan;
use app\models\FakturPenjualanPayment;
use app\models\SuratJalan;


/* @var $customer_id string */
/* @var $customer Contact */
/* @var $fakturPenjualan FakturPenjualan[] */
/* @var $fakturPenjualanPayment  FakturPenjualanPayment[] */
/* @var $suratJalan SuratJalan[] */
/* @var $customerRetur CustomerRetur[] */

if (!isset($pdf)) {
    $pdf = false;
}
?>

<?php
if ($pdf) {
    ?>
    <h2>Laporan Customer</h2>

    <div style="margin-bottom: 14px; border-bottom: 0.3px solid #000; padding-bottom: 10px;">
        Customer :
        <b><?= $customer ? $customer->name : 'Semua' ?></b>
    </div>
<?php } ?>


<?php if ($pdf): ?>
    <h4 class="mb-2">Daftar Faktur Penjualan :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Faktur Penjualan :</h5>
<?php endif; ?>
<table class="table table-hover">
    <thead class="table-light">
    <tr>
        <th class="text-center" width="50">#</th>
        <th>Faktur Penjualan</th>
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

    if (count($fakturPenjualan) == 0) {
        echo '<tr><td colspan="7" class="">Tidak ada data</td></tr>';
    }

    foreach ($fakturPenjualan as $n => $penjualan):
        /* @var $penjualan FakturPenjualan */
        $total += $penjualan->amount;
        $total_paid += $penjualan->amount_paid;
        $total_unpaid += $penjualan->amount - $penjualan->amount_paid;
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div>#<?= $penjualan->no ?></div>
                <?= $pdf ? $penjualan->getStatusPaymentString() : $penjualan->getStatusPaymentHtml() ?>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDate($penjualan->due_date) ?>
            </td>
            <td class="text-center">
                <?= $penjualan->contact ? $penjualan->contact->name : '-' ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($penjualan->amount) ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($penjualan->amount_paid) ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($penjualan->amount - $penjualan->amount_paid) ?>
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
        <th colspan="6" class="text-end" align="right">TOTAL PIUTANG</th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total_unpaid) ?>
        </th>
    </tr>
    </tfoot>
</table>
<br />

<?php if ($pdf): ?>
    <h4 class="mb-2">Daftar Faktur Penjualan Payment :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Faktur Penjualan Payment :</h5>
<?php endif; ?>
<table class="table table-hover">
    <thead class="table-light">
    <tr>
        <th class="text-center" width="50">#</th>
        <th>Faktur Penjualan</th>
        <th class="text-center">Date Payment</th>
        <th class="text-center">Method</th>
        <th>Note</th>
        <th class="text-end" align="right" width="160">Total</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $total = 0;

    if (count($fakturPenjualanPayment) == 0) {
        echo '<tr><td colspan="6" class="">Tidak ada data</td></tr>';
    }

    foreach ($fakturPenjualanPayment as $n => $payment):
        /* @var $payment FakturPenjualanPayment */
        $total += $payment->amount;
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div>#<?= $payment->no ?></div>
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
    <h4 class="mb-2">Daftar Surat Jalan :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Surat Jalan :</h5>
<?php endif; ?>
<table class="table table-hover">
    <thead class="table-light">
    <tr>
        <th class="text-center" width="50">#</th>
        <th>No.</th>
        <th>Faktur Penjualan</th>
        <th class="text-center">Date</th>
        <th>Pengirim</th>
        <th>Diterima Oleh</th>
        <th>Note</th>
        <th class="text-center">Status</th>
    </tr>
    </thead>
    <tbody>
    <?php

    if (count($suratJalan) == 0) {
        echo '<tr><td colspan="7" class="">Tidak ada data</td></tr>';
    }

    foreach ($suratJalan as $n => $sj):
        /* @var $sj SuratJalan */
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div>#<?= $sj->no ?></div>
            </td>
            <td>
                <div>#<?= $sj->fakturPenjualan?->no ?></div>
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
    <h4 class="mb-2">Daftar Customer Retur :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Customer Retur :</h5>
<?php endif; ?>
<table class="table table-hover">
    <thead class="table-light">
    <tr>
        <th class="text-center" width="50">#</th>
        <th>No.</th>
        <th>Faktur Penjualan</th>
        <th class="text-center">Date</th>
        <th class="text-center">Status</th>
        <th class="text-center">Nilai Retur</th>
        <th class="text-center">Ganti Produk</th>
        <th class="text-center">Ganti Tunai</th>
    </tr>
    </thead>
    <tbody>
    <?php

    if (count($customerRetur) == 0) {
        echo '<tr><td colspan="8" class="">Tidak ada data</td></tr>';
    }

    $total_retur = 0;
    $total_ganti_product = 0;
    $total_ganti_cash = 0;

    foreach ($customerRetur as $n => $cr):
        /* @var $cr CustomerRetur */
        $total_retur += $cr->retur_amount;
        $total_ganti_cash += $cr->ganti_amount_cash;
        $total_ganti_product += $cr->ganti_amount_product;
        ?>
        <tr class="">
            <td class="text-center"><?= $n + 1 ?></td>
            <td>
                <div>#<?= $cr->no ?></div>
            </td>
            <td>
                <div>#<?= $cr->fakturPenjualan->no ?></div>
            </td>
            <td class="text-center">
                <?= Yii::$app->formatter->asDate($cr->date) ?>
            </td>
            <td class="text-center">
                <?= $pdf ? $cr->getStatuString() : $cr->getStatusHtml() ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($cr->retur_amount) ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($cr->ganti_amount_product) ?>
            </td>
            <td class="text-end" align="right">
                <?= Yii::$app->formatter->asCurrency($cr->ganti_amount_cash) ?>
            </td>
        </tr>
    <?php endforeach; ?>

    </tbody>
    <tfoot>
    <tr class="bg-primary text-white">
        <th colspan="5" class="text-end" align="right">TOTAL PEMBAYARAN</th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total_retur) ?>
        </th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total_ganti_product) ?>
        </th>
        <th class="text-end" align="right">
            <?= Yii::$app->formatter->asCurrency($total_ganti_cash) ?>
        </th>
    </tr>
    </tfoot>
</table>
