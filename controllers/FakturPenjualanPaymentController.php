<?php

namespace app\controllers;

use app\models\FakturPenjualan;
use app\models\FakturPenjualanPayment;
use app\models\FakturPenjualanPaymentSearch;
use kartik\mpdf\Pdf;
use Yii;
use yii\base\ErrorException;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * FakturPenjualanPaymentController implements the CRUD actions for FakturPenjualanPayment model.
 */
class FakturPenjualanPaymentController extends Controller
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
     * Lists all FakturPenjualanPayment models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FakturPenjualanPaymentSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionDownloadFile($id)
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


    public function actionDownload($id)
    {
        $model = $this->findModel($id);
        // get your HTML raw content without any layouts or scripts
        $content = $this->renderPartial('_download', [
            'model' => $model
        ]);

        // setup kartik\mpdf\Pdf component
        $pdf = new Pdf([
            // set to use core fonts only
            'mode' => Pdf::MODE_CORE,
            // A4 paper format
            'format' => Pdf::FORMAT_A4,
            // portrait orientation
            'orientation' => Pdf::ORIENT_PORTRAIT,
            // stream to browser inline
            'destination' => Pdf::DEST_BROWSER,
            // your html content input
            'content' => $content,
            // format content from your own css file if needed or use the
            // enhanced bootstrap css built by Krajee for mPDF formatting
            'cssFile' => '@vendor/kartik-v/yii2-mpdf/src/assets/kv-mpdf-bootstrap.min.css',
            // any css to be embedded if required
            'cssInline' => '.kv-heading-1{font-size:18px}  .table-bordered td, .table-bordered th { border-color: #000000 !important; }',
            // set mPDF properties on the fly
            'options' => ['title' => 'Receipt Pembayaran : ' . $model->no],
            // call mPDF methods on the fly
            'methods' => [
                'SetHeader' => [Yii::$app->name],
                'SetFooter' => ['{PAGENO}'],
            ]
        ]);

        // return the pdf output as per the destination setting
        return $pdf->render();
    }


    /**
     * Displays a single FakturPenjualanPayment model.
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
        if($model->transaksiKas){
            $model->transaksiKas->delete();
        }
        $model->status = $model::STATUS_DRAFT;
        $model->save(false);

        \Yii::$app->session->setFlash('success', "Berhasil unpublish payment");

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Creates a new FakturPenjualanPayment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FakturPenjualanPayment();

        $faktur_penjualan_id = $this->request->get("faktur_penjualan_id");
        if ($faktur_penjualan_id) {
            $model->faktur_penjualan_id = $faktur_penjualan_id;
            $fp = $model->getFakturPenjualan()->one();
            if ($fp) {
                /* @var $fp FakturPenjualan */
                $model->contact_id = $fp->contact_id;
            }
        }

        if ($model->date == null) {
            $model->date = date('Y-m-d');
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            $confirmed = $this->request->post("confirmed");
            if($model->amount > ($model->fakturPenjualan->amount - $model->fakturPenjualan->amount_paid) && !$confirmed){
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
     * Updates an existing FakturPenjualanPayment model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if($model->status == FakturPenjualanPayment::STATUS_PUBLISH)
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
     * Deletes an existing FakturPenjualanPayment model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if($model->status == FakturPenjualanPayment::STATUS_PUBLISH)
            throw new ErrorException("Data yang terpublish tidak dapat di ubah / hapus");

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FakturPenjualanPayment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return FakturPenjualanPayment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = FakturPenjualanPayment::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
