<?php

use app\models\Contact;
use app\models\CustomerReturItem;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\bootstrap5\Modal;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\SupplierRetur $model */
/** @var app\models\SupplierReturItem $modelItem */
/** @var kartik\form\ActiveForm $form */
?>

<div class="supplier-retur-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'contact_id')->widget(Select2::class, [
        'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all(), 'id', 'name')
    ]) ?>

    <?= $form->field($model, 'date')->widget(DatePicker::class, [
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd',
            'todayBtn' => true,
            'todayHighlight' => true
        ],
    ]) ?>

    <?= $form->field($model, 'note')->textarea(['rows' => 3]) ?>

    <table class="table table-sm table-bordered table-hover">
        <thead class="table-light ">
        <tr>
            <th class="text-center">#</th>
            <th class="text-start">Product</th>
            <th class="text-center">Qty Bagus</th>
            <th class="text-center">Qty Rusak</th>
            <th class="text-start">Catatan</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($model->supplierReturItems as $index => $srItem):
            ?>
            <tr id="row-<?= $srItem->id ?>">
                <td class="text-center"><?= $index + 1 ?></td>
                <td class="text-start">
                    <div class="fw-semibold">
                        <?= Html::a($srItem->product->getFullname(), ['/product/view', 'id'=>$srItem->product->id]) ?>
                    </div>
                    <div>Gudang: <?= $srItem->gudang ? $srItem->gudang->getFullname() : '' ?></div>
                    <div>Batch: <?= $srItem->batch ? Html::a($srItem->batch->getFullname(), ['/batch/view', 'id'=>$srItem->batch->id]) : '' ?></div>
                </td>
                <td class="text-center">
                    <?= $srItem->qty_bagus ?>
                </td>
                <td class="text-center">
                    <?= $srItem->qty_rusak ?>
                </td>
                <td>
                    <?= $srItem->catatan ?>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteItem('<?= $srItem->id ?>')">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach;; ?>

        </tbody>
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
    'supplierRetur' => $model,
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