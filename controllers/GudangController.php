<?php

namespace app\controllers;

use app\models\Gudang;
use app\models\GudangSearch;
use app\models\ProductSearch;
use app\models\WarehouseTransactionRusak;
use app\models\WarehouseTransactionRusakSearch;
use app\models\WarehouseTransactionSearch;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * GudangController implements the CRUD actions for Gudang model.
 */
class GudangController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Gudang models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new GudangSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Gudang model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        $params  = $this->request->queryParams;

        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->searchByGudang($model->id, $params);

        return $this->render('view', [
            'model' => $model,
            'dataProvider'=>$dataProvider,
            'searchModel'=>$searchModel
        ]);
    }

    public function  actionWhTransRusak($id){
        $gudang = $this->findModel($id);

        $searchModel = new WarehouseTransactionRusakSearch();
        $dataProvider = $searchModel->search($id, $this->request->queryParams);

        return $this->render('wh-trans-rusak', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'gudang'=>$gudang
        ]);
    }

    public function  actionViewWhTransRusak($id){
        $model  = WarehouseTransactionRusak::findOne($id);
        if(!$model){
            throw new NotFoundHttpException("Halaman tidak ditemukan");
        }

        return $this->render('view-wh-trans-rusak', [
            'model'=>$model
        ]);
    }

    /**
     * Creates a new Gudang model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Gudang();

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
     * Updates an existing Gudang model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Gudang model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Gudang model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Gudang the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Gudang::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
