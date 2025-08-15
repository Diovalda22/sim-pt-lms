<?php
/* @var $model FakturPenjualanPayment */

use app\models\FakturPenjualanPayment;
use yii\helpers\Html;
use yii\helpers\Url;

$unpaid = $model->fakturPenjualan->amount - $model->fakturPenjualan->amount_paid;
?>

<div class="card card-body">
    <h4>Apakah anda yakin ingin menyimpan payment dengan nilai melebihi faktur?</h4>
    <div>
        <table class="table table-bordered">
            <tbody>
            <tr>
                <td>Nilai Payment</td>
                <th><?= Yii::$app->formatter->asDecimal($model->amount) ?></th>
            </tr>
            <tr>
                <td>Nilai Kekurangan Faktur Penjualan</td>
                <th><?= Yii::$app->formatter->asDecimal($unpaid) ?></th>
            </tr>
            <tr class="table-primary">
                <td>Kelebihan</td>
                <th class="text-success"><?= Yii::$app->formatter->asDecimal($model->amount - $unpaid) ?></th>
            </tr>
            </tbody>
        </table>
    </div>
    <div>
        <?= Html::beginForm(Url::current(), 'POST') ?>

        <?= Html::activeHiddenInput($model, 'contact_id') ?>
        <?= Html::activeHiddenInput($model, 'faktur_penjualan_id') ?>
        <?= Html::activeHiddenInput($model, 'date') ?>
        <?= Html::activeHiddenInput($model, 'method') ?>
        <?= Html::activeHiddenInput($model, 'kas_id') ?>
        <?= Html::activeHiddenInput($model, 'amount') ?>
        <?= Html::activeHiddenInput($model, 'note') ?>

        <div>
            <button type="submit" name="confirmed" value="1" class="btn btn-primary">Ya, Saya Yakin</button>
            <a href="<?= Url::to(['/faktur-penjualan/view' ,'id'=>$model->faktur_penjualan_id]) ?>" class="btn btn-secondary">Tidak</a>
        </div>

        <?= Html::endForm(); ?>
    </div>
</div>
