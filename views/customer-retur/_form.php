<?php

use app\models\Contact;
use app\models\CustomerReturItem;
use app\models\FakturPenjualan;
use app\models\JenisPajak;
use app\models\Kas;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\bootstrap5\Modal;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\CustomerRetur $model */
/** @var app\models\CustomerReturItem $modelItem */
/** @var kartik\form\ActiveForm $form */
?>

<div class="customer-retur-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'no')->textInput(['maxlength' => true, 'readonly' => 1]) ?>
    <?= $form->field($model, 'date')->widget(DatePicker::class, [
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd',
            'todayBtn' => true,
            'todayHighlight' => true
        ],
    ]) ?>
    <div class="row">
        <div class="col-md-6">
            <?php
            echo $form->field($model, 'contact_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all(), 'id', 'name'),
                'pluginOptions' => [
                    'allowClear' => true,
                    'dropdownParent' => '#form_tambah'
                ],
                'options' => ['placeholder' => 'Pilih Contact Customer ...'],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?php

            $data_faktur_penjualan = [];
            if (!$model->isNewRecord && $model->fakturPenjualan) {
                $data_faktur_penjualan = [$model->fakturPenjualan->id => $model->fakturPenjualan->fullname];
            }
            if ($model->contact_id) {
                $data_faktur_penjualan = ArrayHelper::map(FakturPenjualan::find()->where(['contact_id' => $model->contact_id])->all(), 'id', 'fullname');
            }


            echo $form->field($model, 'faktur_penjualan_id')->widget(DepDrop::class, [
                'options' => ['placeholder' => 'Pilih Faktur Penjualan ...'],
                'data' => $data_faktur_penjualan,
                'type' => DepDrop::TYPE_SELECT2,
                'pluginOptions' => [
                    'depends' => ['customerretur-contact_id'],
                    'placeholder' => 'Pilih Faktur Penjualan ...',
                    'url' => Url::to(['/faktur-penjualan/list-by-contact']),
                    'allowClear' => true,
                    'dropdownParent' => '#form_tambah'
                ],
            ]) ?>
        </div>
    </div>


    <div class="row">
        <div class="col-md-4">
            <?php
            echo $form->field($model, 'jenis_pajak_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(JenisPajak::find()->all(), 'id', 'fullname'),
                'pluginOptions' => [
                    'allowClear' => true,
                ],
                'options' => ['placeholder' => 'Pilih jenis Pajak ...'],
            ])->hint("Kosongi bila tidak berpajak") ?>
        </div>
        <div class="col-md-4">
            <?php
            echo $form->field($model, 'kas_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                'pluginOptions' => [
                    'allowClear' => true,
                ],
                'options' => ['placeholder' => 'Pilih Buku Kas ...'],
            ])->hint("Isi bila ada transaksi yang berjenis pengembalian tunai") ?>
        </div>
    </div>


    <?php //= $form->field($model, 'retur_amount')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'ganti_amount_cash')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'ganti_amount_product')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'ganti_amount')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'jenis_pajak_id')->textInput() ?>

    <?php //= $form->field($model, 'tax_percent')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'tax_total')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>


    <table class="table table-sm table-bordered table-hover">
        <thead class="table-light ">
        <tr>
            <th class="text-center">#</th>
            <th class="text-start">Item Retur</th>
            <th class="text-start">Pengganti</th>
            <th class="text-end">Nilai</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($model->customerReturItems as $index => $cRitem):
            ?>
            <tr id="row-<?= $cRitem->id ?>">
                <td class="text-center"><?= $index + 1 ?></td>
                <td class="text-start">
                    <div class="fw-semibold">
                        <?= Html::a($cRitem->product->getFullname(), ['/product/view', 'id'=>$cRitem->product->id]) ?>
                    </div>
                    <div>
                        Qty Bagus :
                        <?= $cRitem->qty_bagus ?>
                    </div>
                    <div>
                        Qty Rusak :
                        <?= $cRitem->qty_rusak ?>
                    </div>
                    <div class="fs-sm text-muted">
                        <?= $cRitem->catatan ?>
                    </div>
                </td>
                <td class="text-start">
                    <div>
                        Jenis
                        : <?= $cRitem->jenis_retur == CustomerReturItem::JENIS_RETUR_TUNAI ? 'Tunai' : "Ganti Barang" ?>
                    </div>
                    <?php if ($cRitem->jenis_retur == CustomerReturItem::JENIS_RETUR_BARANG) { ?>
                        <div>
                            Product : <span class="fw-semibold">
                                <?= $cRitem->gantiProduct->getFullname() ?>
                            </span>
                        </div>
                        <div>
                            Qty Retur : <span class="fw-semibold"><?= $cRitem->ganti_qty ?></span>
                        </div>
                        <div class="fs-sm text-muted">
                            Gudang : <?= $cRitem->gantiGudang->getFullname() ?>
                        </div>
                        <div class="fs-sm text-muted">
                            Batch : <?= $cRitem->gantiBatch->getFullname() ?>
                        </div>
                    <?php } else { ?>
                        <div>
                            Tunai : <?= Yii::$app->formatter->asCurrency($cRitem->ganti_tunai) ?>
                        </div>
                    <?php } ?>
                </td>
                <td class="text-end">
                    <?php if ($cRitem->jenis_retur == CustomerReturItem::JENIS_RETUR_BARANG) { ?>
                        <?= Yii::$app->formatter->asCurrency($cRitem->getProductAmount()) ?>

                    <?php } else { ?>
                        <?= Yii::$app->formatter->asCurrency($cRitem->getTunaiAmount()) ?>
                    <?php } ?>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteItem('<?= $cRitem->id ?>')">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light">
        <tr>
            <th colspan="3">SUB TOTAL</th>
            <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->ganti_amount) ?></th>
            <th></th>
        </tr>
        <tr>
            <th colspan="3">TOTAL PAJAK DIMINTA
                KEMBALI <?= $model->jenisPajak ? '(' . $model->tax_percent . ' %)' : '' ?></th>
            <td class="text-end"><?= Yii::$app->formatter->asCurrency($model->tax_total) ?></td>
            <th></th>
        </tr>
        <tr>
            <th colspan="3">TOTAL</th>
            <th class="text-end"><?= Yii::$app->formatter->asCurrency($model->amount) ?></th>
            <th></th>
        </tr>
        </tfoot>
    </table>

    <div class="d-flex gap-2 justify-content-between">
        <div>
            <?= Html::button('<i class="fa fa-plus"></i> Tambah Item', [
                'class' => 'btn btn-primary',
                'type' => 'button',
                'data-bs-toggle' => "modal",
                'data-bs-target' => "#form_tambah_item"
            ]) ?>
            <?= Html::submitButton('Save', ['class' => 'btn btn-success', 'id' => 'save-button']) ?>
        </div>
        <div>
            <?= Html::button('<i class="fa fa-print"></i> Simpan & Cetak', [
                'class' => 'btn btn-info',
                'type' => 'submit',
                'name' => 'print',
                'value' => 1,
            ]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php

Modal::begin([
    'id' => 'form_tambah_item',
    'title' => 'Form Tambah Item',
    'size' => Modal::SIZE_LARGE,
    'options' => [
        'tabindex' => false
    ]
]);

echo $this->render('_form_add_item', [
    'model' => $modelItem,
    'customerRetur' => $model,
]);

Modal::end();
?>


<script>
    function getElRow(id) {
        return document.getElementById("row-" + id)
    }

    function deleteItem(id) {
        if (confirm('Apakah anda yakin ingin menghapus data ini?')) {
            fetch("<?= Url::to(['delete-item'], true) ?>?id=" + id, {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                },
            })
                .then(res => res.json())
                .then((data) => {
                    if (data && data.success === 1) {
                        // let row = getElRow(id);
                        // if (row) {
                        //     row.remove()
                        // }

                        let saveBtn = document.getElementById("save-button")
                        saveBtn.click()
                    }
                })
                .catch((error) => {
                    alert("Error dalam menghapus item");
                });

            return false;
        }
    }
</script>