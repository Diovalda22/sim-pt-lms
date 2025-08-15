<?php

use app\models\Batch;
use app\models\Gudang;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\bootstrap5\Modal;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\SuratJalan $model */
/** @var app\models\SuratJalanProduct $suratJalanProduct */

$this->title = 'Input Daftar Barang';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Surat Jalan', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->no, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$list_gudang = Gudang::find()->all();
?>
<div class="penerimaan-barang-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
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
                    'id',
                    'no',
                    'date:date',
                    'no_surat_jalan',
                    'contact.name:text:Supplier',
                    'fakturPenjualan.no:text:FakturPenjualan',
                    'note:ntext',
                ],
            ]) ?>

        </div>
    </div>
    <?php

    Modal::begin([
        'id' => 'form_tambah_barang',
        'title' => 'Tambah Produk',
        'size' => Modal::SIZE_LARGE
    ]);

    echo $this->render('_form_surat_jalan_product', [
        'model' => $suratJalanProduct
    ]);

    Modal::end();
    ?>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Daftar Barang Diterima
            </h3>
            <div class="block-options">
                <?php if ($model->isBelumDikirim()) : ?>
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                            data-bs-target="#form_tambah_barang">
                        <i class="fa fa-plus"></i> Tambah
                    </button>
                <?php endif; ?>

            </div>
        </div>
        <div class="block-content pb-4">
            <?php if (count($suratJalanProduct->getErrors()) > 0) : ?>
                <div class="alert alert-danger">
                    <?= Html::errorSummary($suratJalanProduct); ?>
                </div>
            <?php endif; ?>

            <?= Html::beginForm() ?>
            <div class="table-responsive mb-4">
                <table class="table table-hover table-bordered table-striped align-middle">
                    <thead class="table-light">
                    <tr>
                        <th style="width: 50px !important;">#</th>
                        <th style="width: 200px !important;">Product</th>
                        <th class="text-center" style="width: 140px !important;">Qty Faktur</th>
                        <th class="text-center" style="width: 140px !important;">Qty Dikirim</th>
                        <th class="text-center" style="width: 140px !important;">Qty Diterima</th>
                        <th class="text-center" style="width: 140px !important;">Qty Kekurangan</th>
                        <th class="text-center" style="width: 190px !important;">Harga (Rp)</th>
                        <th class="text-center" style="width: 190px !important;">Discount (%)</th>
                        <th class="text-center" style="width: 190px !important;">Total (Rp)</th>
                        <th class="text-center" style="width: 90px !important;">Tampil Izin Edar?</th>
                        <th style="width: 200px !important;">Catatan</th>
                        <th style="width: 100px !important;"></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (count($model->suratJalanProducts) == 0) : ?>
                        <tr>
                            <td colspan="12" class="text-center">Tidak ada produk. Silahkan tambahkan produk dengan klik
                                tombol
                                <a class="btn btn-sm btn-success" data-bs-toggle="modal"
                                   data-bs-target="#form_tambah_barang">
                                    <i class="fa fa-plus"></i> Produk
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($model->suratJalanProducts as $index => $sjProduct) :
                        if (empty($sjProduct->price) && $sjProduct->product) {
                            $sjProduct->price = $sjProduct->product->getLastPriceByCustomer($model->contact_id);
                            $sjProduct->calculateAmount();
                        }
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <div style="width: 400px;">
                                    <div class="fw-bold mb-2">
                                        <?= Html::a($sjProduct->product->getFullname(), ['/product/view', 'id'=>$sjProduct->product->id]) ?>
                                    </div>
                                    <div style="">
                                        <div class="mb-1">
                                            <?php
                                            echo Select2::widget([
                                                'name' => 'items[' . $sjProduct->id . '][gudang_id]',
                                                'value' => $sjProduct->gudang_id,
                                                'data' => ArrayHelper::map($list_gudang, 'id', 'fullname'),
                                                'pluginOptions' => [
                                                    'allowClear' => true
                                                ],
                                                'id' => 'item-' . $sjProduct->id . '-gudang_id',
                                                'options' => ['placeholder' => 'Pilih Gudang ...'],
                                            ]) ?>
                                        </div>
                                        <?php
                                        $data_batch = [];
                                        if ($sjProduct->batch) {
                                            $data_batch = [$sjProduct->batch->id => $sjProduct->batch->fullname];
                                        }
                                        if ($sjProduct->gudang_id) {
                                            $data_batch = ArrayHelper::map(Batch::find()->where(['gudang_id' => $sjProduct->gudang_id, 'product_id' => $sjProduct->product_id, 'is_archived' => 0])->all(), 'id', 'fullname');
                                        }

                                        echo DepDrop::widget([
                                            'name' => 'items[' . $sjProduct->id . '][batch_id]',
                                            'value' => $sjProduct->batch_id,
                                            'options' => ['placeholder' => 'Pilih Batch ...'],
                                            'data' => $data_batch,
                                            'type' => DepDrop::TYPE_SELECT2,
                                            'pluginOptions' => [
                                                'depends' => ['item-' . $sjProduct->id . '-gudang_id'],
                                                'placeholder' => 'Select Batch...',
                                                'url' => Url::to(['/batch/list-by-gudang?product_id=' . $sjProduct->product_id]),
                                                'allowClear' => true
                                            ],
                                        ]) ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="width: 120px;">
                                    <?= Html::input('number', 'items[' . $sjProduct->id . '][qty_faktur_penjualan]', $sjProduct->qty_faktur_penjualan, [
                                        'id' => 'qty_faktur_penjualan-' . $sjProduct->id,
                                        'class' => 'form-control',
                                        'readonly' => 1,
                                        'step'=>0.01
                                    ]) ?>
                                </div>
                            </td>
                            <td>
                                <div style="width: 120px;">
                                    <?= Html::input('number', 'items[' . $sjProduct->id . '][qty_dikirim]', $sjProduct->qty_dikirim, [
                                        'id' => 'qty_dikirim-' . $sjProduct->id,
                                        'class' => 'form-control',
                                        'onchange' => 'updateNilaiQtySisa(' . $sjProduct->id . '); updateAmount('.$sjProduct->id.')',
                                        'step'=>0.01
                                        // 'readonly' => $model->isBelumDikirim() ? false : 1
                                    ]) ?>
                                </div>
                            </td>
                            <td>

                                <div style="width: 120px;">
                                    <?= Html::input('number', 'items[' . $sjProduct->id . '][qty_diterima]', $sjProduct->qty_diterima, [
                                        'id' => 'qty_diterima-' . $sjProduct->id,
                                        'class' => 'form-control',
                                        'onchange' => 'updateNilaiQtySisa(' . $sjProduct->id . ')',
                                        'step'=>0.01
                                        // 'readonly' => $model->isBelumDikirim() ? 1 : false
                                    ]) ?>
                                </div>

                            </td>
                            <td>

                                <div style="width: 120px;">
                                    <?= Html::input('number', 'items[' . $sjProduct->id . '][qty_sisa]', $sjProduct->qty_sisa, [
                                        'id' => 'qty_sisa-' . $sjProduct->id,
                                        'class' => 'form-control',
                                        'readonly' => 1,
                                        'onchange' => 'updateAmount(' . $sjProduct->id . ')',
                                        'step'=>0.01
                                    ]) ?>
                                </div>

                            </td>
                            <td>

                                <div style="width: 150px;">
                                    <?= Html::input('number', 'items[' . $sjProduct->id . '][price]', $sjProduct->price, [
                                        'id' => 'price-' . $sjProduct->id,
                                        'class' => 'form-control',
                                        'onchange' => 'updateAmount(' . $sjProduct->id . ')',
                                        'step'=>0.01
                                    ]) ?>

                                </div>
                            </td>
                            <td>
                                <div style="width: 150px;">
                                    <?= Html::input('number', 'items[' . $sjProduct->id . '][discount_percent]', $sjProduct->discount_percent, [
                                        'id' => 'discount_percent-' . $sjProduct->id,
                                        'class' => 'form-control',
                                        'onchange' => 'updateAmount(' . $sjProduct->id . ')',
                                        'step'=>0.01
                                    ]) ?>
                                </div>
                            </td>
                            <td>

                                <div style="width: 150px;">
                                    <?= Html::input('number', 'items[' . $sjProduct->id . '][amount]', $sjProduct->amount, [
                                        'id' => 'amount-' . $sjProduct->id,
                                        'class' => 'form-control',
                                        'readonly' => 1,
                                        'step'=>0.01
                                    ]) ?>
                                </div>

                            </td>
                            <td class="text-center">

                                <div style="width: 90px;">
                                    <?= Html::hiddenInput('items[' . $sjProduct->id . '][is_tampil_izin_edar]',0) ?>
                                    <?= Html::checkbox('items[' . $sjProduct->id . '][is_tampil_izin_edar]', $sjProduct->is_tampil_izin_edar, [
                                        'class' => 'form-check-input',
                                    ]) ?>
                                </div>
                            </td>
                            <td>


                                <div style="width: 200px;">
                                    <?= Html::textarea('items[' . $sjProduct->id . '][note]', $sjProduct->note, [
                                        'class' => 'form-control',
                                        'rows' => 1,
                                    ]) ?>
                                </div>

                            </td>
                            <td>
                                <?php if ($model->isBelumDikirim()) : ?>
                                    <button type="submit" class="btn btn-danger btn-sm" name="act_delete"
                                            value="<?= $sjProduct->id ?>">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info">
                <h6>Keterangan :</h6>
                <ol class="mb-0">
                    <li>Masukan nilai harga jual & discount bila Surat Jalan dibuat sebelum Faktur Pejualan</li>
                    <li>Secara default, harga jual menggunakan harga jual umum faktur penjualan</li>
                    <li>Harap untuk mengisi qty diterima agar sistem mengetahui dan membuat transaksi stock keluar
                        barang di gudang
                    </li>
                </ol>
            </div>
            <div>
                <button class="btn btn-primary" type="submit">
                    <i class="fa fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
            <?= Html::endForm(); ?>
        </div>
    </div>

    <script>
        function getQtyDikirim(id) {
            return document.getElementById("qty_dikirim-" + id)
        }

        function getQtyDiterima(id) {
            return document.getElementById("qty_diterima-" + id)
        }

        function getQtySisa(id) {
            return document.getElementById("qty_sisa-" + id)
        }

        function getPrice(id) {
            return document.getElementById("price-" + id)
        }

        function getDiscount(id) {
            return document.getElementById("discount_percent-" + id)
        }

        function getAmount(id) {
            return document.getElementById("amount-" + id)
        }

        function parseNumber(n) {
            return parseFloat(n) || 0;
        }

        function updateNilaiQtySisa(id) {
            const qty_dikirim = getQtyDikirim(id);
            const qty_diterima = getQtyDiterima(id);
            const qty_sisa = getQtySisa(id);

            if (qty_dikirim && qty_diterima && qty_sisa) {
                qty_sisa.value = parseNumber(qty_dikirim.value) - parseNumber(qty_diterima.value)
            }
        }

        function updateAmount(id) {
            const price = getPrice(id)
            const discount = getDiscount(id)
            const amount = getAmount(id)
            const qtyDikirim = getQtyDikirim(id);

            if (price && discount && amount && qtyDikirim) {
                amount.value = (
                        parseNumber(price.value) -
                        (parseNumber(price.value) *
                            parseNumber(discount.value) / 100)
                    ) *
                    parseNumber(qtyDikirim.value)
            }
        }
    </script>
</div>