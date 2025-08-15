<?php

namespace app\controllers;

use Yii;
use app\models\Batch;
use app\models\form\FormAdjustment;
use app\models\Product;
use app\models\StockOpname;
use app\models\StockOpnameProduct;
use app\models\StockOpnameSearch;
use app\models\StockOpnameWhTransaction;
use app\models\WarehouseTransaction;
use kartik\mpdf\Pdf;
use yii\base\ErrorException;
use yii\db\Exception;
use yii\helpers\Url;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * StockOpnameController implements the CRUD actions for StockOpname model.
 */
class StockOpnameController extends Controller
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
     * Lists all StockOpname models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new StockOpnameSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single StockOpname model.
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

    public function actionDownload($id){
        $model  =$this->findModel($id);

        $content = $this->renderPartial('_download', [
            'model'=>$model
        ]);

        // setup kartik\mpdf\Pdf component
        $pdf = new Pdf([
            // set to use core fonts only
            'mode' => Pdf::MODE_CORE,
            // A4 paper format
            'format' => Pdf::FORMAT_A4,
            // portrait orientation
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            // stream to browser inline
            'destination' => Pdf::DEST_BROWSER,
            // your html content input
            'content' => $content,
            // format content from your own css file if needed or use the
            // enhanced bootstrap css built by Krajee for mPDF formatting
            'cssFile' => '@vendor/kartik-v/yii2-mpdf/src/assets/kv-mpdf-bootstrap.min.css',
            // any css to be embedded if required
            'cssInline' => '.kv-heading-1{font-size:18px}',
            // set mPDF properties on the fly
            'options' => ['title' => 'Faktur Penjualan : '.$model->no],
            // call mPDF methods on the fly
            'methods' => [
                'SetHeader'=>[Yii::$app->name],
                'SetFooter'=>['{PAGENO}'],
            ]
        ]);

        // return the pdf output as per the destination setting
        return $pdf->render();

    }

    /**
     * Creates a new StockOpname model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new StockOpname();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['pilih-product', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionPilihProduct($id)
    {
        $model = $this->findModel($id);

        if($model->status == StockOpname::STATUS_PUBLISH){
            throw new BadRequestHttpException("Stock opname tidak dapat di edit / hapus");
        }

        if ($this->request->isPost) {
            $products = $this->request->post("products");


            if ($products && is_array($products)) {
                $ids = [];
                foreach ($products as $product_id) {
                    $product = Product::findOne($product_id);
                    if ($product) {
                        foreach ($product->getBatches()->where(['gudang_id' => $model->gudang_id, 'is_archived' => 0])->all() as $batch) {
                            /* @var $batch Batch */
                            $sop = StockOpnameProduct::find()->where([
                                'stock_opname_id' => $model->id,
                                'product_id' => $product->id,
                                'batch_id' => $batch->id
                            ])->one();
                            if (!$sop) {
                                $sop = new StockOpnameProduct();
                                $sop->stock_opname_id = $model->id;
                                $sop->product_id = $product->id;
                                $sop->batch_id = $batch->id;
                                $sop->system_stock = $batch->getPersediaanBefore($model->date);
                                $sop->actual_stock = 0;
                                $sop->diff = $sop->actual_stock - $sop->system_stock;
                                if (!$sop->save()) {
                                    throw new ErrorException("gagal menyimpan stock opname product");
                                }
                                if ($product->is_locked == 0) {
                                    $product->is_locked = 1;
                                    $product->save();
                                }
                            }

                            $ids[] = $sop->id;
                        }
                    }
                }

                // delete yang tidak ada di list
                StockOpnameProduct::deleteAll(['AND', ['stock_opname_id' => $model->id], ['NOT IN', 'id', $ids]]);

//                foreach($ids as $id){
//                    $sop = StockOpnameProduct::find()->where([
//                        'stock_opname_id'=>$model->id,
//                        'id'=>$id
//                    ])->one();
//
//                    if($sop){
//                        $sop->product->is_locked = 0;
//                        $sop->product->save();
//                        $sop->delete();
//                    }
//                }

