<?php

use app\models\Contact;
use app\models\FakturPenjualan;


/* @var $customer_id string */
/* @var $company_id string */
/* @var $fakturPenjualan FakturPenjualan[] */
/* @var $fakturPenjualanJatuhTempo FakturPenjualan[] */

if (!isset($pdf)) {
    $pdf = false;
}

$customer = Contact::findOne($customer_id);

?>

<?php
if ($pdf) {
?>
    <h2>Laporan Piutang</h2>

    <div style="margin-bottom: 14px; border-bottom: 0.3px solid #000; padding-bottom: 10px;">
        Customer :
        <b><?= $customer ? $customer->name : 'Semua' ?></b>
    </div>
<?php } ?>
<?php if (!$customer && !$company_id) {
?>
    <?php if ($pdf): ?>
        <h4 class="mb-2">Daftar Customer :</h4>
    <?php else: ?>
        <h5 class="mb-2">Daftar Customer :</h5>
    <?php endif; ?>
    <table class="table table-hover mb-4">
        <thead class="table-light">
            <tr>
                <th class="text-center" align="center" width="50">#</th>
                <th>Customer</th>
                <th>NPWP</th>
                <th>Phone</th>
                <th>Email</th>
                <th class="text-end" align="right" width="160">Piutang</th>
                <th class="text-end" align="right" width="160">Terbayar</th>
                <th class="text-end" align="right" width="160">Sisa</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            $total_terbayar = 0;
            $total_sisa = 0;

            foreach (Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all() as $n => $customer) {
                /* @var $customer Contact */
                // $piutang = FakturPenjualan::find()->where(['contact_id' => $customer->id])
                //     ->andWhere(
                //         [
                //             'OR',
                //             ['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID],
                //             'status_payment IS NULL'
                //         ]
                //     )
                //     ->sum('amount');
                // $paid = FakturPenjualan::find()->where(['contact_id' => $customer->id])
                //     ->andWhere(
                //         [
                //             'OR',
                //             ['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID],
                //             'status_payment IS NULL'
                //         ]
                //     )
                //     ->sum('amount_paid');
                $piutang = FakturPenjualan::find()->where(['contact_id' => $customer->id])
                    ->select([
                        'faktur_penjualan.*',
                        '(SELECT SUM(amount) FROM faktur_penjualan_payment WHERE faktur_penjualan_id = faktur_penjualan.id AND date <= "' . $date . '") AS current_amount_paid'
                    ])
                    ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
                    ->andWhere('date <= :date', ['date' => $date])
                    ->sum('amount');

                $paid = FakturPenjualan::find()->where(['contact_id' => $customer->id])
                    ->select([
                        'faktur_penjualan.*',
                        '(SELECT SUM(amount) FROM faktur_penjualan_payment WHERE faktur_penjualan_id = faktur_penjualan.id AND date <= "' . $date . '") AS current_amount_paid'
                    ])
                    ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
                    ->andWhere('date <= :date', ['date' => $date])
                    ->sum('current_amount_paid');


                $sisa = $piutang - $paid;

                $total += $piutang;
                $total_terbayar += $paid;
                $total_sisa += $sisa;
            ?>
                <tr>
                    <td class="text-center" align="center"><?= $n + 1 ?></td>
                    <td><?= $customer->name ?></td>
                    <td><?= $customer->npwp ?></td>
                    <td><?= $customer->phone ?></td>
                    <td><?= $customer->email ?></td>
                    <td class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($piutang) ?></td>
                    <td class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($paid) ?></td>
                    <td class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($sisa) ?></td>
                </tr>
            <?php
            } ?>
        </tbody>
        <tfoot>
            <tr>
                <th class="text-end" align="right" colspan="5">TOTAL</th>
                <th class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($total) ?></th>
                <th class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($total_terbayar) ?></th>
                <th class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($total_sisa) ?></th>
            </tr>
        </tfoot>
    </table>
<?php
} ?>


<?php if ($pdf): ?>
    <h4 class="mb-2">Daftar Piutang :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Piutang :</h5>
