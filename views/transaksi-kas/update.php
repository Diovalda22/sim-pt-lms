<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TransaksiKas */

$this->title = 'Update Transaksi Kas: ' . $model->no;
$this->params['breadcrumbs'][] = ['label' => 'Transaksi Kas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->no, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="transaksi-kas-update">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['view', 'id' => $model->id]) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
        <div class="block-content pb-4">

            <?php

            if($model->is_withdraw){
                echo $this->render('_form_withdraw', [
                    'model' => $model,
                ]);
            }elseif($model->is_deposit){
                echo $this->render('_form_deposit', [
                    'model' => $model,
                ]);
            }else {
                echo $this->render('_form', [
                    'model' => $model,
                ]);
            }?>
        </div>
    </div>

</div>
