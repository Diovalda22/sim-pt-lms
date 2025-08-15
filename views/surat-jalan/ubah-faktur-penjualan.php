<?php

/* @var $surat_jalans SuratJalan[] */

use app\models\Contact;
use app\models\SuratJalan;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Ubah Surat Jalan menjadi Faktur Penjualan';
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'Surat Jalan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="surat-jalan-create">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
        <div class="block-content pb-4">
            <?= Html::beginForm(Url::to(['ubah-faktur-penjualan']), 'GET'); ?>


            <h5 class="mb-2">Filter</h5>
            <div class="row mb-2">
                <div class="col-md-3">
                    <label class="form-label">Customer</label>
                    <?= Select2::widget([
                        'name' => 'contact_id',
                        'value' => Yii::$app->request->get('contact_id'),
                        'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all(), 'id', 'name'),
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                        'options' => ['placeholder' => 'Pilih Contact Customer ...'],
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <?= Select2::widget([
                        'name' => 'type',
                        'value' => Yii::$app->request->get('type'),
                        'data' => SuratJalan::getTypeList(),
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                        'options' => ['placeholder' => 'Pilih Type ...'],
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <?= DatePicker::widget([
                        'name' => 'date_start',
                        'value' => Yii::$app->request->get('date_start'),
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayBtn' => true,
                            'todayHighlight' => true,
                        ],
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <?= DatePicker::widget([
                        'name' => 'date_end',
                        'value' => Yii::$app->request->get('date_end'),
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayBtn' => true,
                            'todayHighlight' => true,
                        ],
                    ]) ?>
                </div>


            </div>

            <div>
                <button class="btn btn-primary" type="submit">
                    <i class="fa fa-save"></i> Filter
                </button>
            </div>
            <?= Html::endForm() ?>
            <br/>
            <h5 class="mb-2">Daftar Surat Jalan :</h5>
            <?= Html::beginForm(Url::current(), 'POST'); ?>

            <table class="table table-hover align-middle table-bordered">
                <thead class="align-middle text-center table-light">
                <tr>
                    <th rowspan="2">
                        <input type="checkbox" class="form-check-input" id="checkall"/>
                    </th>
                    <th rowspan="2">No.</th>
                    <th rowspan="2">Tanggal</th>
                    <th rowspan="2">Type</th>
                    <th rowspan="2">Customer</th>
                    <th colspan="5">Detail Barang</th>
                </tr>
                <tr>
                    <th>Product</th>
                    <th>Qty Kirim</th>
                    <th>Harga</th>
                    <th>Discount</th>
                    <th>Total</th>
                </tr>
                </thead>
                <tbody>
                <?php

                if (count($surat_jalans) == 0) {
                    ?>
                    <tr>
                        <td colspan="10" class="text-center">Tidak ada data</td>
                    </tr>
                    <?php
                } else {
                    foreach ($surat_jalans as $surat_jalan) {
                        $rows = count($surat_jalan->suratJalanProducts);
                        ?>
                        <tr class="text-center">
                            <td rowspan="<?= $rows ?>">
                                <input type="checkbox" name="surat_jalan[]" value="<?= $surat_jalan->id ?>"
                                       class="form-check-input sj-check"/>
                            </td>
                            <td rowspan="<?= $rows ?>"><?= Html::a($surat_jalan->no, ['view', 'id' => $surat_jalan->id]) ?></td>
                            <td rowspan="<?= $rows ?>"><?= Yii::$app->formatter->asDAte($surat_jalan->date) ?></td>
                            <td rowspan="<?= $rows ?>"><?= $surat_jalan->getTypeString() ?></td>
                            <td rowspan="<?= $rows ?>"><?= $surat_jalan->contact->getFullname() ?></td>
                            <?php
                            $firstItem = isset($surat_jalan->suratJalanProducts[0]) ? $surat_jalan->suratJalanProducts[0] : null;
                            if ($firstItem) {
                                ?>
                                <td><?= Html::a($firstItem->product->getFullname(), ['/product/view', 'id'=>$firstItem->product->id]) ?></td>
                                <td><?= $firstItem->qty_dikirim ?></td>
                                <td><?= Yii::$app->formatter->asCurrency($firstItem->price) ?></td>
                                <td><?= ((float)$firstItem->discount_percent) . '%' ?></td>
                                <td><?= Yii::$app->formatter->asCurrency($firstItem->amount) ?></td>
                                <?php
                            }
                            ?>
                        </tr>
                        <?php
                        if ($rows > 1) {
                            foreach ($surat_jalan->suratJalanProducts as $n => $suratJalanProduct) {
                                if ($n == 0) continue;
                                ?>
                                <tr class="text-center">
                                    <td><?= Html::a($suratJalanProduct->product->getFullname(), ['/product/view', 'id'=>$suratJalanProduct->product->id]) ?></td>
                                    <td><?= $suratJalanProduct->qty_dikirim ?></td>
                                    <td><?= Yii::$app->formatter->asCurrency($suratJalanProduct->price) ?></td>
                                    <td><?= ((float)$suratJalanProduct->discount_percent) . '%' ?></td>
                                    <td><?= Yii::$app->formatter->asCurrency($suratJalanProduct->amount) ?></td>
                                </tr>
                                <?php
                            }
                        }
                    }
                }
                ?>
                </tbody>
            </table>

            <div class="alert alert-info">
                <h6 class="mb-2">Informasi</h6>
                <ol class="mb-0">
                    <li>Customer wajib di pilih sebelum submit</li>
                    <li>Data yang tampil di atas adalah data surat jalan yang belum memiliki faktur penjualan.</li>
                    <li>Setiap Surat Jalan yang di pilih akan di ubah menjadi 1 faktur penjualan</li>
                    <li>Bila harga produk tidak di isi, maka sistem akan membuat harga di faktur penjualan sesuai harga jual terkahir</li>
                    <li>User akan di arahkan ke form edit faktur penjualan setelah selesai</li>
                </ol>
            </div>

            <div>
                <button class="btn btn-primary" type="submit">
                    <i class="fa fa-save"></i> Buat Faktur Penjualan
                </button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>


<script>
    const el_check = document.getElementById("checkall")
    const all_sj_check = document.querySelectorAll(".sj-check")
    el_check.addEventListener("click", () => {
        all_sj_check.forEach(e => {
            e.checked = el_check.checked;
        })
    })
</script>