<?php endif; ?>
<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th class="text-center" width="50">#</th>
            <th>NO. FAKTUR</th>
            <th>NO. FAKTUR PAJAK</th>
            <th class="text-center">Date</th>
            <th class="text-center">Due Date</th>
            <th class="text-center">Umur Keterlembatan</th>
            <th class="text-center">Company</th>
            <th class="text-center">Contact</th>
            <th class="text-end" width="160">Total</th>
            <th class="text-end" width="160">Ongkir</th>
            <th class="text-end" width="160">Terbayar</th>
            <th class="text-end" width="160">Belum Terbayar</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $total = 0;
        $total_paid = 0;
        $total_unpaid = 0;
        $total_ongkir = 0;
        ?>

        <tr>
            <td colspan="12" class="">
                <b>Faktur Penjualan Jatuh Tempo</b>
            </td>
        </tr>
        <?php
        if (count($fakturPenjualanJatuhTempo) == 0) {
            echo '<tr><td colspan="12" class="">Tidak ada data</td></tr>';
        }

        foreach ($fakturPenjualanJatuhTempo as $n => $penjualan):
            /* @var $penjualan FakturPenjualan */
            $total += $penjualan->amount;
            $total_paid += $penjualan->amount_paid;
            $total_unpaid += $penjualan->amount + $penjualan->biaya_lainnya - $penjualan->amount_paid;
            $total_ongkir += $penjualan->biaya_lainnya;
        ?>
            <tr class="">
                <td class="text-center"><?= $n + 1 ?></td>
                <td>
                    <div>#<?= $penjualan->no ?></div>
                    <?= $pdf ? $penjualan->getStatusPaymentString() : $penjualan->getStatusPaymentHtml() ?>
                </td>
                <td><?= $penjualan->no_faktur_pajak ?></td>
                <td class="text-center">
                    <?= Yii::$app->formatter->asDate($penjualan->date) ?>
                </td>
                <td class="text-center">
                    <?= Yii::$app->formatter->asDate($penjualan->due_date) ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    $c = \Carbon\Carbon::parse($penjualan->due_date);
                    if ($c->lessThan(\Carbon\Carbon::now())) {
                        echo number_format($c->diffInDays(\Carbon\Carbon::now()), 0) . ' Hari';
                    } else {
                        echo '0 Hari';
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    if ($penjualan->contact) {
                        echo $penjualan->contact->company;
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    if ($penjualan->contact) {
                        echo $penjualan->contact->name;
                    }
                    ?>
                </td>
                <td class="text-end">
                    <?= Yii::$app->formatter->asCurrency($penjualan->amount) ?>
                </td>
                <td class="text-end">
                    <?= Yii::$app->formatter->asCurrency($penjualan->biaya_lainnya) ?>
                </td>
                <td class="text-end">
                    <?= Yii::$app->formatter->asCurrency($penjualan->amount_paid) ?>
                </td>
                <td class="text-end">
                    <?= Yii::$app->formatter->asCurrency($penjualan->amount + $penjualan->biaya_lainnya - $penjualan->amount_paid) ?>
                </td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <td colspan="12" class="">
                <b>Faktur Penjualan</b>
            </td>
        </tr>
        <?php

        if (count($fakturPenjualan) == 0) {
            echo '<tr><td colspan="12" class="">Tidak ada data</td></tr>';
        }

        foreach ($fakturPenjualan as $n => $penjualan):
            /* @var $penjualan FakturPenjualan */
            $total += $penjualan->amount;
            $total_paid += $penjualan->amount_paid;
            $total_unpaid += $penjualan->amount + $penjualan->biaya_lainnya - $penjualan->amount_paid;
            $total_ongkir += $penjualan->biaya_lainnya;
        ?>
            <tr class="">
                <td class="text-center"><?= $n + 1 ?></td>
                <td>
                    <div>#<?= $penjualan->no ?></div>
                    <?= $pdf ? $penjualan->getStatusPaymentString() : $penjualan->getStatusPaymentHtml() ?>
                </td>
                <td><?= $penjualan->no_faktur_pajak ?></td>
                <td class="text-center">
                    <?= Yii::$app->formatter->asDate($penjualan->date) ?>
                </td>
                <td class="text-center">
                    <?= Yii::$app->formatter->asDate($penjualan->due_date) ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    $c = \Carbon\Carbon::parse($penjualan->due_date);
                    if ($c->lessThan(\Carbon\Carbon::now())) {
                        echo number_format($c->diffInDays(\Carbon\Carbon::now()), 0) . ' Hari';
                    } else {
                        echo '0 Hari';
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    if ($penjualan->contact) {
                        echo $penjualan->contact->company;
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    if ($penjualan->contact) {
                        echo $penjualan->contact->name;
                    }
                    ?>
                </td>
                <td class="text-end">
                    <?= Yii::$app->formatter->asCurrency($penjualan->amount) ?>
                </td>
                <td class="text-end">
                    <?= Yii::$app->formatter->asCurrency($penjualan->biaya_lainnya) ?>
                </td>
                <td class="text-end">
                    <?= Yii::$app->formatter->asCurrency($penjualan->amount_paid) ?>
                </td>
                <td class="text-end">
                    <?= Yii::$app->formatter->asCurrency($penjualan->amount + $penjualan->biaya_lainnya - $penjualan->amount_paid) ?>
                </td>
            </tr>
        <?php endforeach; ?>


        <tr class="bg-light-primary ">
            <td colspan="8" class="text-end">
                <b>TOTAL</b>
            </td>
            <td class="text-end">
                <b><?= Yii::$app->formatter->asCurrency($total) ?></b>
            </td>
            <td class="text-end">
                <b><?= Yii::$app->formatter->asCurrency($total_ongkir) ?></b>
            </td>
            <td class="text-end">
                <b><?= Yii::$app->formatter->asCurrency($total_paid) ?></b>
            </td>
            <td class="text-end">
                <b><?= Yii::$app->formatter->asCurrency($total_unpaid) ?></b>
            </td>
        </tr>

    </tbody>
    <tfoot>
        <tr class="bg-primary text-white">
            <th colspan="11" class="text-end">TOTAL PIUTANG</th>
            <th class="text-end">
                <?= Yii::$app->formatter->asCurrency($total_unpaid) ?>
            </th>
        </tr>
    </tfoot>
</table>