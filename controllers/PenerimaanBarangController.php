<?php

namespace app\controllers;

use app\models\FakturPembelianItem;
use app\models\PenerimaanBarang;
use app\models\PenerimaanBarangProduct;
use app\models\PenerimaanBarangSearch;
use app\models\PurchaseOrder;
use app\models\PurchaseOrderItem;
use app\models\SuratJalan;
use yii\base\ErrorException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * PenerimaanBarangController implements the CRUD actions for PenerimaanBarang model.
 */
class PenerimaanBarangController extends Controller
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
     * Lists all PenerimaanBarang models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PenerimaanBarangSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PenerimaanBarang model.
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

    public function actionPublish($id){
        if(!$this->request->isPost){
            throw new MethodNotAllowedHttpException("Anda tidak dapat mengakses halaman ini");
        }

        $model = $this->findModel($id);
        $model->status = PenerimaanBarang::STATUS_PUBLISH;
        $model->save();

        \Yii::$app->session->setFlash('success', 'Data berhasil di simpan');
        return $this->redirect(['view', 'id'=>$model->id]);
    }
    public function actionUnpublish($id){
        if(!$this->request->isPost){
            throw new MethodNotAllowedHttpException("Anda tidak dapat mengakses halaman ini");
        }

        $model = $this->findModel($id);
        $model->status = PenerimaanBarang::STATUS_DRAFT;
        $model->save();

        \Yii::$app->session->setFlash('success', 'Data berhasil di simpan');
        return $this->redirect(['view', 'id'=>$model->id]);
    }

    public function actionDaftarBarang($id)
    {
        $model = $this->findModel($id);

        if($model->isPublish()){
            \Yii::$app->session->setFlash('danger', 'Data yang sudah terpublish tidak bisa di edit');
            return $this->redirect(['view', 'id'=>$model->id]);
        }

        $penerimaanBarangProduct = new PenerimaanBarangProduct();

        if ($this->request->isPost) {

            $act_delete = $this->request->post("act_delete");
            if($act_delete){
                $p = PenerimaanBarangProduct::findOne($act_delete);
                if($p){
                    $p->delete();
                    \Yii::$app->session->setFlash("success", "Berhasil di hapuss");
                    return $this->refresh();
                }
            }

            $items = $this->request->post("items");
            if($items && is_array($items)){
                foreach($items as $id=>$item){
                    $modelItem = PenerimaanBarangProduct::findOne($id);
                    if($modelItem ){
                        $modelItem->tanggal_produksi = $item['tanggal_produksi'];
                        $modelItem->expired_date = $item['expired_date'];
                        $modelItem->serial_number = $item['serial_number'];
//                        $modelItem->no_izin_edar = $item['no_izin_edar'];
                        $modelItem->qty_diterima = $item['qty_diterima'];
                        $modelItem->qty_sisa = $item['qty_sisa'];
                        $modelItem->note = $item['note'];
                        $modelItem->save();
                    }
                }
                \Yii::$app->session->setFlash("success", "Perubahan berhasil di simpan");
                return $this->refresh();
            }

            if($penerimaanBarangProduct->load($this->request->post())) {
                $penerimaanBarangProduct->penerimaan_barang_id = $model->id;

                if ($model->fakturPembelian) {
//                    $po_item_product = PurchaseOrderItem::find()
//                        ->where([
//                            'purchase_order_id' => $model->purchaseOrder->id,
//                            'product_id' => $penerimaanBarangProduct->product_id,
//                        ])
//                        ->one();

                    $faktur_pemb_item = FakturPembelianItem::findOne($penerimaanBarangProduct->faktur_pembelian_item_id);
                    if ($faktur_pemb_item) {
                        /* @var $faktur_pemb_item FakturPembelianItem */
                        $penerimaanBarangProduct->qty_faktur = (float) $faktur_pemb_item->qty;
                        $penerimaanBarangProduct->qty_sisa = $penerimaanBarangProduct->qty_faktur - $penerimaanBarangProduct->qty_diterima;
                    }
                }

                if ($penerimaanBarangProduct->save()) {
                    \Yii::$app->session->setFlash("success", "Produk berhasil ditambahkan");
                    return $this->refresh();
                }
            }
        }

        return $this->render('daftar-barang', [
            'model' => $model,
            'penerimaanBarangProduct' => $penerimaanBarangProduct
        ]);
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
     * Creates a new PenerimaanBarang model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PenerimaanBarang();

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->file_upload = UploadedFile::getInstance($model, 'file');
            if ($model->save()) {
                $model->uploadFile();
                return $this->redirect(['daftar-barang', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing PenerimaanBarang model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if($model->isPublish()){
            \Yii::$app->session->setFlash('danger', 'Data yang sudah terpublish tidak bisa di edit');
            return $this->redirect(['view', 'id'=>$model->id]);
        }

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
     * Deletes an existing PenerimaanBarang model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model  = $this->findModel($id);

        if($model->isPublish()){
            \Yii::$app->session->setFlash('danger', 'Data yang sudah terpublish tidak bisa di edit');
            return $this->redirect(['view', 'id'=>$model->id]);
        }
        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the PenerimaanBarang model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return PenerimaanBarang the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = PenerimaanBarang::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
