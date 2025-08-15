<?php

use app\models\Contact;
use app\models\FakturPembelian;


/* @var $supplier_id string */
/* @var $company_id string */
/* @var $fakturPembelian FakturPembelian[] */
/* @var $fakturPembelianJatuhTempo FakturPembelian[] */

if (!isset($pdf)) {
    $pdf = false;
}

$supplier = Contact::findOne($supplier_id);

?>

<?php
if ($pdf) {
?>
    <h2>Laporan Hutang</h2>

    <div style="margin-bottom: 14px; border-bottom: 0.3px solid #000; padding-bottom: 10px;">
        Supplier :
        <b><?= $supplier ? $supplier->name : 'Semua' ?></b>
    </div>
<?php } ?>

<?php if (!$supplier && !$company_id) {
?>
    <?php if ($pdf): ?>
        <h4 class="mb-2">Daftar Supplier :</h4>
    <?php else: ?>
        <h5 class="mb-2">Daftar Supplier :</h5>
    <?php endif; ?>
    <table class="table table-hover mb-4">

        <thead>
            <tr>
                <th class="text-center" align="center" width="50">#</th>
                <th>Supplier</th>
                <th>NPWP</th>
                <th>Phone</th>
                <th>Email</th>
                <th class="text-end" align="right" width="160">Hutang</th>
                <th class="text-end" align="right" width="160">Terbayar</th>
                <th class="text-end" align="right" width="160">Sisa</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            $total_terbayar = 0;
            $total_sisa = 0;

            foreach (Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all() as $n => $supplier) {
                /* @var $supplier Contact */
                // $hutang = FakturPembelian::find()->where(['contact_id' => $supplier->id])
                //     ->andWhere(['!=', 'status_payment', FakturPembelian::STATUS_PAYMENT_PAID])
                //     ->sum('amount');
                // $paid = FakturPembelian::find()->where(['contact_id' => $supplier->id])
                //     ->andWhere(['!=', 'status_payment', FakturPembelian::STATUS_PAYMENT_PAID])
                //     ->sum('amount_paid');
                $hutang = FakturPembelian::find()->where(['contact_id' => $supplier->id])
                    ->select([
                        'faktur_pembelian.*',
                        '(SELECT SUM(amount) FROM faktur_pembelian_payment WHERE faktur_pembelian_id = faktur_pembelian.id AND date <= "' . $date . '") AS current_amount_paid'
                    ])
                    ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
                    ->andWhere('date <= :date', ['date' => $date])
                    ->sum('amount+ongkir');

                $paid = FakturPembelian::find()->where(['contact_id' => $supplier->id])
                    ->select([
                        'faktur_pembelian.*',
                        '(SELECT SUM(amount) FROM faktur_pembelian_payment WHERE faktur_pembelian_id = faktur_pembelian.id AND date <= "' . $date . '") AS current_amount_paid'
                    ])
                    ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
                    ->andWhere('date <= :date', ['date' => $date])
                    ->sum('current_amount_paid');
                $sisa = $hutang - $paid;

                $total += $hutang;
                $total_terbayar += $paid;
                $total_sisa += $sisa;
            ?>
                <tr>
                    <td class="text-center" align="center"><?= $n + 1 ?></td>
                    <td><?= $supplier->name ?></td>
                    <td><?= $supplier->npwp ?></td>
                    <td><?= $supplier->phone ?></td>
                    <td><?= $supplier->email ?></td>
                    <td class="text-end" align="right"><?= Yii::$app->formatter->asCurrency($hutang) ?></td>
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
    <h4 class="mb-2">Daftar Hutang :</h4>
<?php else: ?>
    <h5 class="mb-2">Daftar Hutang :</h5>
<?php endif; ?>
<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th class="text-center" align="center" width="50">#</th>
            <th>NO. FAKTUR</th>
            <th>NO. FAKTUR PAJAK</th>
            <th class="text-center" align="center">Date</th>
            <th class="text-center" align="center">Due Date</th>
            <th class="text-center" align="center">Umur Keterlambatan</th>
            <th class="text-center" align="center">Company</th>
            <th class="text-center" align="center">Contact</th>
            <th class="text-center" align="center">NPWP</th>
            <th class="text-end" align="right" width="160">Total</th>
            <th class="text-end" align="right" width="160">Ongkir</th>
            <th class="text-end" align="right" width="160">Terbayar</th>
            <th class="text-end" align="right" width="160">Belum Terbayar</th>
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
            <td colspan="13">
                <b>Faktur Pembelian Jatuh Tempo</b>
            </td>
        </tr>
        <?php
        if (count($fakturPembelianJatuhTempo) == 0) {
            echo '<tr><td colspan="12" class="">Tidak ada data</td></tr>';
        }

        foreach ($fakturPembelianJatuhTempo as $n => $pembelian):
            /* @var $pembelian FakturPembelian */
            $total += $pembelian->amount - $pembelian->ongkir;
            $total_paid += $pembelian->amount_paid;
            $total_unpaid += $pembelian->amount - $pembelian->amount_paid;
            $total_ongkir += $pembelian->ongkir;
        ?>
            <tr>
                <td class="text-center" align="center"><?= $n + 1 ?></td>
                <td>
                    <div>#<?= $pembelian->no ?></div>
                    <?= $pdf ? $pembelian->getStatusPaymentString() : $pembelian->getStatusPaymentHtml() ?>
                </td>
                <td>
                    <?= $pembelian->no_faktur_pajak ?>
                </td>
                <td class="text-center" align="center">
                    <?= Yii::$app->formatter->asDate($pembelian->date) ?>
                </td>
                <td class="text-center" align="center">
                    <?= Yii::$app->formatter->asDate($pembelian->due_date) ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    $c = \Carbon\Carbon::parse($pembelian->due_date);
                    if ($c->lessThan(\Carbon\Carbon::now())) {
                        echo number_format($c->diffInDays(\Carbon\Carbon::now()), 0) . ' Hari';
                    } else {
                        echo '0 Hari';
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    if ($pembelian->contact) {
                        echo $pembelian->contact->company;
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    if ($pembelian->contact) {
                        echo $pembelian->contact->name;
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?= $pembelian->contact ? $pembelian->contact->npwp : '-' ?>
                </td>
                <td class="text-end" align="right">
                    <?= Yii::$app->formatter->asCurrency($pembelian->amount - $pembelian->ongkir) ?>
                </td>
                <td class="text-end" align="right">
                    <?= Yii::$app->formatter->asCurrency($pembelian->ongkir) ?>
                </td>
                <td class="text-end" align="right">
                    <?= Yii::$app->formatter->asCurrency($pembelian->amount_paid) ?>
                </td>
                <td class="text-end" align="right">
                    <?= Yii::$app->formatter->asCurrency($pembelian->amount - $pembelian->amount_paid) ?>
                </td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <td colspan="13">
                <b>Faktur Pembelian</b>
            </td>
        </tr>
        <?php

        if (count($fakturPembelian) == 0) {
            echo '<tr><td colspan="12">Tidak ada data</td></tr>';
        }

        foreach ($fakturPembelian as $n => $pembelian):
            /* @var $pembelian FakturPembelian */
            $total += $pembelian->amount - $pembelian->ongkir;
            $total_paid += $pembelian->amount_paid;
            $total_unpaid += $pembelian->amount - $pembelian->amount_paid;
            $total_ongkir += $pembelian->ongkir;
        ?>
            <tr>
                <td class="text-center" align="center"><?= $n + 1 ?></td>
                <td>
                    <div>#<?= $pembelian->no ?></div>
                    <?= $pdf ? $pembelian->getStatusPaymentString() : $pembelian->getStatusPaymentHtml() ?>
                </td>
                <td>
                    <?= $pembelian->no_faktur_pajak ?>
                </td>
                <td class="text-center" align="center">
                    <?= Yii::$app->formatter->asDate($pembelian->date) ?>
                </td>
                <td class="text-center" align="center">
                    <?= Yii::$app->formatter->asDate($pembelian->due_date) ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    $c = \Carbon\Carbon::parse($pembelian->due_date);
                    if ($c->lessThan(\Carbon\Carbon::now())) {
                        echo number_format($c->diffInDays(\Carbon\Carbon::now()), 0) . ' Hari';
                    } else {
                        echo '0 Hari';
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    if ($pembelian->contact) {
                        echo $pembelian->contact->company;
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?php
                    if ($pembelian->contact) {
                        echo $pembelian->contact->name;
                    }
                    ?>
                </td>
                <td class="text-center" align="center">
                    <?= $pembelian->contact ? $pembelian->contact->npwp : '-' ?>
                </td>
                <td class="text-end" align="right">
                    <?= Yii::$app->formatter->asCurrency($pembelian->amount - $pembelian->ongkir) ?>
                </td>
                <td class="text-end" align="right">
                    <?= Yii::$app->formatter->asCurrency($pembelian->ongkir) ?>
                </td>
                <td class="text-end" align="right">
                    <?= Yii::$app->formatter->asCurrency($pembelian->amount_paid) ?>
                </td>
                <td class="text-end" align="right">
                    <?= Yii::$app->formatter->asCurrency($pembelian->amount - $pembelian->amount_paid) ?>
                </td>
            </tr>
        <?php endforeach; ?>


        <tr class="bg-light-primary">
            <td colspan="9" class="text-end" align="right">
                <b>TOTAL</b>
            </td>
            <td class="text-end" align="right">
                <b><?= Yii::$app->formatter->asCurrency($total) ?></b>
            </td>
            <td class="text-end" align="right">
                <b><?= Yii::$app->formatter->asCurrency($total_ongkir) ?></b>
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
            <th colspan="11" class="text-end text-white" align="right">TOTAL HUTANG</th>
            <th class="text-end text-white" align="right">
                <?= Yii::$app->formatter->asCurrency($total_unpaid) ?>
            </th>
        </tr>
    </tfoot>
</table>