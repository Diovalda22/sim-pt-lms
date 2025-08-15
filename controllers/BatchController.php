<?php

namespace app\controllers;

use app\models\Batch;
use app\models\BatchSearch;
use app\models\WarehouseTransaction;
use PDO;
use Yii;
use yii\base\ErrorException;
use yii\db\Exception;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * BatchController implements the CRUD actions for Batch model.
 */
class BatchController extends Controller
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
     * Lists all Batch models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BatchSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    // action for merging batch with name=merge render view merge.php
    public function actionMerge()
    {
        // get dupplicate Batch data with same product_id, gudang_id, sn, serial_number, expired_date, tanggal_produksi, no_izin_edar, harga_beli, supplier_id with createCommand
        $duplicates = Yii::$app->db->createCommand('
            SELECT id, product_id, gudang_id, serial_number, expired_date, tanggal_produksi, no_izin_edar, harga_beli, supplier_id, is_archived, count(*) as count
            FROM batch
            WHERE is_archived = 0
            GROUP BY product_id, gudang_id, serial_number, expired_date, tanggal_produksi, no_izin_edar, harga_beli, supplier_id
            HAVING count(*) > 1 AND is_archived = 0
        ')->queryAll(PDO::FETCH_OBJ);

        return $this->render('merge', [
            'duplicates' => $duplicates,
        ]);
    }

    public function actionMergeBatch($id)
    {
        $batch = Batch::findOne($id);

        // check is post request
        if($this->request->isPost){
            $act = $this->request->post('act');
            // get list id from post request batch_id
            $batch_ids = $this->request->post('batch_id');

            // check if batch_ids is empty
            if (empty($batch_ids)) {
                \Yii::$app->session->setFlash("error", "Tidak ada batch yang dipilih");
                return $this->refresh();
            }
            // check if batch_ids is array
            if (!is_array($batch_ids)) {
                \Yii::$app->session->setFlash("error", "Batch yang dipilih tidak valid");
                return $this->refresh();
            }



            if($act == 'archive'){

                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $batches = Batch::find()->where(['id' => $batch_ids])->all();
                    foreach ($batches as $b) {
                        /* @var $b Batch */
                        // check if batch is not archived
                        if ($b->is_archived) {
                            throw new ErrorException("Batch sudah terarsipkan tidak dapat di merge");
                        }

                        // archive batch
                        $b->is_archived = 1;
                        if (!$b->save()) {
                            throw new Exception("Gagal mengarsipkan batch");
                        }
                    }

                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Berhasil mengarsipkan batch');
                    return $this->redirect(['merge']);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    throw $e;
                }
            }

            if($act == 'merge') {

                // check if batch_ids array count < 2
                if (count($batch_ids) < 2) {
                    \Yii::$app->session->setFlash("error", "Batch yang dipilih tidak valid");
                    return $this->refresh();
                }

                // begin db transaction with try catch
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    // get list of batch with id in batch_ids
                    $batches = Batch::find()->where(['id' => $batch_ids])->all();
                    $total_qty = 0;
                    $list_no_batch = [];

                    // create new batch with same data from $batch
                    $new_batch = new Batch();
                    $new_batch->date = date('Y-m-d');
                    $new_batch->product_id = $batch->product_id;
                    $new_batch->gudang_id = $batch->gudang_id;
                    $new_batch->serial_number = $batch->serial_number;
                    $new_batch->expired_date = $batch->expired_date;
                    $new_batch->tanggal_produksi = $batch->tanggal_produksi;
                    $new_batch->no_izin_edar = $batch->no_izin_edar;
                    $new_batch->harga_beli = $batch->harga_beli;
                    $new_batch->supplier_id = $batch->supplier_id;
                    $new_batch->qty = $total_qty;

                    if (!$new_batch->save()) {
                        throw new Exception("Gagal membuat batch baru");
                    }

                    $jml_merge = 0;

                    foreach ($batches as $b) {
                        /* @var $b Batch */
                        // check if batch is not archived
                        if ($b->is_archived) {
                            throw new ErrorException("Batch sudah terarsipkan tidak dapat di merge");
                        }

                        $total_qty += $b->qty;

                        // create warehouse transaction to zeroing qty batch
                        $wt = new WarehouseTransaction();
                        $wt->date = date('Y-m-d');
                        $wt->product_id = $b->product_id;
                        $wt->gudang_id = $b->gudang_id;
                        $wt->batch_id = $b->id;
                        $wt->type = WarehouseTransaction::TYPE_CREDIT;
                        $wt->qty = $b->qty;
                        $wt->note = "Merge Batch : " . $new_batch->no;
                        if (!$wt->save()) {
                            throw new Exception("Gagal membuat transaksi gudang");
                        }

                        $jml_merge += $b->qty;

                        // archive batch
                        $b->is_archived = 1;
                        if (!$b->save()) {
                            throw new Exception("Gagal mengarsipkan batch");
                        }

                        $list_no_batch[] = $b->no;
                    }

                    $new_batch->note = "Merge Batch : " . implode(', ', $list_no_batch);
                    if (!$new_batch->save()) {
                        throw new Exception("Gagal membuat batch baru");
                    }


                    // create new warehouse transaction to add qty to new batch
                    $wt = new WarehouseTransaction();
                    $wt->date = date('Y-m-d');
                    $wt->product_id = $new_batch->product_id;
                    $wt->gudang_id = $new_batch->gudang_id;
                    $wt->batch_id = $new_batch->id;
                    $wt->type = WarehouseTransaction::TYPE_DEBIT;
                    $wt->qty = $jml_merge;
                    $wt->note = "Merge Batch : " . $new_batch->no;
                    if (!$wt->save()) {
                        throw new Exception("Gagal membuat transaksi gudang");
                    }

                    $transaction->commit();

                    \Yii::$app->session->setFlash("success", "Berhasil menggabungkan batch ke batch yang baru");
                    return $this->redirect(['view', 'id' => $new_batch->id]);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    throw $e;
                }
            }
        }


        // get duplicate batch by $batch->product_id, $batch->gudang_id, $batch->serial_number, $batch->expired_date,
        // $batch->tanggal_produksi, $batch->no_izin_edar, $batch->harga_beli, $batch->supplier_id
        $duplicates = Batch::find()
            ->where([
                'product_id' => $batch->product_id,
                'gudang_id' => $batch->gudang_id,
                'serial_number' => $batch->serial_number,
                'expired_date' => $batch->expired_date,
                'tanggal_produksi' => $batch->tanggal_produksi,
                'no_izin_edar' => $batch->no_izin_edar,
                'harga_beli' => $batch->harga_beli,
                'supplier_id' => $batch->supplier_id,
                'is_archived'=>0
            ])
            ->andWhere(['is_archived' => 0])
            ->all();


        return $this->render('merge-batch', [
            'duplicates' => $duplicates,
        ]);
    }

    /**
     * Displays a single Batch model.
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


    public function actionListByGudangProduct()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $gudang_id = $parents[0];
                $product_id = $parents[1];
                $out = [];

                if ($product_id && $gudang_id) {
                    foreach (Batch::find()->where(['gudang_id' => $gudang_id, 'product_id' => $product_id, 'is_archived' => 0])->andWhere('qty > 0')->all() as $batch) {
                        $out[] = ['id' => $batch->id, 'name' => $batch->fullname];
                    }
                }
                return ['output' => $out, 'selected' => ''];
            }
        }
        return ['output' => '', 'selected' => ''];
    }

    public function actionListByGudang($product_id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $gudang_id = $parents[0];
                $out = [];

                if ($product_id && $gudang_id) {
                    foreach (Batch::find()->where(['gudang_id' => $gudang_id, 'product_id' => $product_id, 'is_archived' => 0])->andWhere('qty > 0')->all() as $batch) {
                        $out[] = ['id' => $batch->id, 'name' => $batch->fullname];
                    }
                }
                return ['output' => $out, 'selected' => ''];
            }
        }
        return ['output' => '', 'selected' => ''];
    }

    public function actionArchive($id)
    {
        if (!$this->request->isPost)
            throw new MethodNotAllowedHttpException("Request tidak valid");

        $model = $this->findModel($id);
        $model->is_archived = 1;
        if (!$model->save()) {
            throw new ErrorException("Gagal mengarsipkan batch");
        }

        \Yii::$app->session->setFlash("success", "Berhasil mengarsipkan batch");

        return $this->redirect(['view', 'id' => $model->id]);
    }


    /**
     * Creates a new Batch model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Batch();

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
     * Updates an existing Batch model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->is_archived) {
            throw new BadRequestHttpException("Batch sudah terarsipkan");
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Batch model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->is_archived) {
            throw new BadRequestHttpException("Batch sudah terarsipkan");
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Batch model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Batch the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Batch::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
