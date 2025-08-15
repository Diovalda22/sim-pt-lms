<?php

use app\models\Contact;
use app\models\Product;
use app\models\PurchaseOrder;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\bootstrap5\Modal;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\FakturPembelian $model */
/** @var app\models\Contact $modelSupplier */
/** @var kartik\form\ActiveForm $form */


$products = Product::find()->all();


Modal::begin([
    'id' => 'form_tambah_supplier',
    'title' => 'Tambah Supplier',
    'size' => Modal::SIZE_LARGE
]);

echo $this->render('_form_supplier', [
    'model' => $modelSupplier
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

<div class="faktur-pembelian-form">

    <?php $form = ActiveForm::begin(); ?>


    <div class="row">
        <div class="col-md-6">
            <div class="d-flex gap-2">
                <div class="flex-grow-1">
                    <?= $form->field($model, 'contact_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all(), 'id', 'name'),
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                        'options' => ['placeholder' => 'Pilih Contact Supplier ...'],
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

            <?php

            $data_po = [];
            if (!$model->isNewRecord && $model->purchaseOrder) {
                $data_po = [$model->purchaseOrder->id => $model->purchaseOrder->fullname];
            }
            if ($model->contact_id) {
                $data_po = ArrayHelper::map(PurchaseOrder::find()->where(['contact_id' => $model->contact_id])->all(), 'id', 'fullname');
            }


            echo $form->field($model, 'purchase_order_id')->widget(DepDrop::class, [
                'options' => ['placeholder' => 'Pilih Purchase Order ...'],
                'data' => $data_po,
                'type' => DepDrop::TYPE_SELECT2,
                'pluginOptions' => [
                    'depends' => ['fakturpembelian-contact_id'],
                    'placeholder' => 'Pilih PO ...',
                    'url' => Url::to(['/purchase-order/list-by-contact']),
                    'allowClear' => true
                ],
            ]) ?>
            <div class="mb-3">
                <button type="submit" name="load_item_po" value="1" class="btn btn-primary">
                    <i class="fa fa-refresh"></i> Item PO menjadi item Faktur
                </button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'no')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'no_faktur_pajak')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true
                ],
            ]) ?>
        </div>
        <div class="col-md-6">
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
    <?= $form->field($model, 'note')->textarea(['rows' => 3]) ?>

    <!--    <div class="row">-->
    <!--        <div class="col-md-4">-->
    <!---->
    <!--            --><?php //= $form->field($model, 'sub_amount', [
    //                'addon' => ['prepend' => ['content' => 'Rp']]
    //            ])->input('number') ?>
    <!---->
    <!--            --><?php //= $form->field($model, 'discount', [
    //                'addon' => ['prepend' => ['content' => 'Rp']]
    //            ])->input('number') ?>
    <!--        </div>-->
    <!--    </div>-->
    <!--    <div class="row">-->
    <!--        <div class="col-md-2">-->
    <!---->
    <!--            --><?php //= $form->field($model, 'tax_percent', [
    //                'addon' => ['append' => ['content' => '%']]
    //            ])->input('number') ?>
    <!--        </div>-->
    <!---->
    <!--        <div class="col-md-4">-->
    <!---->
    <!--            --><?php //= $form->field($model, 'tax_total', [
    //                'addon' => ['prepend' => ['content' => 'Rp']]
    //            ])->input('number', ['readonly' => 1]) ?>
    <!---->
    <!--        </div>-->
    <!--    </div>-->
    <!--    <div class="row">-->
    <!--        <div class="col-md-4">-->
    <!---->
    <!--            --><?php //= $form->field($model, 'amount', [
    //                'addon' => ['prepend' => ['content' => 'Rp']]
    //            ])->input('number', ['readonly' => 1]) ?>
    <!---->
    <!--        </div>-->
    <!--    </div>-->


    <h5>Daftar Pembelian:</h5>
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
            <tr>
                <th style="width: 50px" class="text-center">#</th>
                <th>Produk</th>
                <th style="width: 230px">Qty</th>
                <th style="width: 230px">Harga Beli</th>
                <th style="width: 230px">Discount</th>
                <th style="width: 230px" class="text-end">Total</th>
                <th style="width: 50px"></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($model->fakturPembelianItems as $index => $item): ?>
                <tr id="row-<?= $item->id ?>">
                    <td class="text-center"><?= $index + 1 ?></td>
                    <td>
                        <input type="hidden" name="FakturPembelianItem[<?= $index ?>][id]" value="<?= $item->id ?>"/>
                        <?= Select2::widget([
                            'name' => 'FakturPembelianItem[' . $index . '][product_id]',
                            'value' => $item->product_id,
                            'data' => ArrayHelper::map($products, 'id', 'fullnamewithizinedar'),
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
                                  name="FakturPembelianItem[<?= $index ?>][text]"><?= $item->text ?></textarea>
                    </td>
                    <td>
                        <input type="number" class="form-control" name="FakturPembelianItem[<?= $index ?>][qty]"
                               onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->qty ?>" step="0.01"
                               id="<?= 'item-qty-' . $item->id ?>"/>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" name="FakturPembelianItem[<?= $index ?>][price]"
                                   onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->price ?>" step="0.01"
                                   id="<?= 'item-price-' . $item->id ?>"/>
                        </div>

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
                                   name="FakturPembelianItem[<?= $index ?>][discount]"
                                   onchange="updateTotalItem(<?= $item->id ?>)" value="<?= $item->discount ?>" step="0.01"
                                   id="<?= 'item-discount-' . $item->id ?>"/>
                            <span class="input-group-text">%</span>
                        </div>
                    </td>
                    <td>
                        <div class="input-group" style="widt: 150px;">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control total-item"
                                   name="FakturPembelianItem[<?= $index ?>][total]" step="0.01"
                                   value="<?= $item->total ?>" id="<?= 'item-total-' . $item->id ?>" readonly/>
                        </div>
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
                <th colspan="5" class=" align-middle">SUB TOTAL</th>
                <th class="text-end">
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <?= \yii\bootstrap5\Html::activeInput('number', $model, 'sub_amount', ['class' => 'form-control', 'readonly' => 1, 'step'=>0.01]) ?>
                    </div>
                </th>
                <th></th>
            </tr>
            <tr>
                <th colspan="5" class=" align-middle">POTONGAN / DISCOUNT</th>
                <th class="text-end">
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <?= \yii\bootstrap5\Html::activeInput('number', $model, 'discount', ['class' => 'form-control', 'onchange' => 'updateTotal()', 'step'=>0.01]) ?>
                    </div>
                </th>
                <th></th>
            </tr>
            <tr>
                <th colspan="4" class=" align-middle">PAJAK</th>
                <th class="text-end">
                    <div class="input-group">
                        <?= \yii\bootstrap5\Html::activeInput('number', $model, 'tax_percent', ['class' => 'form-control', 'step'=>0.01]) ?>
                        <span class="input-group-text">%</span>
                    </div>
                </th>
                <th class="text-end">
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <?= \yii\bootstrap5\Html::activeInput('number', $model, 'tax_total', ['class' => 'form-control', 'step'=>0.01]) ?>
                    </div>
                </th>
                <th></th>
            </tr>
            <tr>
                <th colspan="5" class=" align-middle">ONGKIR</th>
                <th class="text-end">
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <?= \yii\bootstrap5\Html::activeInput('number', $model, 'ongkir', ['class' => 'form-control', 'step'=>0.01, 'onchange' => 'updateTotal()',]) ?>
                    </div>
                </th>
                <th></th>
            </tr>
            <tr class="bg-light">
                <th colspan="5" class=" align-middle">TOTAL</th>
                <th class="text-end">
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <?= \yii\bootstrap5\Html::activeInput('number', $model, 'amount', ['class' => 'form-control', 'readonly' => 1, 'step'=>0.01]) ?>
                    </div>
                </th>
                <th></th>
            </tr>
            </tfoot>
        </table>
    </div>

    <?= $form->field($model, 'ref')->textarea(['rows' => 2]) ?>

    <?= $form->field($model, 'file')->fileInput() ?>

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
    const total_faktur = document.getElementById("fakturpembelian-amount");
    const total_sebelum_potongan = document.getElementById("fakturpembelian-sub_amount");
    const potongan = document.getElementById("fakturpembelian-discount");
    const pajak_nilai = document.getElementById("fakturpembelian-tax_percent");
    const pajak_total = document.getElementById("fakturpembelian-tax_total");
    const ongkir = document.getElementById("fakturpembelian-ongkir");



    // modal
    let hitoryHargaProductModal = null;
    document.onreadystatechange = function () {
        hitoryHargaProductModal = new bootstrap.Modal(document.getElementById('history_harga_product'))
    };


    function getElSupplierId(id) {
        return document.getElementById("fakturpembelian-contact_id")
    }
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
        let res = await fetch("<?= Url::to(['/product/get-product-buy-price-history']) ?>?id=" + product_id + "&item_id=" + id, {
            method: "GET",
        }).then(r => r.text())


        el_loading.classList.add("d-none")
        el_content.innerHTML = res
    }

    async function getProductPriceByVendor(product_id, supplier_id) {
        let res = await fetch("<?= Url::to(['/product/get-last-buy-price']) ?>", {
            method: "POST",
            body: JSON.stringify({
                product_id: product_id,
                supplier_id: supplier_id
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
        let el_disc = getElDiscount(id)
        el_disc.value = disc
        updateTotalItem(id);


        hitoryHargaProductModal.hide();
    }

    async function updatePrice(id) {
        let product_id = getElProductId(id)
        let price = getElPrice(id)
        let supplier_id = getElSupplierId();
        if (product_id.value) {
            let item = products.find(e => e.id == product_id.value)
            // console.log(item)
            if (item) {
                // price.value = item.buy_price

                if (supplier_id.value) {
                    let last_price = await getProductPriceByVendor(item.id, supplier_id.value)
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
        let total = getElTotalItem(id);
        if (price && qty && total) {

            const discount = getElDiscount(id);

            const p = parseFloat(price.value) * (parseFloat(discount.value) || 0) / 100
            const harga_setelah_discount = parseFloat(price.value) - p

            total.value = harga_setelah_discount * parseFloat(qty.value)
            updateTotal();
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


    total_sebelum_potongan.addEventListener("change", () => {
        updateTotal();
    })
    pajak_nilai.addEventListener("change", () => {
        updateTotal();
    })
    pajak_total.addEventListener("change", () => {
        updateTotal();
    })


    function updateTotal() {
        total_sebelum_potongan.value = sumTotalItem();
        const total_sebelum_pajak = parseFloat(total_sebelum_potongan.value) - parseFloat(potongan.value || 0);

        pajak_total.value = bulatkan((total_sebelum_pajak * parseFloat((pajak_nilai.value) / 100)));
        total_faktur.value = bulatkan((total_sebelum_pajak + parseFloat(pajak_total.value) + parseFloat(ongkir.value || 0)));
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