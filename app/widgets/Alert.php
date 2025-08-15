<?php

namespace app\widgets;

use yii\base\Widget;

class Alert extends Widget
{
    public function run()
    {
        $session = \Yii::$app->session;
        $flashes = $session->getAllFlashes();

        foreach ($flashes as $type => $message) {
            echo \yii\bootstrap5\Alert::widget([
                'options' => ['class' => 'alert alert-' . $type],
                'body' => $message
            ]);
        }
    }
}
