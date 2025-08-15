<?php

use app\models\Kas;
use app\models\KategoriTransaksi;
use app\models\Option;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$this->title = 'Setting';

?>



<?php echo Html::beginForm() ?>

<div class="card card-body mb-3">
    <div class="row">
        <div class="col-md-4">

            <h4>Setting Kas untuk Pembayaran</h4>

            <div class="form-group mb-3">
                <label for="<?= Option::METHOD_CASH_KAS_ID ?>">Kas - Pembayaran Tunai</label>
                <?php echo Select2::widget([
                    'id' => Option::METHOD_CASH_KAS_ID,
                    'value' => Option::get(Option::METHOD_CASH_KAS_ID),
                    'name' => 'option[' . Option::METHOD_CASH_KAS_ID . ']',
                    'data' => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                ]) ?>
            </div>


            <div class="form-group mb-3">
                <label for="<?= Option::METHOD_TRANSFER_KAS_ID ?>">Kas - Pembayaran Transfer</label>
                <?php echo Select2::widget([
                    'id' => Option::METHOD_TRANSFER_KAS_ID,
                    'value' => Option::get(Option::METHOD_TRANSFER_KAS_ID),
                    'name' => 'option[' . Option::METHOD_TRANSFER_KAS_ID . ']',
                    'data' => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                ]) ?>
            </div>


            <div class="form-group mb-3">
                <label for="<?= Option::METHOD_TRANSFER_EDC_KAS_ID ?>">Kas - Pembayaran EDC</label>
                <?php echo Select2::widget([
                    'id' => Option::METHOD_TRANSFER_EDC_KAS_ID,
                    'value' => Option::get(Option::METHOD_TRANSFER_EDC_KAS_ID),
                    'name' => 'option[' . Option::METHOD_TRANSFER_EDC_KAS_ID . ']',
                    'data' => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                ]) ?>
            </div>


            <div class="form-group mb-3">
                <label for="<?= Option::METHOD_TRANSFER_QRIS_KAS_ID ?>">Kas - Pembayaran QRIS</label>
                <?php echo Select2::widget([
                    'id' => Option::METHOD_TRANSFER_QRIS_KAS_ID,
                    'value' => Option::get(Option::METHOD_TRANSFER_QRIS_KAS_ID),
                    'name' => 'option[' . Option::METHOD_TRANSFER_QRIS_KAS_ID . ']',
                    'data' => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                ]) ?>
            </div>


            <div class="form-group mb-3">
                <label for="<?= Option::METHOD_GIRO_KAS_ID ?>">Kas - Pembayaran Giro</label>
                <?php echo Select2::widget([
                    'id' => Option::METHOD_GIRO_KAS_ID,
                    'value' => Option::get(Option::METHOD_GIRO_KAS_ID),
                    'name' => 'option[' . Option::METHOD_GIRO_KAS_ID . ']',
                    'data' => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                ]) ?>
            </div>
        </div>

        <div class="col-md-4">

            <h4>Setting Kategori Transaksi</h4>

            <div class="form-group mb-3">
                <label for="<?= Option::KATEGORI_TRANSAKSI_FAKTUR_PEMBELIAN_PAYMENT ?>">
                    Kategori Transaksi Untuk Faktur Pembelian
                </label>
                <?php echo Select2::widget([
                    'id' => Option::KATEGORI_TRANSAKSI_FAKTUR_PEMBELIAN_PAYMENT,
                    'value' => Option::get(Option::KATEGORI_TRANSAKSI_FAKTUR_PEMBELIAN_PAYMENT),
                    'name' => 'option[' . Option::KATEGORI_TRANSAKSI_FAKTUR_PEMBELIAN_PAYMENT . ']',
                    'data' => ArrayHelper::map(KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENGELUARAN])->all(), 'id', 'name'),
                ]) ?>
            </div>
            <div class="form-group mb-3">
                <label for="<?= Option::KATEGORI_TRANSAKSI_FAKTUR_PENJUALAN_PAYMENT ?>">
                    Kategori Transaksi Untuk Faktur Penjualan
                </label>
                <?php echo Select2::widget([
                    'id' => Option::KATEGORI_TRANSAKSI_FAKTUR_PENJUALAN_PAYMENT,
                    'value' => Option::get(Option::KATEGORI_TRANSAKSI_FAKTUR_PENJUALAN_PAYMENT),
                    'name' => 'option[' . Option::KATEGORI_TRANSAKSI_FAKTUR_PENJUALAN_PAYMENT . ']',
                    'data' => ArrayHelper::map(KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENDAPATAN])->all(), 'id', 'name'),
                ]) ?>
            </div>
            <div class="form-group mb-3">
                <label for="<?= Option::KATEGORI_TRANSAKSI_CUSTOMER_RETUR ?>">
                    Kategori Transaksi Untuk Customer Retur
                </label>
                <?php echo Select2::widget([
                    'id' => Option::KATEGORI_TRANSAKSI_CUSTOMER_RETUR,
                    'value' => Option::get(Option::KATEGORI_TRANSAKSI_CUSTOMER_RETUR),
                    'name' => 'option[' . Option::KATEGORI_TRANSAKSI_CUSTOMER_RETUR . ']',
                    'data' => ArrayHelper::map(KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENGELUARAN])->all(), 'id', 'name'),
                ]) ?>
            </div>
        </div>
    </div>
</div>

<?php echo Html::submitButton('Simpan Pengaturan', [
    'class' => 'btn btn-primary'
]) ?>


<?php echo Html::endForm() ?>
