<?php

use yii\helpers\Html;

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';


Yii::$container->set('kartik\grid\DataColumn', [
    'vAlign' => 'middle',
    //    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'id' => null],
]);

Yii::$container->set('kartik\grid\GridView', [
    //    'tableOptions' => ['class'=>'table-sm'],
]);


Yii::$container->set('yii\widgets\LinkPager', [
    'firstPageLabel' => "First",
    'lastPageLabel' => "Last",
]);


\Yii::$container->set('kartik\grid\ActionColumn', [
    'width'   => '170px',
    'buttons' => [
        'view'   => function ($url, $model, $key) {
            return Html::a('<span class="fas fa-eye"></span>', $url, [
                'class'     => 'btn btn-sm btn-info',
                'title'     => 'Lihat',
                'data-pjax' => '0',
            ]);
        },
        'update' => function ($url, $model, $key) {
            return Html::a('<span class="fas fa-pencil-alt"></span>', $url, [
                'class'     => 'btn btn-sm btn-primary',
                'title'     => 'Lihat',
                'data-pjax' => '0',
            ]);
        },
        'delete' => function ($url, $model, $key) {
            return Html::a('<span class="fas fa-trash"></span>', $url, [
                'class'        => 'btn btn-sm btn-danger',
                'title'        => 'Lihat',
                'data-pjax'    => '0',
                'data-method'  => 'post',
                'data-confirm' => 'Apakah anda yakin ingin menghapus data ini?',
            ]);
        },
    ]
]);

$config = [
    'id'         => 'basic',
    'basePath'   => dirname(__DIR__),
    'bootstrap'  => ['log'],
    'name'       => 'PT LABOINDO MITRA SEHATI',
    'language'   => 'id',
    'timeZone'   => 'Asia/Jakarta',
    'aliases'    => [
        '@app' => dirname(__DIR__),
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@widgets' => '@app/widgets',
    ],
    'components' => [
        'request'      => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'uNjBf3Lj793k9T2rMdTmNo6-BrsSIoUZ',
            'parsers'             => [
                'multipart/form-data' => 'yii\web\MultipartFormDataParser',
                'application/json'    => 'yii\web\JsonParser',
            ],
        ],
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],
        'formatter'    => [
            'currencyCode' => 'Rp ',
            'nullDisplay'  => '-',
            'timeZone' => 'Asia/Jakarta'
        ],
        'cache'        => [
            'class' => 'yii\caching\FileCache',
        ],
        'user'         => [
            'identityClass'   => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer'       => [
            'class'            => 'yii\swiftmailer\Mailer',
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure transport
            // for the mailer to send real emails.
            'useFileTransport' => true,
        ],
        'log'          => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets'    => [
                [
                    'class'  => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db'           => $db,
        'urlManager'   => [
            'enablePrettyUrl' => true,
            'showScriptName'  => false,
            'rules'           => [],
        ],
    ],
    'as access' => [
        'class' => '\hscstudio\mimin\components\AccessControl',
        'allowActions' => [
            // add wildcard allowed action here!
            'site/*',
            'debug/*',
            'mimin/*', // only in dev mode
        ],
    ],
    'params'     => $params,
    'modules'    => [
        'gridview' => [
            'class' => '\kartik\grid\Module'
        ],
        'mimin' => [
            'class' => '\hscstudio\mimin\Module',
        ],
    ]
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '::1', '172.*'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '::1', '172.*'],
        'generators' => [
            'app\components\generator_crud\Generator'
        ]
    ];
}

return $config;
