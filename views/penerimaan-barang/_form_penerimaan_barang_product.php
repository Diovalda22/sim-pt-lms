<?php

use app\models\Contact;
use app\models\Product;
use app\models\PurchaseOrder;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Json;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\PenerimaanBarang $penerimaanBarang */
/** @var app\models\PenerimaanBarangProduct $model */
/** @var kartik\form\ActiveForm $form */

$po_items = [];
$data_po_items = [];
if ($penerimaanBarang->fakturPembelian) {
    $filtered_poitems = $penerimaanBarang->fakturPembelian->getFakturPembelianItems()
        ->andWhere('NOT EXISTS (SELECT * FROM penerimaan_barang_product WHERE penerimaan_barang_id=:id AND faktur_pembelian_item_id=faktur_pembelian_item.id)',[
                ':id'=>$penerimaanBarang->id,
        ])->all();
    foreach ($filtered_poitems as $item) {
        $po_items[$item->id] = $item->product->getFullname() . ' - ' . $item->qty;
        $data_po_items[] = $item;
    }
}
?>

<div class="penerimaan-barang-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'faktur_pembelian_item_id')->widget(Select2::class, [
        'data' => $po_items,
        'pluginOptions' => [
            'allowClear' => true
        ],
        'options' => ['placeholder' => 'Pilih Item Faktur Pembelian ...'],
        'pluginEvents'=>[
            "change" => "function() { onPOItemChange(); }",
        ]
    ]) ?>
    <?= $form->field($model, 'product_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(
            Product::find()->all(),
            'id',
            'fullnamewithizinedar'
        ),
        'pluginOptions' => [
            'allowClear' => true,
            "dropdownParent"=>"#form_tambah_barang"
        ],
        'options' => ['placeholder' => 'Pilih Produk ...'],
    ]) ?>
    <?= $form->field($model, 'qty_diterima')->input('number',[
        'step'=>0.01
    ]) ?>
    <?= $form->field($model, 'serial_number')->textInput() ?>
    <?= $form->field($model, 'tanggal_produksi')->widget(DatePicker::class, [
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd',
            'todayBtn' => true,
            'todayHighlight' => true,
        ],
    ]) ?>
    <?= $form->field($model, 'expired_date')->widget(DatePicker::class, [
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd',
            'todayBtn' => true,
            'todayHighlight' => true,
        ],
    ]) ?>
    <?= $form->field($model, 'note')->textarea(['rows' => 2]) ?>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Tambahkan' : 'Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<script>
    const data_po_items = <?= Json::encode($data_po_items) ?>;
    const po_item = document.getElementById("penerimaanbarangproduct-faktur_pembelian_item_id");
    const product_id = document.getElementById("penerimaanbarangproduct-product_id");
    function onPOItemChange() {
        const item = data_po_items.find(e=>e.id == po_item.value)
        if(item){
            product_id.value = item.product_id
            product_id.dispatchEvent(new Event('change'));
        }
    }
</script>
