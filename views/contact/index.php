<?php

use app\models\Contact;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ContactSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Contact';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contact-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'striped' => true,
        'bsVersion' => '5.x',
        'hover' => true,
        'responsive' => true,
        'responsiveWrap' => true,
        'condensed' => true,
        'panel' => ['type' => 'dark', 'heading' => $this->title],
        'toggleDataContainer' => ['class' => 'btn-group mr-2 me-2'],
        'toolbar' => [
            [
                'content' =>
                    Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], [
                        'class' => 'btn btn-success',
                        'title' => 'Add Data',
                    ]) . ' ' .
                    Html::a('<i class="fas fa-redo"></i>', ['index'], [
                        'class' => 'btn btn-outline-secondary',
                        'title' => 'Reset Grid',
                        'data-pjax' => 0,
                    ]),
                'options' => ['class' => 'mr-2 me-2']
            ],
            '{export} &nbsp;&nbsp;',
            '{toggleData}',
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            [
                'attribute' => 'id',
                'hidden' => true
            ],
            [
                'attribute' => 'type',
                'filter' => Contact::getTypeList(),
                'value' => function ($model) {
                    return $model->getTypeString();
                }
            ],
            'name',
            'company',
            [
                'attribute' => 'address',
                'format' => 'ntext',
                'hidden' => true
            ],
            'city',
            [
                'attribute' => 'province',
                'hidden' => true
            ],
            [
                'attribute' => 'postal_code',
                'hidden' => true
            ],
            [
                'attribute' => 'npwp',
                'hidden' => true
            ],
            [
                'attribute' => 'phone',
                'hidden' => true
            ],
            [
                'attribute' => 'telp',
                'hidden' => true
            ],
            [
                'attribute' => 'whatsapp',
                'hidden' => true
            ],
            [
                'attribute' => 'email:email',
                'hidden' => true
            ],
            [
                'attribute' => 'created_at',
                'hidden' => true
            ],
            [
                'attribute' => 'updated_at',
                'hidden' => true
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Contact $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
