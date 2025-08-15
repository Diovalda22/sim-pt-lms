<?php

use kartik\date\DatePicker;
use yii\bootstrap5\Modal;
use yii\bootstrap5\Html;
use yii\helpers\Url;
use yii\web\YiiAsset;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\PenerimaanBarang $model */
/** @var app\models\PenerimaanBarangProduct $penerimaanBarangProduct */

$this->title = 'Input Daftar Barang : ' . $model->no;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Penerimaan Barang', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
YiiAsset::register($this);
?>
<div class="penerimaan-barang-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= Url::to(['view', 'id' => $model->id]) ?>" class="btn btn-secondary btn-sm">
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
                    'purchaseOrder.no:text:Purchase Order',
                    'nama_pengirim',
                    'no_hp_pengirim',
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

    echo $this->render('_form_penerimaan_barang_product', [
        'model' => $penerimaanBarangProduct,
        'penerimaanBarang' => $model
    ]);

    Modal::end();
    ?>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Daftar Barang Diterima
            </h3>
            <div class="block-options">
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                        data-bs-target="#form_tambah_barang">
                    <i class="fa fa-plus"></i> Tambah
                </button>

            </div>
        </div>
        <div class="block-content pb-4">
            <?php if (count($penerimaanBarangProduct->getErrors()) > 0): ?>
                <div class="alert alert-danger">
                    <?= Html::errorSummary($penerimaanBarangProduct); ?>
                </div>
            <?php endif; ?>

            <?= Html::beginForm() ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th width="250">Product</th>
                        <th width="250">SN</th>
                        <th width="250">Tanggal Produksi</th>
                        <th width="250">Exp. Date</th>
                        <th>Qty Faktur</th>
                        <th>Qty Diterima</th>
                        <th>Qty Kekurangan</th>
                        <th>Catatan</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (count($model->penerimaanBarangProducts) == 0): ?>
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada produk. Silahkan tambahkan produk dengan klik
                                tombol +Tambah
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($model->penerimaanBarangProducts as $index => $pbProduct): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <a href="<?= Url::to(['/product/view', 'id'=>$pbProduct->product_id]) ?>">
                                <div style="width: 200px">
                                    <div class="fw-semibold"><?= $pbProduct->product->sku ?></div>
                                    <div><?= $pbProduct->product->name ?></div>
                                    <div><?= $pbProduct->product->izin_edar ?></div>
                                </div>
                                </a>
                            </td>
                            <td>
                                <div style="width: 200px">
                                    <?= Html::input('text', 'items[' . $pbProduct->id . '][serial_number]', $pbProduct->serial_number, [
                                        'id' => 'serial_number-' . $pbProduct->id,
                                        'class' => 'form-control',
                                    ]) ?>
                                </div>
                            </td>
                            <td>
                                <div style="width: 250px">
                                    <?= DatePicker::widget(
                                        [
                                            'name' => 'items[' . $pbProduct->id . '][tanggal_produksi]',
                                            'value' => $pbProduct->tanggal_produksi,
                                            'id' => 'tanggal_produksi-' . $pbProduct->id,
                                            'pluginOptions' => [
                                                'autoclose' => true,
                                                'format' => 'yyyy-mm-dd',
                                                'todayBtn' => true,
                                                'todayHighlight' => true,
                                            ],
                                        ]) ?>
                                </div>
                            </td>
                            <td>
                                <div style="width: 250px">
                                    <?= DatePicker::widget(
                                        [
                                            'name' => 'items[' . $pbProduct->id . '][expired_date]',
                                            'value' => $pbProduct->expired_date,
                                            'id' => 'expired_date-' . $pbProduct->id,
                                            'pluginOptions' => [
                                                'autoclose' => true,
                                                'format' => 'yyyy-mm-dd',
                                                'todayBtn' => true,
                                                'todayHighlight' => true,
                                            ],
                                        ]) ?>
                                </div>
                            </td>
                            <td>
                                <div style="width: 150px">
                                <?= Html::input('number', 'items[' . $pbProduct->id . '][qty_faktur]', $pbProduct->qty_faktur, [
                                    'id' => 'qty_faktur-' . $pbProduct->id,
                                    'class' => 'form-control',
                                    'readonly' => 1,
                                    'step'=>0.01
                                ]) ?>
                                </div>
                            </td>
                            <td>
                                <div style="width: 150px">
                                <?= Html::input('number', 'items[' . $pbProduct->id . '][qty_diterima]', $pbProduct->qty_diterima, [
                                    'id' => 'qty_diterima-' . $pbProduct->id,
                                    'class' => 'form-control',
                                    'step'=>0.01,
                                    'onchange' => 'updateNilaiQtySisa(' . $pbProduct->id . ')'
                                ]) ?>
                                </div>
                            </td>
                            <td>
                                <div style="width: 150px">
                                <?= Html::input('number', 'items[' . $pbProduct->id . '][qty_sisa]', $pbProduct->qty_sisa, [
                                    'id' => 'qty_sisa-' . $pbProduct->id,
                                    'step'=>0.01,
                                    'class' => 'form-control',
                                    'readonly' => 1
                                ]) ?>
                                </div>
                            </td>
                            <td>
                                <div style="width: 250px">
                                <?= Html::textarea('items[' . $pbProduct->id . '][note]', $pbProduct->note, [
                                    'class' => 'form-control',
                                    'step'=>0.01,
                                    'rows' => 1
                                ]) ?>
                                </div>
                            </td>
                            <td>
                                <button type="submit" class="btn btn-danger btn-sm" name="act_delete"
                                        value="<?= $pbProduct->id ?>">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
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
        function getQtyFaktur(id) {
            return document.getElementById("qty_faktur-" + id)
        }

        function getQtyDiterima(id) {
            return document.getElementById("qty_diterima-" + id)
        }

        function getQtySisa(id) {
            return document.getElementById("qty_sisa-" + id)
        }

        function updateNilaiQtySisa(id) {
            const qty_faktur = getQtyFaktur(id);
            const qty_diterima = getQtyDiterima(id);
            const qty_sisa = getQtySisa(id);

            if (qty_faktur && qty_diterima && qty_sisa) {
                if (parseFloat(qty_faktur.value) !== 0) {
                    qty_sisa.value = parseFloat(qty_faktur.value) - parseFloat(qty_diterima.value)
                }
            }
        }
    </script>
</div>