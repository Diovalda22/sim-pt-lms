<?php

/** @var yii\web\View $this */

/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\helpers\Url;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= \yii\bootstrap5\Html::encode($this->title) ?></title>
    <link href="<?= Url::base() ?>/lib/fontawesome/css/all.css" rel="stylesheet">
    <?php $this->head() ?>
</head>

<body>
    <?php $this->beginBody() ?>

    <div id="page-container">
        <main id="main-container">
            <div class="bg-image" style="background-image: url(<?= Url::base() ?>'/theme_assets/media/photos/photo14@2x.jpg');">
                <div class="hero-static d-flex align-items-center bg-primary-dark-op">
                    <div class="content">
                        <?= \yii\bootstrap5\Alert::widget() ?>
                        <?= $content ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>