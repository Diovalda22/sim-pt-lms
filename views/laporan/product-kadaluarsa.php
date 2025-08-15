<?php

use app\models\Product;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Laporan Product Kadaluarsa";
/* @var $data_expired \app\models\Batch[] */
/* @var $data_expired_2weeks \app\models\Batch[] */
?>

<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">
            Laporan Product Kadaluarsa
        </h3>
        <div class="block-options">
            <a href="<?= Url::current(['xlsx' => 1]) ?>" class="btn btn-sm btn-success">
                <i class="fa fa-file-excel"></i> Download Excel
            </a>
            <a href="<?= Url::current(['pdf' => 1]) ?>" class="btn btn-sm btn-info">
                <i class="fa fa-download"></i> Download PDF
            </a>
        </div>
    </div>
    <div class="block-content pb-4">
        <?php
        echo $this->render('_product_kadaluarsa', [
            'data_expired' => $data_expired,
            'data_expired_2weeks' => $data_expired_2weeks,
        ]);
        ?>

    </div>
</div>
