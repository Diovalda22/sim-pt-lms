<?php

namespace app\controllers;

use app\models\Option;
use app\models\Product;
use app\models\Sales;
use app\models\SalesItems;
use app\models\SalesPayment;
use app\models\SalesRetur;
use app\models\SalesReturProduct;
use app\models\SalesReturProductOut;
use Exception;
use Yii;
use yii\base\ErrorException;
use yii\filters\AccessControl;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UnauthorizedHttpException;

class SettingController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'roles' => ['@'],
                        ],
                    ],
                ],
            ]);
    }
    public function beforeAction($action)
    {
        return parent::beforeAction($action);
    }
    public function actionIndex(){
        if($this->request->isPost){
            $options = $this->request->post('option');
            if(is_array($options)){
                foreach ($options as $key=>$value){
                    Option::set($key, $value);
                }

                Yii::$app->session->setFlash('success', 'Berhasil menyimpan pengaturan.');

                return $this->refresh();
            }
        }
        return $this->render('index');
    }
}