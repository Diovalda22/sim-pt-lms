<?php

use app\models\Lokasi;
use app\models\Product;
use app\models\ProductCategory;
use app\models\Unit;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Product */

$this->title = 'Cetak Label Barcode Product: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Cetak Label Barcode';
?>
<div class="product-update">


    <div>

        <div class="row">
            <div class="col-md-6">
                <label>Jumlah Copy Cetak</label>
                <?= Html::input('number', 'qty', 1, [
                        'class'=>'form-control',
                    'id'=>'qty'
                ]) ?>
            </div>
        </div>

        <hr/>


        <div class="form-group mb-3">
            <?= Html::submitButton('Cetak', ['class' => 'btn btn-success', 'id'=>'cetak']) ?>
        </div>

    </div>

    <script>
        let btnCetak = document.getElementById('cetak');
        let qty = document.getElementById('qty');

        async function cetakLabel()
        {
            const formData = new FormData();
            formData.append('qty', qty.value)
            const response = await fetch('/product/print?id=<?= $model->id ?>', {
                method: 'POST', // *GET, POST, PUT, DELETE, etc.
                body: formData
            });
            let res = await response.json();

            if (res.status && res.status== 'success') {
                
            } else {
                alert("Gagal menyimpan sales retur")
            }
        }

        btnCetak.addEventListener('click', ()=>{
            cetakLabel()
        })
    </script>

</div>
