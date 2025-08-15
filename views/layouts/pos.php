<?php

/** @var yii\web\View $this */

/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Html;
use yii\helpers\Url;

AppAsset::register($this);

$a = Yii::$app->controller->action->id;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link href="<?= Url::base() ?>/lib/fontawesome/css/all.css" rel="stylesheet">
    <script type="text/javascript" src="<?=Url::base() ?>/lib/vue/vue.min.js"></script>
    <style>
        .shortcut kbd{
            background: rgba(65, 65, 65, 0.89);
        }
        .shortcut {
            font-size: 13px;
        }
        .shortcut .ls{
            margin-bottom: 2px;
        }
    </style>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<div class="d-flex h-100">
    <div id="side" class="w-250 bg-side text-white mr-2" style="height: 100%">
        <div class="p-3">
            <div class="mb-4">
                <a href="<?= Url::to(['/']) ?>"><img src="<?= Url::base() ?>/images/logo.jpeg" class="w-100 h-auto border"/></a>
            </div>
            <div class="h4">Sistem POS</div>
            <div>PT LABOINDO MITRA SEHATI</div>
            <hr class="border-bottom"/>
            <ul class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                <li class="nav-item">
                    <a class="nav-link<?= $a == 'index' ? ' active' : '' ?>"
                       href="<?= Url::to(['/pos']) ?>">Pejualan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $a == 'payment' ? ' active' : '' ?>"
                       href="<?= Url::to(['/pos/payment']) ?>">Pembayaran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $a == 'print' ? ' active' : '' ?>"
                       href="<?= Url::to(['/pos/print']) ?>">Cetak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $a == 'retur' ? ' active' : '' ?>"
                       href="<?= Url::to(['/pos/retur']) ?>">Retur</a>
                </li>
            </ul>

            <hr/>

            <div>
                <div class="text-muted">Tanggal :</div>
                <?= date('l d, M Y') ?>
            </div>
            <br />

            <div class="shortcut">
                <h6>Shortcut :</h6>
                <div class="ls">
                    <kbd>ctrl</kbd> +
                    <kbd>+</kbd> = Penjualan Baru
                </div>
                <div class="ls">
                    <kbd>ctrl</kbd> +
                    <kbd>i</kbd> = Tambah / Insert Produk
                </div>
                <div class="ls">
                    <kbd>ctrl</kbd> +
                    <kbd>s</kbd> = Simpan Penjualan
                </div>
                <div class="ls">
                    <kbd>ctrl</kbd> +
                    <kbd>b</kbd> = Bayar Penjualan
                </div>
                <div class="ls">
                    <kbd>ctrl</kbd> +
                    <kbd>p</kbd> = Cetak Penjualan
                </div>
            </div>
        </div>
    </div>
    <div class="flex-grow-1 py-4 overflow-auto">
        <div class="container-fluid ">
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    </div>
</div>

<script>
    document.addEventListener("keydown", function(e){
        // console.log(e.key)
        if(e.ctrlKey && e.key == '+') {
            e.preventDefault();
            window.location.href = "<?= Url::base(true) ?>/pos/index"
        }
        if(e.ctrlKey && e.key == 'i') {
            e.preventDefault();
            $("#scanBarCode").select2("open");
        }
        if(e.ctrlKey && e.key == 's') {
            e.preventDefault();
            $("#w0").submit();
        }
        if(e.ctrlKey && e.key == 'b') {
            e.preventDefault();
            document.querySelector("#btn-bayar").click();
        }
        if(e.ctrlKey && e.key == 'p') {
            e.preventDefault();
            document.querySelector("#btn-cetak").click();
        }
    });
</script>


<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
