<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Detail : ' . $model->username;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => 'User', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="user-view">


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
                <?= $model->isAdmin() ? '' : Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('<i class="fa fa-wrench"></i> Ganti Password', ['ganti-password', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']) ?>
                <?= $model->isAdmin() ? '' :Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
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
                    'id',
                    'username',
                    [
                        'attribute' => 'role',
                        'value' => $model->getRoleString()
                    ],
                ],
            ]) ?>

        </div>
    </div>
</div>
