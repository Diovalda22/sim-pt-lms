<?php

use app\models\Contact;
use app\models\FakturPembelian;
use app\models\FakturPembelianPayment;
use app\models\PenerimaanBarang;
use app\models\PurchaseOrder;
use app\models\SupplierRetur;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Laporan Supplier";
/* @var $supplier Contact */
/* @var $supplier_id string|int */
/* @var $purchaseOrder PurchaseOrder[] */
/* @var $fakturPembelian FakturPembelian[] */
/* @var $fakturPembelianPayment FakturPembelianPayment[] */
/* @var $penerimaanBarang PenerimaanBarang[] */
/* @var $supplierRetur SupplierRetur[] */
?>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Filter
            </h3>
            <div class="block-options">
            </div>
        </div>
        <div class="block-content pb-4">
            <?= Html::beginForm(Url::to(['supplier']), 'GET') ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="date_mulai" class="form-label">Supplier</label>
                        <?= \kartik\select2\Select2::widget([
                            'name' => 'supplier_id',
                            'id' => 'supplier_id',
                            'value' => $supplier_id,
                            'data' => ArrayHelper::map(Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all(), 'id', 'name'),
                            'options' => ['placeholder' => 'Pilih Supplier'],
                            'pluginOptions' => [
                                'allowClear' => true,
                            ],
                        ]) ?>
                    </div>
                </div>

            </div>

            <div>
                <button class="btn btn-primary">
                    <i class="fa fa-filter"></i>
                    Filter
                </button>
                <a href="<?= Url::to(['supplier']) ?>" class="btn btn-secondary">
                    <i class="fa fa-times"></i>
                    Reset
                </a>
            </div>

            <?= Html::endForm() ?>

        </div>
    </div>

<?php if ($supplier) { ?>

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                Laporan Supplier
            </h3>
            <div class="block-options">
                <a href="<?= Url::current(['pdf' => 1]) ?>" class="btn btn-sm btn-info">
                    <i class="fa fa-download"></i> Download PDF
                </a>
                <a href="<?= Url::current(['xlsx' => 1]) ?>" class="btn btn-sm btn-success">
                    <i class="fa fa-file-excel"></i> Download Excel
                </a>
            </div>
        </div>
        <div class="block-content pb-4">
            <?php
            echo $this->render('_supplier', [
                'supplier'=>$supplier,
                'supplier_id'=>$supplier_id,
                'purchaseOrder'=>$purchaseOrder,
                'fakturPembelian'=>$fakturPembelian,
                'fakturPembelianPayment'=>$fakturPembelianPayment,
                'penerimaanBarang'=>$penerimaanBarang,
                'supplierRetur'=>$supplierRetur,
            ]);
            ?>

        </div>
    </div>

<?php } ?>