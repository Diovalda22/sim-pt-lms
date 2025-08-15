<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Contact */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Contacts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="contact-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= \yii\helpers\Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
                <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="block-content pb-4">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
//            'id',
                    [
                        'attribute' => 'type',
                        'value' => $model->getTypeString()
                    ],
                    'name',
                    'company',
                    'address:ntext',
                    'city',
                    'province',
                    'postal_code',
                    'npwp',
                    'npwp_nama',
                    'phone',
                    'telp',
                    'whatsapp',
                    'email:email',
                    'note:ntext',
                    'created_at',
                    'updated_at',
                ],
            ]) ?>
        </div>
    </div>

</div>
