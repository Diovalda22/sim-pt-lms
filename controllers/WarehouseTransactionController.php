<?php

namespace app\controllers;

use app\models\StockOpnameProduct;
use app\models\WarehouseTransaction;
use app\models\WarehouseTransactionSearch;
use Yii;
use yii\base\ErrorException;
use yii\filters\AccessControl;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UnauthorizedHttpException;

/**
 * WarehouseTransactionController implements the CRUD actions for WarehouseTransaction model.
 */
class WarehouseTransactionController extends Controller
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
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }
    public function beforeAction($action)
    {
        return parent::beforeAction($action);
    }

    /**
     * Lists all WarehouseTransaction models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new WarehouseTransactionSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single WarehouseTransaction model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new WarehouseTransaction model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new WarehouseTransaction();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing WarehouseTransaction model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     * @throws ErrorException
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if($model->is_valid){
            throw new BadRequestHttpException("Warehouse Transcation berstatus valid dan tidak bisa di edit / hapus.");
        }

        $stock_opname_id = $this->request->get("stock_opname_id");

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            if($stock_opname_id){
                $sop = StockOpnameProduct::find()->where([
                    'stock_opname_id'=>$stock_opname_id,
                    'product_id'=>$model->product_id,
                    'batch_id'=>$model->batch_id
                ])->one();
                /* @var $sop StockOpnameProduct */
                $sop->updateAdjustStock();

                return $this->redirect(['/stock-opname/view', 'id' => $stock_opname_id]);
            }
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing WarehouseTransaction model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     * @throws ErrorException
     */
    public function actionDelete($id)
    {
        $stock_opname_id = $this->request->get("stock_opname_id");
        $model = $this->findModel($id);
        if($model->is_valid){
            throw new BadRequestHttpException("Warehouse Transcation berstatus valid dan tidak bisa di edit / hapus.");
        }
        $model->delete();

        if($stock_opname_id){
            $sop = StockOpnameProduct::find()->where([
                'stock_opname_id'=>$stock_opname_id,
                'product_id'=>$model->product_id,
                'batch_id'=>$model->batch_id
            ])->one();
            /* @var $sop StockOpnameProduct */
            $sop->updateAdjustStock();

            return $this->redirect(['/stock-opname/view', 'id' => $stock_opname_id]);
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the WarehouseTransaction model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return WarehouseTransaction the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = WarehouseTransaction::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
