<?php

use app\models\Contact;
use app\models\JenisPajak;
use app\models\Product;
use kartik\date\DatePicker;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\bootstrap5\Modal;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\PurchaseOrder */
/* @var $modelSupplier app\models\Contact */
/* @var $form kartik\form\ActiveForm */

$products = Product::find()->all();
$jenisPajaks = JenisPajak::find()->all();
?>

<?php
Modal::begin([
    'id' => 'form_tambah_supplier',
    'title' => 'Tambah Supplier',
    'size' => Modal::SIZE_LARGE
]);

echo $this->render('_form_supplier', [
    'model' => $modelSupplier
]);

Modal::end();

?>

<div class="purchases-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->errorSummary($model) ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'no')->textInput(['readonly' => 1]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true
                ],
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'due_date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true
                ],
            ]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="d-flex gap-2">
                <div class="flex-grow-1">
                    <?= $form->field($model, 'contact_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all(), 'id', 'name')
                    ]) ?>
                </div>
                <div style="padding-top: 30px;">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#form_tambah_supplier">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'pemesan')->textInput() ?>
        </div>
    </div>

    <h5>Daftar Pembelian:</h5>
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
            <tr>
                <th width="50" class="text-center">#</th>
                <th>Produk</th>
                <th width="150">Qty</th>
                <th width="220">Harga Beli</th>
                <th width="170">Discount</th>
                <th width="220" class="text-end">Total</th>
                <th width="50"></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($model->purchaseOrderItems as $index => $item): ?>
                <tr id="row-<?= $item->id ?>">
                    <td class="text-center"><?= $index + 1 ?></td>
                    <td>
                        <input type="hidden" name="PurchaseOrderItem[<?= $index ?>][id]" value="<?= $item->id ?>"/>
                        <?= Select2::widget([
                            'name' => 'PurchaseOrderItem[' . $index . '][product_id]',
                            'value' => $item->product_id,
                            'data' => ArrayHelper::map($products, 'id', 'fullname'),
                            'options' => [
                                'placeholder' => 'Pilih Produk ...',
                                'id' => 'item-product_id-' . $item->id,
                            ],
                            'pluginOptions' => [
                                'allowClear' => true,

                            ],
                            'pluginEvents' => [
                                "change" => "function() { updatePrice(" . $item->id . ") }",
                            ]
                        ]) ?>
                        <textarea class="form-control mt-1" rows="1"
                                  name="PurchaseOrderItem[<?= $index ?>][text]"><?= $item->text ?></textarea>
                    </td>
                    <td>
                        <input type="number" class="form-control" name="PurchaseOrderItem[<?= $index ?>][qty]"
                               onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->qty ?>" step="0.01"
                               id="<?= 'item-qty-' . $item->id ?>"/>
                    </td>
                    <td>
                        <input type="number" class="form-control" name="PurchaseOrderItem[<?= $index ?>][price]"
                               onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->price ?>" step="0.01"
                               id="<?= 'item-price-' . $item->id ?>"/>
                    </td>
                    <td>
                        <div class="input-group">
                            <input type="number" class="form-control" name="PurchaseOrderItem[<?= $index ?>][discount]"
                                   onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->discount ?>" step="0.01"
                                   id="<?= 'item-discount-' . $item->id ?>"/>
                            <span class="input-group-text">%</span>
                        </div>
                    </td>
                    <td>
                        <input type="number" class="form-control total-item"
                               name="PurchaseOrderItem[<?= $index ?>][total]" step="0.01"
                               value="<?= $item->total ?>" id="<?= 'item-total-' . $item->id ?>" readonly/>
                    </td>
                    <td>
                        <a href="#" class="btn btn-sm btn-danger" onclick="return deleteItem(<?= $item->id ?>)">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>

            <?php endforeach ?>
            </tbody>
            <tfoot>
            <tr>
                <th colspan="4" class=" align-middle">SUB TOTAL</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'total_sebelum_potongan', ['class' => 'form-control', 'readonly' => 1]) ?>
                </th>
                <th></th>
            </tr>
            <tr>
                <th colspan="4" class=" align-middle">POTONGAN / DISCOUNT</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'potongan', ['class' => 'form-control', 'step' => 0.01, 'onchange' => 'updateTotal()']) ?>
                </th>
            </tr>
            <tr>
                <th colspan="4" class=" align-middle">TOTAL SEBELUM PAJAK</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'total_sebelum_pajak', ['class' => 'form-control', 'readonly' => 1]) ?>
                </th>
            </tr>
            <tr>
                <th colspan="3" class=" align-middle">PAJAK</th>
                <th colspan="1" class="text-end">
                    <?= \yii\bootstrap5\Html::activeDropDownList(
                        $model,
                        'jenis_pajak_id',
                        ArrayHelper::merge(['- Pilih Pajak -'], ArrayHelper::map($jenisPajaks, 'id', 'fullname')),
                        ['class' => 'form-select', 'onchange' => 'updateTotal()']
                    ) ?>
                </th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('hidden', $model, 'pajak_nilai') ?>
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'pajak_total', ['class' => 'form-control', 'step' => 0.01]) ?>
                </th>
            </tr>
            <tr class="bg-light">
                <th colspan="4" class=" align-middle">TOTAL</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'total', ['class' => 'form-control', 'readonly' => 1, 'step' => 0.01]) ?>
                </th>
            </tr>
            </tfoot>
        </table>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'note')->textarea() ?>
        </div>
    </div>
    <div class="d-flex justify-content-between mb-3">
        <div>
            <button type="submit" name="add_item" value="1" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Tambah Item
            </button>
            <?= Html::submitButton('<i class="fa fa-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
        </div>
        <button type="submit" name="save_and_view" value="1" class="btn btn-info">
            <i class="fa fa-eye"></i>
            Lihat PO
        </button>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<script>
    const products = <?= JSON::encode($products) ?>;
    const jenisPajaks = <?= JSON::encode($jenisPajaks) ?>;

    function getElRow(id) {
        return document.getElementById("row-" + id)
    }

    function getElProductId(id) {
        return document.getElementById("item-product_id-" + id)
    }

    function getElPrice(id) {
        return document.getElementById("item-price-" + id)
    }

    function getElDiscount(id) {
        return document.getElementById("item-discount-" + id)
    }

    function getElQty(id) {
        return document.getElementById("item-qty-" + id)
    }

    function getElTotalItem(id) {
        return document.getElementById("item-total-" + id)
    }

    function getElTotal(id) {
        return document.getElementById("item-total-" + id)
    }

    function updatePrice(id) {
        let product_id = getElProductId(id)
        let price = getElPrice(id)
        if (product_id.value) {
            let item = products.find(e => e.id == product_id.value)
            console.log(item)
            if (item) {
                price.value = item.buy_price
                updateTotalItem(id);
            }
        }
    }

    function updateTotalItem(id) {
        let price = getElPrice(id)
        let qty = getElQty(id);
        let total = getElTotalItem(id);
        if (price && qty && total) {

            const discount = getElDiscount(id);

            const p = parseFloat(price.value) * (parseFloat(discount.value) || 0) / 100
            const harga_setelah_discount = parseFloat(price.value) - p

            total.value =  harga_setelah_discount * parseFloat(qty.value)
            updateTotal();
        }
    }

    const total_sebelum_potongan = document.getElementById("purchaseorder-total_sebelum_potongan");
    const potongan = document.getElementById("purchaseorder-potongan");
    const total_sebelum_pajak = document.getElementById("purchaseorder-total_sebelum_pajak");
    const jenis_pajak = document.getElementById("purchaseorder-jenis_pajak_id");
    const pajak_nilai = document.getElementById("purchaseorder-pajak_nilai");
    const pajak_total = document.getElementById("purchaseorder-pajak_total");
    const total = document.getElementById("purchaseorder-total");

    /**
     * return float with 2 decimal
     * @param n
     */
    function formatDecimal(n){
        return parseFloat(n).toFixed(2)
    }

    function updateNilaiPajak() {
        if (jenis_pajak) {
            let item = jenisPajaks.find(e => e.id == jenis_pajak.value)
            if (item) {
                pajak_nilai.value = formatDecimal(parseFloat(item.tax))
                pajak_total.value = formatDecimal(parseFloat(item.tax) * parseFloat(total_sebelum_pajak.value) / 100)
            }
        } else {
            pajak_nilai.value = 0;
            pajak_total.value = 0;
        }

    }

    function sumTotalItem() {
        let total = 0;

        let items = document.querySelectorAll('.total-item')
        items.forEach(e => {
            total += parseFloat(e.value) || 0
        })

        return total
    }

    function updateTotal() {
        total_sebelum_potongan.value = formatDecimal(sumTotalItem());
        total_sebelum_pajak.value = formatDecimal(parseFloat(total_sebelum_potongan.value) - parseFloat(potongan.value || 0));

        updateNilaiPajak()
        total.value = formatDecimal(parseFloat(total_sebelum_pajak.value) + parseFloat(pajak_total.value));
    }

    function deleteItem(id) {
        fetch("<?= Url::to(['delete-item'], true) ?>?id=" + id, {
            method: "POST",
            headers: {
                'Content-Type': 'application/json',
            },
        })
            .then(res => res.json())
            .then((data) => {
                if (data && data.success === 1) {
                    let row = getElRow(id);
                    if (row) {
                        row.remove()
                    }
                }
            })
            .catch((error) => {
                alert("Error dalam menghapus item");
            });

        return false;
    }
</script>