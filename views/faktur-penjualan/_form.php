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

/** @var yii\web\View $this */
/** @var app\models\FakturPenjualan $model */
/** @var app\models\Contact $modelCustomer */
/** @var kartik\form\ActiveForm $form */


$products = Product::find()->all();
$jenisPajaks = JenisPajak::find()->all();
?>

<?php

Modal::begin([
    'id' => 'form_tambah_customer',
    'title' => 'Tambah Customer',
    'size' => Modal::SIZE_LARGE
]);

echo $this->render('_form_customer', [
    'model' => $modelCustomer
]);

Modal::end();

Modal::begin([
    'id' => 'history_harga_product',
    'title' => 'Riwayat Harga Product',
    'size' => Modal::SIZE_LARGE
]);

?>

<div id="riwayat-harga-loading" class="text-center d-none">
    Loading...
</div>
<div id="riwayat-harga-content">

</div>

<?php


Modal::end();
?>

<div class="faktur-penjualan-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <div>
                <?= $form->field($model, 'no')->textInput() ?>
            </div>
            <?= $form->field($model, 'no_faktur_pajak')->textInput(['maxlength' => true]) ?>
            <div class="d-flex gap-2">
                <div class="flex-grow-1">
                    <?= $form->field($model, 'contact_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all(), 'id', 'name'),
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                        'options' => ['placeholder' => 'Pilih Contact Customer ...'],
                    ]) ?>
                </div>
                <div style="padding-top: 30px;">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#form_tambah_customer">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>
            </div>

            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true
                ],
            ]) ?>
            <?= $form->field($model, 'due_date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true
                ],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'sales_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_SALES])->all(), 'id', 'name'),
                'pluginOptions' => [
                    'allowClear' => true
                ],
                'options' => ['placeholder' => 'Pilih Contact Sales ...'],
            ]) ?>

            <?= $form->field($model, 'ref')->textarea(['rows' => 2]) ?>
        </div>
    </div>


    <h5 class="mb-2 mt-3">Daftar Pembelian:</h5>
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
            <tr>
                <th width="50" class="text-center">#</th>
                <th>Produk</th>
                <th width="150">Qty</th>
                <th width="250">Harga</th>
                <th width="150">Discount (%)</th>
                <th width="250" class="text-end">Total</th>
                <th width="50"></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($model->fakturPenjualanItems as $index => $item) : ?>
                <tr id="row-<?= $item->id ?>">
                    <td class="text-center"><?= $index + 1 ?></td>
                    <td>
                        <input type="hidden" name="FakturPenjualanItem[<?= $index ?>][id]"
                               value="<?= $item->id ?>"/>

                        <?= Select2::widget([
                            'name' => 'FakturPenjualanItem[' . $index . '][product_id]',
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
                                "change" => "function() { updatePrice(" . $item->id . "); }",
                            ]
                        ]) ?>
                    </td>
                    <td>
                        <input type="number" class="form-control" name="FakturPenjualanItem[<?= $index ?>][qty]"
                               onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->qty ?>"
                               id="<?= 'item-qty-' . $item->id ?>" step="0.01"/>
                    </td>
                    <td>
                        <input type="number" class="form-control" name="FakturPenjualanItem[<?= $index ?>][price]"
                               onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->price ?>"
                               id="<?= 'item-price-' . $item->id ?>" step="0.01"/>

                        <div class="mt-2">
                            <button class="btn btn-primary btn-sm" type="button"
                                    onclick="loadHistoryProductPrice(<?= $item->id ?>)">
                                <i class="fa fa-history"></i> Lihat History Harga
                            </button>
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <input type="number" class="form-control"
                                   name="FakturPenjualanItem[<?= $index ?>][discount_percent]"
                                   onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->discount_percent ?>"
                                   id="<?= 'item-discount_percent-' . $item->id ?>" step="0.01"/>
                            <span class="input-group-text">%</span>
                        </div>

                        <input type="hidden" name="FakturPenjualanItem[<?= $index ?>][discount_total]"
                               onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->discount_total ?>"
                               id="<?= 'item-discount_total-' . $item->id ?>"/>
                    </td>
                    <td>
                        <input type="number" class="form-control total-item"
                               name="FakturPenjualanItem[<?= $index ?>][amount]" value="<?= $item->amount ?>"
                               id="<?= 'item-amount-' . $item->id ?>" step="0.01" readonly/>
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
                <th colspan="4" class=" align-middle">TOTAL ITEM</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'total_item', ['class' => 'form-control', 'readonly' => 1, 'step' => 0.01]) ?>
                </th>
                <th></th>
            </tr>
            <tr>
                <th colspan="4" class=" align-middle">POTONGAN / DISCOUNT</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'discount', ['class' => 'form-control', 'onchange' => 'updateTotal()', 'step' => 0.01]) ?>
                </th>
                <th></th>
            </tr>
            <tr class="table-light">
                <th colspan="4" class=" align-middle">SUB TOTAL</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'sub_amount', ['class' => 'form-control', 'readonly' => 1, 'step' => 0.01]) ?>
                </th>
                <th></th>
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
                    <?= \yii\bootstrap5\Html::activeInput('hidden', $model, 'tax_percent') ?>
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'tax_total', ['class' => 'form-control', 'step' => 0.01]) ?>
                </th>
                <th></th>
            </tr>
            <tr class="table-primary">
                <th colspan="4" class=" align-middle">TOTAL</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'amount', ['class' => 'form-control', 'readonly' => 1, 'step' => 0.01]) ?>
                </th>
                <th></th>
            </tr>
            <tr>
                <th colspan="4" class=" align-middle">ONGKIR</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::activeInput('number', $model, 'biaya_lainnya', ['class' => 'form-control', 'onchange' => 'updateTotal()', 'step' => 0.01]) ?>
                </th>
                <th></th>
            </tr>
            <tr class="table-success">
                <th colspan="4" class=" align-middle">GRAND TOTAL</th>
                <th colspan="2" class="text-end">
                    <?= \yii\bootstrap5\Html::input('number', 'grand_amount', $model->amount + $model->biaya_lainnya, ['class' => 'form-control', 'readonly' => 1, 'step' => 0.01, 'id' => 'grand_amount']) ?>
                </th>
                <th></th>
            </tr>
            </tfoot>
        </table>
    </div>

    <?= $form->field($model, 'note')->textarea(['rows' => 3]) ?>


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
            Lihat Faktur
        </button>
    </div>
    <?php ActiveForm::end(); ?>


