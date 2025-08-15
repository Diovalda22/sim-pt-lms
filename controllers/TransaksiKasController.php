<?php

namespace app\controllers;

use app\models\Batch;
use app\models\Kas;
use app\models\KategoriTransaksi;
use app\models\TransaksiKas;
use app\models\TransaksiKasSearch;
use kartik\mpdf\Pdf;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UnauthorizedHttpException;

/**
 * TransaksiKasController implements the CRUD actions for TransaksiKas model.
 */
class TransaksiKasController extends Controller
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
     * Lists all TransaksiKas models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TransaksiKasSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TransaksiKas model.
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
            'cssInline' => '.kv-heading-1{font-size:18px}',
            // set mPDF properties on the fly
            'options' => ['title' => 'Transaksi Kas : ' . $model->no],
            // call mPDF methods on the fly
            'methods' => [
                'SetHeader' => [Yii::$app->name],
                'SetFooter' => ['{PAGENO}'],
            ]
        ]);

        // return the pdf output as per the destination setting
        return $pdf->render();
    }


    public function actionKategoriTransaksiByType()
    {
        $parent_kas_id = $this->request->get('parent_kas_id'); // true or false
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $type = $parents[0];
                $parent_id = isset($parents[1]) ? $parents[1] : null;
                $out = [];

                if ($parent_kas_id !== null) {
                    $q = KategoriTransaksi::find();
                    if ($parent_kas_id == 1) {
                        $q->andWhere(['parent_id' => $type]);
                    } else {
                        $q->andWhere(['parent_id' => null]);
                    }
                    foreach ($q->all() as $id => $kas) {
                        $out[] = ['id' => $kas->id, 'name' => $kas->name];
                    }
                } else {
                    foreach (KategoriTransaksi::listParent($type) as $id => $name) {
                        $out[] = ['id' => $id, 'name' => $name];
                    }
                }
                return ['output' => $out, 'selected' => ''];
            }
        }
        return ['output' => '', 'selected' => ''];
    }


    /**
     * Creates a new TransaksiKas model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new TransaksiKas();

        $kas_id = $this->request->get('kas_id');

        if ($kas_id != null)
            $model->kas_id = $kas_id;

        $model->date = date('Y-m-d');
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // validate kategori_transaksi
                $kategori_transaksi_id_lvl_1 = $this->request->post('kategori_transaksi_id_lvl_1');
                $kategori_transaksi_id_lvl_2 = $this->request->post('kategori_transaksi_id_lvl_2');
                $kategori_transaksi_id_lvl_3 = $this->request->post('kategori_transaksi_id_lvl_3');
                $kategori_transaksi_id_lvl_4 = $this->request->post('kategori_transaksi_id_lvl_4');

                if($kategori_transaksi_id_lvl_1) {
                    $model->kategori_transaksi_id = $kategori_transaksi_id_lvl_1;
                }
                if($kategori_transaksi_id_lvl_2) {
                    $model->kategori_transaksi_id = $kategori_transaksi_id_lvl_2;
                }
                if($kategori_transaksi_id_lvl_3) {
                    $model->kategori_transaksi_id = $kategori_transaksi_id_lvl_3;
                }
                if($kategori_transaksi_id_lvl_4) {
                    $model->kategori_transaksi_id = $kategori_transaksi_id_lvl_4;
                }

                if($model->kategori_transaksi_id == null) {
                    $model->addError('total', 'Kategori Transaksi tidak boleh kosong');
                }else{
                    $kategori_transaksi = KategoriTransaksi::findOne($model->kategori_transaksi_id);
                    if($kategori_transaksi->children){
                        $model->addError('total', 'Kategori Transaksi tidak boleh memiliki sub kategori');
                    }
                }


                if (!$model->hasErrors() && $model->save()) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new TransaksiKas model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionDeposit($id)
    {
        $model = new TransaksiKas();

        $kas = Kas::findOne($id);
        if (!$kas) {
            throw new NotFoundHttpException("Kas tidak ditemukan");
        }
        $model->kas_id = $id;
        $model->date = date('Y-m-d');
        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->kas_id = $id;
            $model->is_deposit = 1;
            $model->type = TransaksiKas::TYPE_DEBIT;
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('deposit', [
            'model' => $model,
            'kas' => $kas
        ]);
    }

    public function actionWithdraw($id)
    {
        $model = new TransaksiKas();

        $kas = Kas::findOne($id);
        if (!$kas) {
            throw new NotFoundHttpException("Kas tidak ditemukan");
        }
        $model->kas_id = $id;
        $model->date = date('Y-m-d');
        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->kas_id = $id;
            $model->type = TransaksiKas::TYPE_CREDIT;
            $model->is_withdraw = 1;
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('withdraw', [
            'model' => $model,
            'kas' => $kas
        ]);
    }

    /**
     * Updates an existing TransaksiKas model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {

            if($model->is_deposit || $model->is_withdraw){
                // no need to validate kategori_transaksi
            }else {
                // validate kategori_transaksi
                $kategori_transaksi_id_lvl_1 = $this->request->post('kategori_transaksi_id_lvl_1');
                $kategori_transaksi_id_lvl_2 = $this->request->post('kategori_transaksi_id_lvl_2');
                $kategori_transaksi_id_lvl_3 = $this->request->post('kategori_transaksi_id_lvl_3');
                $kategori_transaksi_id_lvl_4 = $this->request->post('kategori_transaksi_id_lvl_4');

                if ($kategori_transaksi_id_lvl_1) {
                    $model->kategori_transaksi_id = $kategori_transaksi_id_lvl_1;
                }
                if ($kategori_transaksi_id_lvl_2) {
                    $model->kategori_transaksi_id = $kategori_transaksi_id_lvl_2;
                }
                if ($kategori_transaksi_id_lvl_3) {
                    $model->kategori_transaksi_id = $kategori_transaksi_id_lvl_3;
                }
                if ($kategori_transaksi_id_lvl_4) {
                    $model->kategori_transaksi_id = $kategori_transaksi_id_lvl_4;
                }

                if ($model->kategori_transaksi_id == null) {
                    $model->addError('total', 'Kategori Transaksi tidak boleh kosong');
                } else {
                    $kategori_transaksi = KategoriTransaksi::findOne($model->kategori_transaksi_id);
                    if ($kategori_transaksi->children) {
                        $model->addError('total', 'Kategori Transaksi tidak boleh memiliki sub kategori');
                    }
                }
            }

            if(!$model->hasErrors() && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TransaksiKas model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $kas_id = $model->kas_id;
        $model->delete();

        $from_kas = $this->request->get("from_kas");
        if ($from_kas) {
            return $this->redirect(['/kas/view', 'id' => $kas_id]);
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the TransaksiKas model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return TransaksiKas the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TransaksiKas::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
