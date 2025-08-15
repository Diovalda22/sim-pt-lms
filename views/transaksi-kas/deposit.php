<?php

use app\models\Kas;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $kas Kas */
/* @var $model app\models\TransaksiKas */

$this->title = 'Tambah Transaksi Deposit';
$this->params['sub_title'] = 'Form Deposit digunakan untuk mencatat penambahan dana dari owner / modal.';
$this->params['breadcrumbs'][] = ['label' => $kas->name, 'url' => ['/kas/view', 'id'=>$kas->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transaksi-kas-create">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['/kas/view', 'id'=>$kas->id]) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
        <div class="block-content pb-4">

            <?= $this->render('_form_deposit', [
                'model' => $model,
            ]) ?>
        </div>
    </div>

</div>