</div>


<script>
    const products = <?= JSON::encode($products) ?>;
    const jenisPajaks = <?= JSON::encode($jenisPajaks) ?>;

    function formatNumber(n, s = 2) {
        return Number.parseFloat(Number.parseFloat(n).toFixed(s))
    }


    // modal
    let hitoryHargaProductModal = null;
    document.onreadystatechange = function () {
        hitoryHargaProductModal = new bootstrap.Modal(document.getElementById('history_harga_product'))
    };

    function getElRow(id) {
        return document.getElementById("row-" + id)
    }

    function getElCustomerId() {
        return document.getElementById("fakturpenjualan-contact_id")
    }

    function getElProductId(id) {
        return document.getElementById("item-product_id-" + id)
    }

    function getElPrice(id) {
        return document.getElementById("item-price-" + id)
    }

    function getElDiscountPercent(id) {
        return document.getElementById("item-discount_percent-" + id)
    }

    function getElDiscountTotal(id) {
        return document.getElementById("item-discount_total-" + id)
    }

    function getElQty(id) {
        return document.getElementById("item-qty-" + id)
    }

    function getElTotalItem(id) {
        return document.getElementById("item-amount-" + id)
    }


    async function loadHistoryProductPrice(id) {
        let el_loading = document.getElementById("riwayat-harga-loading")
        let el_content = document.getElementById("riwayat-harga-content")
        el_content.innerHTML = ''

        let elProduct = getElProductId(id)

        let product_id = elProduct.value

        if (!product_id) {
            alert('Pilih produk terlebih dahulu')
            return;
        }

        hitoryHargaProductModal.show();

        el_loading.classList.remove("d-none")

        // load data
        let res = await fetch("<?= Url::to(['/product/get-product-price-history']) ?>?id=" + product_id + "&item_id=" + id, {
            method: "GET",
        }).then(r => r.text())


        el_loading.classList.add("d-none")
        el_content.innerHTML = res
    }

    async function getProductPriceByCustomer(product_id, customer_id) {
        let res = await fetch("<?= Url::to(['/product/get-last-price']) ?>", {
            method: "POST",
            body: JSON.stringify({
                product_id: product_id,
                customer_id: customer_id
            }),
            headers: {
                "Content-Type": "application/json",
            },
        }).then(r => r.json())

        if (res) {
            return parseFloat(res);
        } else {
            return null;
        }
    }

    function setHarga(id, harga) {
        let price = getElPrice(id)
        price.value = harga
        updateTotalItem(id);


        hitoryHargaProductModal.hide();

    }

    function setDiscount(id, disc) {
        let el_disc = getElDiscountPercent(id)
        el_disc.value = disc
        updateTotalItem(id);


        hitoryHargaProductModal.hide();
    }

    async function updatePrice(id) {
        let product_id = getElProductId(id)
        let customer_id = getElCustomerId();
        let price = getElPrice(id)
        if (product_id.value) {
            let item = products.find(e => e.id === parseInt(product_id.value))
            if (item) {
                if (customer_id.value) {
                    let last_price = await getProductPriceByCustomer(item.id, customer_id.value)
                    if (last_price !== null) {
                        price.value = last_price
                    } else {
                        price.value = item.sale_price
                    }
                } else {
                    alert("Pilih customer untuk mendapatkan harga terakhir produk")
                    price.value = item.sale_price
                }
                updateTotalItem(id);
            }
        }
    }

    function updateTotalItem(id) {
        let price = getElPrice(id)
        let qty = getElQty(id);
        let discount_percent = getElDiscountPercent(id);
        let discount_total = getElDiscountTotal(id);
        let total = getElTotalItem(id);
        if (price && qty && total) {
            discount_total.value = formatNumber(parseFloat(discount_percent.value) * parseFloat(price.value) / 100)
            let real_price = parseFloat(price.value) - parseFloat(discount_total.value)

            total.value = formatNumber(real_price * parseFloat(qty.value))
            updateTotal();
        }
    }

    const total_item = document.getElementById("fakturpenjualan-total_item");
    const biaya_lainnya = document.getElementById("fakturpenjualan-biaya_lainnya");
    const sub_amount = document.getElementById("fakturpenjualan-sub_amount");
    const discount = document.getElementById("fakturpenjualan-discount");
    const jenis_pajak = document.getElementById("fakturpenjualan-jenis_pajak_id");
    const tax_percent = document.getElementById("fakturpenjualan-tax_percent");
    const tax_total = document.getElementById("fakturpenjualan-tax_total");
    const amount = document.getElementById("fakturpenjualan-amount");
    const grand_amount = document.getElementById("grand_amount");


    function getDecimalValue(n) {
        let whole = Math.floor(n)
        return n - whole;
    }

    function updateNilaiPajak() {
        if (jenis_pajak) {
            let item = jenisPajaks.find(e => e.id == jenis_pajak.value)
            let total_sebelum_pajak = parseFloat(sub_amount.value);
            if (item) {
                tax_percent.value = formatNumber(item.tax)

                let t = parseFloat(parseFloat(item.tax) * parseFloat(total_sebelum_pajak) / 100)
                let l = getDecimalValue(t)

                let w = Math.floor(t);
                if (l >= 0.5) {
                    w++;
                }

                tax_total.value = formatNumber(w)
            }
        } else {
            tax_percent.value = 0;
            tax_total.value = 0;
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
        total_item.value = sumTotalItem();
        sub_amount.value = parseFloat(total_item.value) - parseFloat(discount.value || 0);

        updateNilaiPajak()
        amount.value = formatNumber(parseFloat(sub_amount.value) + parseFloat(tax_total.value));

        grand_amount.value = formatNumber(parseFloat(amount.value) + (parseFloat(biaya_lainnya.value) || 0))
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