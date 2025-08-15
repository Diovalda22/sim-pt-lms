<?php

use app\models\KategoriTransaksi;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\models\KategoriTransaksiSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Kategori Pengeluaran - Tree View';
$this->params['breadcrumbs'][] = ['label' => 'Kategori Pengeluaran', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Tree View';
?>
<div class="kategori-Pengeluaran-index">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Kategori Pengeluaran - Tree View</h3>
        </div>
        <div class="block-content">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Code</th>
                    <th class="text-center">Name</th>
                    <th class="text-end">Saldo</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $query = KategoriTransaksi::find();
                $query->andWhere(['type' => KategoriTransaksi::TYPE_PENGELUARAN])
                    ->andWhere('parent_id IS NULL');

                // loop until 4 level
                $n = 1;
                $total = 0;
                foreach ($query->all() as $kategori) {
                    /* @var $kategori KategoriTransaksi */
                    $total+= $kategori->getSumTransaksiKas();
                    $is_bold = $kategori->children ? 'fw-bold' : '';
                    ?>
                    <tr>
                        <td class="text-center <?= $is_bold ?>"><?= $n ?></td>
                        <td class="text-center <?= $is_bold ?>"><?= Html::a($kategori->code, ['view', 'id'=>$kategori->id]) ?></td>
                        <td class="<?= $is_bold ?>"><span><?= Html::a($kategori->name, ['view', 'id'=>$kategori->id]) ?></span></td>
                        <td class="text-end <?= $is_bold ?>"><?= Yii::$app->formatter->asCurrency($kategori->getSumTransaksiKas()) ?></td>
                    </tr>
                    <?php

                    $n++;
                    foreach ($kategori->children as $child) {
                        $is_bold = $child->children ? 'fw-bold' : '';
                        ?>
                        <tr>
                            <td class="text-center <?= $is_bold ?>"><?= $n ?></td>
                            <td class="text-center <?= $is_bold ?>"><?= Html::a($child->code, ['view', 'id'=>$kategori->id]) ?></td>
                            <td class="<?= $is_bold ?>"><span style="margin-left: 24px;"><?= Html::a($child->name, ['view', 'id'=>$kategori->id]) ?></span></td>
                            <td class="text-end <?= $is_bold ?>"><?= Yii::$app->formatter->asCurrency($child->getSumTransaksiKas()) ?></td>
                        </tr>
                        <?php
                        $n++;

                        foreach ($child->children as $child2) {
                            $is_bold = $child2->children ? 'fw-bold' : '';
                            ?>
                            <tr>
                                <td class="text-center <?= $is_bold ?>"><?= $n ?></td>
                                <td class="text-center <?= $is_bold ?>"><?= Html::a($child2->code, ['view', 'id'=>$kategori->id]) ?></td>
                                <td class="<?= $is_bold ?>"><span style="margin-left: 48px;"><?= Html::a($child2->name, ['view', 'id'=>$kategori->id]) ?></span></td>
                                <td class="text-end <?= $is_bold ?>"><?= Yii::$app->formatter->asCurrency($child2->getSumTransaksiKas()) ?></td>
                            </tr>
                            <?php
                            $n++;

                            foreach ($child2->children as $child3) {
                                $is_bold = $child3->children ? 'fw-bold' : '';
                                ?>
                                <tr>
                                    <td class="text-center <?= $is_bold ?>"><?= $n ?></td>
                                    <td class="text-center <?= $is_bold ?>"><?= Html::a($child3->code, ['view', 'id'=>$kategori->id]) ?></td>
                                    <td class="<?= $is_bold ?>"><span style="margin-left: 72px;"><?= Html::a($child3->name, ['view', 'id'=>$kategori->id]) ?></span></td>
                                    <td class="text-end <?= $is_bold ?>"><?= Yii::$app->formatter->asCurrency($child3->getSumTransaksiKas()) ?></td>
                                </tr>
                                <?php
                                $n++;
                            }

                        }
                    }

                }
                ?>
                </tbody>
                <tfoot>
                <tr class="table-success">
                    <th colspan="3">TOTAL</th>
                    <th class="text-end"><?= Yii::$app->formatter->asCurrency($total) ?></th>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
