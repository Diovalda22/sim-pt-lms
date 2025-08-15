<?php

use app\models\Contact;
use app\models\Kas;
use app\models\KategoriTransaksi;
use app\models\TransaksiKas;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\TransaksiKas */
/* @var $form kartik\form\ActiveForm */


?>

<div class="transaksi-kas-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'kas_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Kas::find()->all(), 'id', 'name'),
                'options' => [
                    'placeholder' => 'Pilih Kas # ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'contact_id')->widget(Select2::class, [
                'data' => ArrayHelper::map(Contact::find()->all(), 'id', 'fullname'),
                'options' => [
                    'placeholder' => 'Pilih Contact ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>
        </div>
    </div>
    <div class="row">

        <div class="col-md-4">
            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true
                ],
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'type')
                ->dropDownList(ArrayHelper::merge(['' => '- Pilih -'], TransaksiKas::getTypeList()), ['class' => 'form-select']) ?>
        </div>

    </div>

    <?php

    $data_kategori_transaksi_lvl_1 = [];
    $data_kategori_transaksi_lvl_2 = [];
    $data_kategori_transaksi_lvl_3 = [];
    $data_kategori_transaksi_lvl_4 = [];

    $kategori_transaksi_lvl_1 = null;
    $kategori_transaksi_lvl_2 = null;
    $kategori_transaksi_lvl_3 = null;
    $kategori_transaksi_lvl_4 = null;
    if (!$model->isNewRecord) {
        // check if lvl 4
        if ($model->kategoriTransaksi->isLevel4()) {
            $data_kategori_transaksi_lvl_4 = [$model->kategoriTransaksi->id => $model->kategoriTransaksi->name];
            $data_kategori_transaksi_lvl_3 = [$model->kategoriTransaksi->parent->id => $model->kategoriTransaksi->parent->name];
            $data_kategori_transaksi_lvl_2 = [$model->kategoriTransaksi->parent->parent->id => $model->kategoriTransaksi->parent->parent->name];
            $data_kategori_transaksi_lvl_1 = [$model->kategoriTransaksi->parent->parent->parent->id => $model->kategoriTransaksi->parent->parent->parent->name];

            $kategori_transaksi_lvl_4 = $model->kategoriTransaksi->id;
            $kategori_transaksi_lvl_3 = $model->kategoriTransaksi->parent->id;
            $kategori_transaksi_lvl_2 = $model->kategoriTransaksi->parent->parent->id;
            $kategori_transaksi_lvl_1 = $model->kategoriTransaksi->parent->parent->parent->id;
        } elseif ($model->kategoriTransaksi->isLevel3()) {
            $data_kategori_transaksi_lvl_3 = [$model->kategoriTransaksi->id => $model->kategoriTransaksi->name];
            $data_kategori_transaksi_lvl_2 = [$model->kategoriTransaksi->parent->id => $model->kategoriTransaksi->parent->name];
            $data_kategori_transaksi_lvl_1 = [$model->kategoriTransaksi->parent->parent->id => $model->kategoriTransaksi->parent->parent->name];


            $kategori_transaksi_lvl_3 = $model->kategoriTransaksi->id;
            $kategori_transaksi_lvl_2 = $model->kategoriTransaksi->parent->id;
            $kategori_transaksi_lvl_1 = $model->kategoriTransaksi->parent->parent->id;
        } elseif ($model->kategoriTransaksi->isLevel2()) {
            $data_kategori_transaksi_lvl_2 = [$model->kategoriTransaksi->id => $model->kategoriTransaksi->name];
            $data_kategori_transaksi_lvl_1 = [$model->kategoriTransaksi->parent->id => $model->kategoriTransaksi->parent->name];


            $kategori_transaksi_lvl_2 = $model->kategoriTransaksi->id;
            $kategori_transaksi_lvl_1 = $model->kategoriTransaksi->parent->id;
        } elseif ($model->kategoriTransaksi->isLevel1()) {
            $data_kategori_transaksi_lvl_1 = [$model->kategoriTransaksi->id => $model->kategoriTransaksi->name];

            $kategori_transaksi_lvl_1 = $model->kategoriTransaksi->id;
        }
    }
    ?>

    <div class="row mb-3">
        <div class="col-md-3 ">
            <div>
                <label class="form-label">Kategori Lvl 1</label>
                <?php
                echo DepDrop::widget([
                    'name' => 'kategori_transaksi_id_lvl_1',
                    'id' => 'kategori_transaksi_id_lvl_1',
                    'type' => DepDrop::TYPE_SELECT2,
                    'options' => ['placeholder' => 'Pilih Kategori Transaksi ...'],
                    'data' => $data_kategori_transaksi_lvl_1,
                    'value'=>$kategori_transaksi_lvl_1,
                    'pluginOptions' => [
                        'depends' => ['transaksikas-type'],
                        'placeholder' => 'Pilih Kategori Transaksi ...',
                        'url' => Url::to(['/transaksi-kas/kategori-transaksi-by-type', 'parent_kas_id' => 0]),
                        'allowClear' => true
                    ],
                    'select2Options' => ['pluginOptions' => ['allowClear' => true]],
                ]);
                ?>
            </div>

        </div>
        <div class="col-md-3">
            <div>
                <label class="form-label">Kategori Lvl 2</label>
                <?php
                echo DepDrop::widget([
                    'name' => 'kategori_transaksi_id_lvl_2',
                    'id' => 'kategori_transaksi_id_lvl_2',
                    'type' => DepDrop::TYPE_SELECT2,
                    'options' => ['placeholder' => 'Pilih Kategori Transaksi ...'],
                    'data' => $data_kategori_transaksi_lvl_2,
                    'value'=>$kategori_transaksi_lvl_2,
                    'pluginOptions' => [
                        'depends' => ['kategori_transaksi_id_lvl_1'],
                        'placeholder' => 'Pilih Kategori Transaksi ...',
                        'url' => Url::to(['/transaksi-kas/kategori-transaksi-by-type', 'parent_kas_id' => 1]),
                        'allowClear' => true
                    ],
                    'select2Options' => ['pluginOptions' => ['allowClear' => true]],
                ]);
                ?>
            </div>
        </div>
        <div class="col-md-3">
            <div>
                <label class="form-label">Kategori Lvl 3</label>
                <?php
                echo DepDrop::widget([
                    'name' => 'kategori_transaksi_id_lvl_3',
                    'id' => 'kategori_transaksi_id_lvl_3',
                    'type' => DepDrop::TYPE_SELECT2,
                    'options' => ['placeholder' => 'Pilih Kategori Transaksi ...'],
                    'data' => $data_kategori_transaksi_lvl_3,
                    'value'=>$kategori_transaksi_lvl_3,
                    'pluginOptions' => [
                        'depends' => ['kategori_transaksi_id_lvl_2'],
                        'placeholder' => 'Pilih Kategori Transaksi ...',
                        'url' => Url::to(['/transaksi-kas/kategori-transaksi-by-type', 'parent_kas_id' => 1]),
                        'allowClear' => true
                    ],
                    'select2Options' => ['pluginOptions' => ['allowClear' => true]],
                ]);
                ?>
            </div>
        </div>
        <div class="col-md-3">
            <div>
                <label class="form-label">Kategori Lvl 4</label>
                <?php
                echo DepDrop::widget([
                    'name' => 'kategori_transaksi_id_lvl_4',
                    'id' => 'kategori_transaksi_id_lvl_4',
                    'type' => DepDrop::TYPE_SELECT2,
                    'options' => ['placeholder' => 'Pilih Kategori Transaksi ...'],
                    'data' => $data_kategori_transaksi_lvl_4,
                    'value'=>$kategori_transaksi_lvl_4,
                    'pluginOptions' => [
                        'depends' => ['kategori_transaksi_id_lvl_3'],
                        'placeholder' => 'Pilih Kategori Transaksi ...',
                        'url' => Url::to(['/transaksi-kas/kategori-transaksi-by-type', 'parent_kas_id' => 1]),
                        'allowClear' => true
                    ],
                    'select2Options' => ['pluginOptions' => ['allowClear' => true]],
                ]);
                ?>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'total', [
                'addon' => ['prepend' => ['content' => 'Rp']]
            ])->input('number', ['maxlength' => true, 'step' => 0.01]) ?>

        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'note')->textarea(['rows' => 3]) ?>
        </div>
    </div>

    <br />
    <h5 class="border-bottom pb-1">Keterangan Transfer Bank</h5>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'bank_nama')->textInput() ?>
            <?= $form->field($model, 'bank_no_rekening')->textInput() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'bank_nama_pemilik')->textInput() ?>
            <?= $form->field($model, 'bank_referensi')->textInput() ?>
        </div>
    </div>

    <hr />

    <div class="mb-3">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <script>
        <?php
        if($model->isNewRecord){
        ?>
        let type = document.getElementById('transaksikas-type');
        if (type) {
            // on document ready
            document.addEventListener("DOMContentLoaded", () => {
                type.value = '';
                setTimeout(() => {
                    type.value = '<?= $model->type ?>';
                    type.dispatchEvent(new Event('change'));
                }, 1000);
            });
        }
        <?php } ?>
    </script>

</div>
