<?php

namespace app\controllers;

use app\models\FakturPembelianPayment;
use app\models\FakturPembelianPaymentSearch;
use app\models\FakturPenjualanPayment;
use yii\base\ErrorException;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * FakturPembelianPaymentController implements the CRUD actions for FakturPembelianPayment model.
 */
class FakturPembelianPaymentController extends Controller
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
     * Lists all FakturPembelianPayment models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FakturPembelianPaymentSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single FakturPembelianPayment model.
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
     * @throws ErrorException
     * @throws NotFoundHttpException
     * @throws MethodNotAllowedHttpException
     */
//    public function actionGenerateTransaksiKas($id): \yii\web\Response
//    {
//        if(!$this->request->isPost){
//            throw new MethodNotAllowedHttpException("Request tidak valid");
//        }
//        $model  = $this->findModel($id);
//        $model->generateTransaksiKas();
//
//        \Yii::$app->session->setFlash('success', "Berhasil generate transaksi kas");
//
//        return $this->redirect(['view', 'id'=>$model->id]);
//    }

    public function actionPublish($id)
    {
        if (!$this->request->isPost) {
            throw new MethodNotAllowedHttpException("Request tidak valid");
        }
        $model = $this->findModel($id);
        $model->generateTransaksiKas();
        $model->status = $model::STATUS_PUBLISH;
        $model->save(false);

        \Yii::$app->session->setFlash('success', "Berhasil publish payment");

        return $this->redirect(['view', 'id' => $model->id]);
    }

    public function actionUnpublish($id)
    {
        if (!$this->request->isPost) {
            throw new MethodNotAllowedHttpException("Request tidak valid");
        }
        $model = $this->findModel($id);
        if ($model->transaksiKas) {
            $model->transaksiKas->delete();
        }
        $model->status = $model::STATUS_DRAFT;
        $model->save(false);

        \Yii::$app->session->setFlash('success', "Berhasil unpublish payment");

        return $this->redirect(['view', 'id' => $model->id]);
    }

    public function actionDownload($id)
    {
        $model = $this->findModel($id);
        if (!$model->file) {
            throw new NotFoundHttpException("File tidak ditemukan");
        }

        $path = $model->getUploadPath() . $model->file;

        if (!file_exists($path)) {
            throw new NotFoundHttpException("File tidak ditemukan");
        }

        return $this->response->sendFile($path, $model->no . '.pdf', [
            'inline' => true
        ]);
    }

    /**
     * Creates a new FakturPembelianPayment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FakturPembelianPayment();

        $faktur_pembelian_id = $this->request->get("faktur_pembelian_id");
        if ($faktur_pembelian_id) {
            $model->faktur_pembelian_id = $faktur_pembelian_id;
            $model->contact_id = $model->fakturPembelian->contact_id;
        }

        if ($model->date == null) {
            $model->date = date('Y-m-d');
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            $confirmed = $this->request->post("confirmed");
            if($model->amount > ($model->fakturPembelian->amount - $model->fakturPembelian->amount_paid) && !$confirmed){
                return $this->render('confirm_payment', [
                    'model' => $model,
                ]);
            }

            $model->file_upload = UploadedFile::getInstance($model, 'file');
            if ($model->save()) {
                $model->uploadFile();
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
     * Updates an existing FakturPembelianPayment model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if($model->status == FakturPembelianPayment::STATUS_PUBLISH)
            throw new ErrorException("Data yang terpublish tidak dapat di ubah / hapus");

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->file_upload = UploadedFile::getInstance($model, 'file');
            if ($model->save()) {
                $model->uploadFile();
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing FakturPembelianPayment model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if($model->status == FakturPembelianPayment::STATUS_PUBLISH)
            throw new ErrorException("Data yang terpublish tidak dapat di ubah / hapus");

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FakturPembelianPayment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return FakturPembelianPayment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = FakturPembelianPayment::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
