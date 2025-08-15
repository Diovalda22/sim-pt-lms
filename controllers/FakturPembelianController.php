<?php

namespace app\controllers;

use app\models\Contact;
use app\models\FakturPembelian;
use app\models\FakturPembelianItem;
use app\models\FakturPembelianSearch;
use app\models\PurchaseOrder;
use Yii;
use yii\base\ErrorException;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * FakturPembelianController implements the CRUD actions for FakturPembelian model.
 */
class FakturPembelianController extends Controller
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

    public function beforeAction($action)
    {
        if ($action->id == 'delete-item') {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    /**
     * Lists all FakturPembelian models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FakturPembelianSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionList($q = null, $id = null)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['results' => ['id' => '', 'text' => '']];
        if (!is_null($q)) {
            $query = FakturPembelian::find()
                ->where(['like', 'no', $q])
                ->limit(20);

            $data = [];
            foreach ($query->all() as $item) {
                $data[] = ['id' => $item->id, 'text' => $item->fullname];
            }
            $out['results'] = array_values($data);
        } elseif ($id > 0) {
            $model = FakturPembelian::findOne($id);
            if (!$model) {
                return $out;
            }
            $out['results'] = ['id' => $id, 'text' => $model->fullname];
        }
        return $out;
    }


    public function actionListByContact()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $contact_id = $parents[0];
                $out = [];

                foreach (FakturPembelian::find()->where(['contact_id' => $contact_id])->all() as $fp) {
                    $out[] = ['id' => $fp->id, 'name' => $fp->fullname];
                }
                return ['output' => $out, 'selected' => ''];
            }
        }
        return ['output' => '', 'selected' => ''];
    }


    /**
     * Displays a single FakturPembelian model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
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
     * Creates a new FakturPembelian model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {

        $model = new FakturPembelian();
        $model->date = date('Y-m-d');
        $model->status_payment = FakturPembelian::STATUS_PAYMENT_UNPAID;
        $model->save(false);
        $model->addEmptyItem();


        return $this->redirect(['update', 'id' => $model->id]);

//        $model = new FakturPembelian();
//
//        $modelSupplier = new Contact();
//        $modelSupplier->type = Contact::TYPE_VENDOR;
//
//        if ($model->sub_amount == null) {
//            $model->sub_amount = 0;
//        }
//        if ($model->tax_percent == null) {
//            $model->tax_percent = 0;
//        }
//        if ($model->tax_total == null) {
//            $model->tax_total = 0;
//        }
//        if ($model->discount == null) {
//            $model->discount = 0;
//        }
//        if ($model->amount == null) {
//            $model->amount = 0;
//        }
//
//
//
//        if ($this->request->isPost && $model->load($this->request->post())){
//            $model->file_upload = UploadedFile::getInstance($model, 'file');
//            if($model->save()) {
//                $model->uploadFile();
//                return $this->redirect(['view', 'id' => $model->id]);
//            }
//        } else {
//            $model->loadDefaultValues();
//        }
//
//        return $this->render('create', [
//            'model' => $model,
//            'modelSupplier'=>$modelSupplier
//        ]);
    }

    /**
     * Updates an existing FakturPembelian model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $modelSupplier = new Contact();
        $modelSupplier->type = Contact::TYPE_VENDOR;

        if ($this->request->isPost && $model->load($this->request->post())) {

            $trans = Yii::$app->db->beginTransaction();
            try {

                $load_item_po = $this->request->post("load_item_po");
                if ($load_item_po) {
                    if ($model->purchase_order_id) {
                        $po = PurchaseOrder::find()
                            ->where(['id' => $model->purchase_order_id])
                            ->one();

                        /* @var PurchaseOrder $po */
                        if($po){
                            foreach($po->purchaseOrderItems as $poItem){
                                $fp_item = FakturPembelianItem::find()
                                    ->where([
                                        'faktur_pembelian_id'=>$model->id,
                                        'purchase_order_item_id'=>$poItem->id
                                    ])->one();

                                if(!$fp_item){
                                    $fp_item = new FakturPembelianItem();
                                    $fp_item->faktur_pembelian_id = $model->id;
                                    $fp_item->purchase_order_item_id = $poItem->id;
                                    $fp_item->product_id = $poItem->product_id;
                                    $fp_item->qty = $poItem->qty;
                                    $fp_item->price = $poItem->price;
                                    $fp_item->discount = $poItem->discount;
                                    $fp_item->calculateTotal();

                                    $fp_item->save();
                                }
                            }
                        }
                    }
                }


                $fpItems = $this->request->post("FakturPembelianItem");
                if ($fpItems && is_array($fpItems)) {
                    foreach ($fpItems as $item) {
                        $fakturPembelianItem = FakturPembelianItem::findOne($item['id']);
                        if (!$fakturPembelianItem) {
                            continue;
                        }

                        unset($item['id']);
                        $fakturPembelianItem->load($item, '');
                        $fakturPembelianItem->calculateTotal();
                        $fakturPembelianItem->save(false);
                    }
                }

                $add_item = $this->request->post("add_item");
                if ($add_item) {
                    $model->addEmptyItem();
                }

                $model->file_upload = UploadedFile::getInstance($model, 'file');

                $model->calculateTotal();

                if (!$model->save()) {
                    throw new ErrorException("Gagal menyimpan Faktur Pembelian");
                }

                $trans->commit();

                $model->uploadFile();

                $save_and_view = $this->request->post("save_and_view");
                if ($save_and_view) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }

                return $this->refresh();
            } catch (\Exception $e) {
                Yii::error($e->getMessage());
                $trans->rollBack();
                throw $e;
            }
        }

        return $this->render('update', [
            'model' => $model,
            'modelSupplier' => $modelSupplier
        ]);
    }


    public function actionCreateSupplier()
    {
        if (!$this->request->isPost) {
            throw new MethodNotAllowedHttpException("Request tidak valid");
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = new Contact();
        $model->load($this->request->post());
        $model->type = Contact::TYPE_VENDOR;

        if ($model->save()) {
            return $this->asJson($model->toArray());
        } else {
            $first_error = $model->getFirstErrors();
            throw new \ErrorException("Gagal menyimpan vendor / supplier . Error : " . implode(", ", $first_error));
        }
    }

    public function actionDeleteItem($id)
    {
        if (!$this->request->isPost) {
            throw new MethodNotAllowedHttpException("Request tidak valid");
        }
        $fp_item = FakturPembelianItem::findOne($id);
        if (!$fp_item) {
            throw new NotFoundHttpException("Faktur pembelian Item tidak ditemukan");
        }

        $fp_item->delete();

        return $this->asJson(['success' => 1]);
    }


    /**
     * Deletes an existing FakturPembelian model.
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
     * Finds the FakturPembelian model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return FakturPembelian the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = FakturPembelian::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
