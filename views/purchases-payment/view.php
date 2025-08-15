<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\PurchasesPayment */

$this->title = $model->no;
$this->params['breadcrumbs'][] = ['label' => 'PurchaseOrder Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="purchases-payment-view">


    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data'  => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method'  => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model'      => $model,
        'attributes' => [
            'no:text:Payment #',
            [
                'attribute' => 'purchases_id',
                'format'    => 'raw',
                'value'     => Html::a($model->purchases->getNoDanTotal(), ['/purchase-order/view', 'id'=> $model->purchases_id])
            ],
            'date_time:date',
            'methodString:text:Payment Method',
            'total:currency',
            'notes:ntext',
            'created_at:datetime',
            'updated_at:datetime',
            [
                'attribute' => 'created_by',
                'value'     => $model->createdBy ? $model->createdBy->username : null
            ],
            [
                'attribute' => 'updated_by',
                'value'     => $model->updatedBy ? $model->updatedBy->username : null
            ],
        ],
    ]) ?>

</div>