//                $ids

                \Yii::$app->session->setFlash('success', 'Berhasil menyimpan pilihan produk');
                return $this->redirect(['input-stock', 'id' => $model->id]);
            }
        }

        return $this->render('pilih-product', [
            'model' => $model
        ]);
    }

    public function actionInputStock($id)
    {
        $model = $this->findModel($id);

        if($model->status == StockOpname::STATUS_PUBLISH){
            throw new BadRequestHttpException("Stock opname tidak dapat di edit / hapus");
        }

        if ($this->request->isPost) {
            $aktual_stock = $this->request->post("aktual_stock");
            if ($aktual_stock && is_array($aktual_stock)) {
                foreach ($aktual_stock as $sop_id => $act_stock) {
                    $sop = StockOpnameProduct::findOne($sop_id);
                    if ($sop) {
                        $sop->actual_stock = (float)$act_stock;
                        $sop->diff = $sop->actual_stock - $sop->system_stock;
                        $sop->save();
                    }
                }

                \Yii::$app->session->setFlash('success', 'Berhasil menyimpan kondisi stock');
                return $this->refresh();
            }
        }

        return $this->render('input-stock', [
            'model' => $model
        ]);
    }

    /**
     * @throws Exception
     * @throws ErrorException
     * @throws NotFoundHttpException
     * @throws \ErrorException
     */
    public function actionFormAdjustment($id)
    {
        $stockOpnameProduct = StockOpnameProduct::findOne($id);
        if (!$stockOpnameProduct) {
            throw new NotFoundHttpException("Halaman tidak ditemukan");
        }
        if ($stockOpnameProduct->stockOpname->status == StockOpname::STATUS_PUBLISH) {
            throw new ErrorException("Tidak bisa menambahkan transaksi penyeimbang pada stock opname yang sudah terpublish.");
        }

        $model = new FormAdjustment();
        $model->qty = abs($stockOpnameProduct->diff);

        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->validate()) {
                $trans = \Yii::$app->db->beginTransaction();

                try {
                    $wh = new WarehouseTransaction();
                    $wh->date = $model->date;
                    $wh->type = $model->jenis;
                    $wh->product_id = $stockOpnameProduct->product_id;
                    $wh->gudang_id = $stockOpnameProduct->stockOpname->gudang_id;
                    $wh->batch_id = $stockOpnameProduct->batch_id;
                    $wh->qty = $model->qty;
                    $wh->note = $model->note;

                    if (!$wh->save()) {
                        throw new \ErrorException("Gagal dalam menyimpan transaksi penyemimbang ".print_r($wh->getErrors(), true));
                    }

                    $soWh = new StockOpnameWhTransaction();
                    $soWh->stock_opname_id = $stockOpnameProduct->stock_opname_id;
                    $soWh->stock_opname_product_id = $stockOpnameProduct->id;
                    $soWh->warehouse_transaction_id = $wh->id;

                    if (!$soWh->save()) {
                        throw new \ErrorException("Gagal dalam menyimpan transaksi penyemimbang");
                    }

                    $stockOpnameProduct->updateAdjustStock();

                    $trans->commit();

                    \Yii::$app->session->setFlash('success', "Berhasil menyimpan transaksi penyeimbang");
                    return $this->redirect(['view', 'id' => $stockOpnameProduct->stock_opname_id]);
                } catch (\Exception $e) {
                    $trans->rollBack();
                    throw $e;
                }
            }
        }

        return $this->render('form-adjustment', [
            'stockOpnameProduct' => $stockOpnameProduct,
            'stockOpname' => $stockOpnameProduct->stockOpname,
            'model' => $model
        ]);
    }

    public function actionArchiveAllBatch($id){
        $stockOpname = StockOpname::findOne($id);
        if(!$stockOpname){
            throw new NotFoundHttpException("Halaman tidak ditemukan");
        }

        $trans = Yii::$app->db->beginTransaction();

        try {
            foreach ($stockOpname->stockOpnameProducts as $stockOpnameProduct) {
                if ($stockOpnameProduct->system_stock != 0 || $stockOpnameProduct->actual_stock != 0) {
                    continue;
                }

                $stockOpnameProduct->is_batch_archived = 1;
                if (!$stockOpnameProduct->save()) {
                    throw new ErrorException("Gagal menyimpan arsip batch");
                }
            }
            $trans->commit();
        }catch (\Exception $e){
            $trans->rollBack();
            throw $e;
        }

        \Yii::$app->session->setFlash('success', "Berhasil mengubah semua batch menjadi arsip");
        return $this->redirect(Url::to(['view', 'id' => $stockOpnameProduct->stock_opname_id]));
    }
    public function actionArchiveBatch($id){
        $stockOpnameProduct = StockOpnameProduct::findOne($id);
        if(!$stockOpnameProduct){
            throw new NotFoundHttpException("Halaman tidak ditemukan");
        }

        if ($stockOpnameProduct->system_stock != 0 || $stockOpnameProduct->actual_stock != 0) {
            throw new BadRequestHttpException("Batch masih memiliki quantity >= 1");
        }

        $stockOpnameProduct->is_batch_archived = 1;
        if(!$stockOpnameProduct->save()){
            throw new ErrorException("Gagal menyimpan arsip batch");
        }

        \Yii::$app->session->setFlash('success', "Berhasil mengubah batch menjadi arsip");
        return $this->redirect(Url::to(['view', 'id' => $stockOpnameProduct->stock_opname_id]).'#stock-opname-'.$id);
    }
    public function actionUnarchiveBatch($id){
        $stockOpnameProduct = StockOpnameProduct::findOne($id);
        if(!$stockOpnameProduct){
            throw new NotFoundHttpException("Halaman tidak ditemukan");
        }
        $stockOpnameProduct->is_batch_archived = 0;
        if(!$stockOpnameProduct->save()){
            throw new ErrorException("Gagal menyimpan arsip batch");
        }

        \Yii::$app->session->setFlash('success', "Berhasil membatalkan arsip batch");
        return $this->redirect(['view', 'id' => $stockOpnameProduct->stock_opname_id]);
    }

    public function actionPublish($id)
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException("Request tidak valid");
        }
        $model = $this->findModel($id);

        if($model->status == StockOpname::STATUS_PUBLISH){
            throw new BadRequestHttpException("Stock opname tidak dapat di edit / hapus");
        }

        foreach ($model->stockOpnameProducts as $index => $sop) {
            $seimbang = false;

            if ($sop->diff == 0 && $sop->adjust_stock == 0) {
                $seimbang = true;
            }

            if ($sop->diff != 0 && ($sop->adjust_stock + $sop->system_stock) == $sop->actual_stock) {
                $seimbang = true;
            }

            if (!$seimbang) {
                \Yii::$app->session->setFlash("error", "Stock opname belum seimbang");
                return $this->redirect(['view', 'id'=>$model->id]);
            }
        }

        $trans = \Yii::$app->db->beginTransaction();
        try {
            $model->status = StockOpname::STATUS_PUBLISH;
            if (!$model->save()) {
                throw new ErrorException("Gagal publish stock opname");
            }

            // arsip batch
            foreach($model->stockOpnameProducts as $sop){
                /* @var $sop StockOpnameProduct */
                if($sop->is_batch_archived == 1){
                    $sop->batch->is_archived = 1;
                    if(!$sop->batch->save()){
                        throw new ErrorException("Batch gagal di arsipkan");
                    }
                }
            }

            /// set is_valid warehouse transaction
            $last_id_wh = null;
            if($model->stockOpnameWhTransactions){
                foreach($model->stockOpnameWhTransactions as $sowh){
                    if($last_id_wh == null)
                        $last_id_wh = $sowh->warehouse_transaction_id;
                    else{
                        if($last_id_wh < $sowh->warehouse_transaction_id){
                            $last_id_wh = $sowh->warehouse_transaction_id;
                        }
                    }
                }
            }

            if($last_id_wh == null){
                $wh = WarehouseTransaction::find()
                    ->where(['gudang_id'=>$model->gudang_id])
                    ->orderBy('id DESC')->one();
                if($wh){
                    $last_id_wh = $wh->id;
                }
            }

            if($last_id_wh){
                WarehouseTransaction::updateAll([
                    'is_valid'=>1,
                    'stock_opname_id'=>$model->id
                ], [
                    'AND',
                    ['gudang_id'=>$model->gudang_id],
                    ['<=', 'id', $last_id_wh]
                ]);
            }

            $trans->commit();
            \Yii::$app->session->setFlash("success", "Stock opname berhasil di publish");
            return $this->redirect(['view', 'id'=>$model->id]);
        }catch (\Exception $e){
            $trans->rollBack();
            \Yii::$app->session->setFlash("error", $e->getMessage());
            return $this->redirect(['view', 'id'=>$model->id]);
        }

    }

    /**
     * Updates an existing StockOpname model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if($model->status == StockOpname::STATUS_PUBLISH){
            throw new BadRequestHttpException("Stock opname tidak dapat di edit / hapus");
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing StockOpname model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model  = $this->findModel($id);

        if($model->status == StockOpname::STATUS_PUBLISH){
            throw new BadRequestHttpException("Stock opname tidak dapat di edit / hapus");
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the StockOpname model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return StockOpname the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = StockOpname::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
