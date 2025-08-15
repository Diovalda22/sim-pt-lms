<?php

use yii\helpers\Inflector;
use yii\helpers\StringHelper;

/** @var yii\web\View $this */
/** @var yii\gii\generators\crud\Generator $generator */

$urlParams = $generator->generateUrlParams();

echo "<?php\n";
?>

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var <?= ltrim($generator->modelClass, '\\') ?> $model */

$this->title = 'Detail : '.$model-><?= $generator->getNameAttribute() ?>;
$this->params['sub_title'] = '';
$this->params['breadcrumbs'][] = ['label' => <?= $generator->generateString(Inflector::pluralize(Inflector::camel2words(StringHelper::basename($generator->modelClass)))) ?>, 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="<?= Inflector::camel2id(StringHelper::basename($generator->modelClass)) ?>-view">


    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
                <?= "<?= " ?> $this->title ?>
            </h3>
            <div class="block-options">
                <a href="<?= "<?= " ?> \yii\helpers\Url::to(['index']) ?>" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
                <?= "<?= " ?>Html::a('<i class="fa fa-edit"></i> Update', ['update', <?= $urlParams ?>], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= "<?= " ?>Html::a('<i class="fa fa-trash"></i> Delete', ['delete', <?= $urlParams ?>], [
                'class' => 'btn btn-sm btn-danger',
                'data' => [
                'confirm' => <?= $generator->generateString('Are you sure you want to delete this item?') ?>,
                'method' => 'post',
                ],
                ]) ?>
            </div>
        </div>
        <div class="block-content pb-4">

    <?= "<?= " ?>DetailView::widget([
        'model' => $model,
        'attributes' => [
<?php
if (($tableSchema = $generator->getTableSchema()) === false) {
    foreach ($generator->getColumnNames() as $name) {
        echo "            '" . $name . "',\n";
    }
} else {
    foreach ($generator->getTableSchema()->columns as $column) {
        $format = $generator->generateColumnFormat($column);
        echo "            '" . $column->name . ($format === 'text' ? "" : ":" . $format) . "',\n";
    }
}
?>
        ],
    ]) ?>

        </div>
    </div>
</div>
