<?php

namespace app\controllers;

use app\models\Contact;
use app\models\FakturPenjualan;
use app\models\FakturPenjualanItem;
use app\models\PenerimaanBarangProduct;
use app\models\PurchaseOrderItem;
use app\models\SuratJalan;
use app\models\SuratJalanProduct;
use app\models\SuratJalanSearch;
use app\models\User;
use Exception;
use kartik\mpdf\Pdf;
use Mpdf\Tag\P;
use Yii;
use yii\base\ErrorException;
use yii\data\ActiveDataProvider;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * SuratJalanController implements the CRUD actions for SuratJalan model.
 */
class SuratJalanController extends Controller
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
     * Lists all SuratJalan models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new SuratJalanSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    /**
     * Lists all SuratJalan models.
     *
     * @return string
     */
    public function actionBelumFaktur()
    {
        $searchModel = new SuratJalanSearch();
        $dataProvider = $searchModel->search($this->request->queryParams, false);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'is_belum_faktur' => true
        ]);
    }

    public function actionUbahFakturPenjualan()
    {

        $contact_id = $this->request->get("contact_id");
        if ($this->request->isPost) {
            if (!$contact_id) {
                Yii::$app->session->setFlash('error', 'Customer wajib di pilih');
                return $this->refresh();
            }
            $contact = Contact::findOne($contact_id);
            if (!$contact) {
                Yii::$app->session->setFlash('error', 'Customer tidak valid');
                return $this->refresh();
            }
            $items = $this->request->post("surat_jalan");
            if ($items && is_array($items) && count($items) > 0) {
                $trans = Yii::$app->db->beginTransaction();
                try {
                    $fakturPenjualan = new FakturPenjualan();
                    $fakturPenjualan->status_payment = FakturPenjualan::STATUS_PAYMENT_UNPAID;
                    $fakturPenjualan->contact_id = $contact_id;
                    $fakturPenjualan->date = date('Y-m-d');
                    $fakturPenjualan->due_date = date('Y-m-d', strtotime('now +7 days'));
                    $fakturPenjualan->note = 'Faktur Penjualan dari Surat Jalan : ';
                    $fakturPenjualan->total_item = 0;
                    $fakturPenjualan->biaya_lainnya = 0;
                    $fakturPenjualan->calculateTotal();

                    if (!$fakturPenjualan->save()) {
                        throw new ErrorException("Gagal menyimpan faktur penjualan" . print_r($fakturPenjualan->getErrors(), true));
                    }

                    $n = 1;
                    foreach ($items as $id) {
                        $surat_jalan = SuratJalan::findOne($id);
                        if ($surat_jalan) {
                            foreach ($surat_jalan->suratJalanProducts as $suratJalanProduct) {
                                $fakturPenjualanItem = new FakturPenjualanItem();

                                $fakturPenjualanItem->faktur_penjualan_id = $fakturPenjualan->id;
                                $fakturPenjualanItem->product_id = $suratJalanProduct->product_id;
                                $fakturPenjualanItem->qty = $suratJalanProduct->qty_dikirim;
                                $fakturPenjualanItem->price = $suratJalanProduct->price;
                                $fakturPenjualanItem->discount_percent = $suratJalanProduct->discount_percent;
                                if(empty($fakturPenjualanItem->price)){
                                    $fakturPenjualanItem->price = $suratJalanProduct->product->getLastPriceByCustomer($contact->id);
                                }

                                if (!$fakturPenjualanItem->save()) {
                                    throw new ErrorException("Gagal menyimpan faktur penjualan item" . print_r($fakturPenjualanItem->getErrors(), true));
                                }

                                $suratJalanProduct->faktur_penjualan_item_id = $fakturPenjualanItem->id;
                                if (!$suratJalanProduct->save()) {
                                    throw new ErrorException("Gagal menyimpan surat jalan product" . print_r($suratJalanProduct->getErrors(), true));
                                }
                            }

                            if($n > 1) $fakturPenjualan->note .= ',';
                            $fakturPenjualan->note .=' '.$surat_jalan->no;

                            $surat_jalan->faktur_penjualan_id = $fakturPenjualan->id;
                            if (!$surat_jalan->save()) {
                                throw new ErrorException("Gagal menyimpan perubahan surat jalan" . print_r($surat_jalan->getErrors(), true));
                            }
                            $n++;
                        }
                    }

                    $fakturPenjualan->calculateTotal();
                    if (!$fakturPenjualan->save()) {
                        throw new ErrorException("Gagal menyimpan faktur penjualan" . print_r($fakturPenjualan->getErrors(), true));
                    }

                    $trans->commit();
                    Yii::$app->session->setFlash('success', 'Faktur penjualan berhasil dibuat');
                    return $this->redirect(['/faktur-penjualan/update', 'id'=>$fakturPenjualan->id]);
                } catch (Exception $e) {
                    $trans->rollBack();
                    throw $e;
                }
            }
        }


        $date_start = $this->request->get("date_start");
        $date_end = $this->request->get("date_end");
        $type = $this->request->get("type");

        if ($contact_id) {
            $contact = Contact::findOne($contact_id);
            if (!$contact) {
                Yii::$app->session->setFlash('error', 'Customer tidak valid');
                return $this->redirect(['ubah-faktur-penjualan']);
            }
            $q = SuratJalan::find()
                ->where('faktur_penjualan_id IS NULL');

            if ($contact_id) {
                $q->andWhere(['contact_id' => $contact_id]);
            }

            if ($date_start) {
                $q->andWhere('date >= :ds', [':ds' => $date_start]);
            }
            if ($date_end) {
                $q->andWhere('date <= :de', [':de' => $date_end]);
            }

            if($type){
                $q->andWhere('type = :type', [':type' => $type]);
            }

            $q->limit(50);

            $surat_jalans = $q->all();
        } else {
            $surat_jalans = [];
        }

        return $this->render('ubah-faktur-penjualan', [
            'surat_jalans' => $surat_jalans
        ]);
    }

    /**
     * Displays a single SuratJalan model.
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

    public function actionUbahStatus($id){
        
        if (!$this->request->isPost) {
            throw new \yii\web\BadRequestHttpException("Request tidak valid");
        }
        /* @var $user User */
        $user = Yii::$app->user->identity;

        $model = $this->findModel($id);
        $status = $this->request->post('status');
        if ($status !== null && in_array($status, [
                SuratJalan::STATUS_BELUM_DIKIRIM,
                SuratJalan::STATUS_DIKIRIM,
                SuratJalan::STATUS_DITERIMA,
                SuratJalan::STATUS_CLOSE
            ])) {

            if($model->status == SuratJalan::STATUS_CLOSE && $user->miminIsAdmin()){
                Yii::$app->session->setFlash("error", "Surat jalan sudah close tidak bisa di ubah status");
                return $this->redirect(['view', 'id'=>$model->id]);
            }

            if ($status != SuratJalan::STATUS_BELUM_DIKIRIM) {
                if (count($model->suratJalanProducts) == 0) {
                    Yii::$app->session->setFlash("error", "Daftar barang masih kosong");
                    return $this->refresh();
                }
            }
            if ($status >= SuratJalan::STATUS_DIKIRIM) {
                foreach ($model->suratJalanProducts as $sjProduct) {
                    if ($sjProduct->qty_diterima == 0 || empty($sjProduct->qty_diterima)) {
                        Yii::$app->session->setFlash("error", "Quantity diterima barnag masih kosong. Harap untuk di isi terlebih dahulu");
                        return $this->refresh();
                    }

                    if(empty($sjProduct->batch)){
                        Yii::$app->session->setFlash("error", "Batch product yang dikirim masih kosong. Harap untuk di isi terlebih dahulu");
                        return $this->refresh();
                    }
                }
            }
            if ($status == SuratJalan::STATUS_CLOSE) {
                if (empty($model->nama_pengirim) || empty($model->no_hp_pengirim)) {
                    Yii::$app->session->setFlash("error", "Nama & No HP Pengirim belum di isi");
                    return $this->refresh();
                }
                if (empty($model->nama_penerima) || empty($model->no_hp_penerima)) {
                    Yii::$app->session->setFlash("error", "Nama & No HP Penerima belum di isi");
                    return $this->refresh();
                }

            }

            $model->status = $status;
            $model->save();

            Yii::$app->session->setFlash("success", "Perubahan berhasil di simpan");
        }
        return $this->redirect(['view', 'id'=>$id]);
    }

    public function actionDaftarBarang($id)
    {
        $model = $this->findModel($id);

        if ($model->isClose()) {
            Yii::$app->session->setFlash("error", "Surat jalan yang sudah close tidak bisa di ubah kembali");
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $suratJalanProduct = new SuratJalanProduct();

        if ($this->request->isPost) {
            $items = $this->request->post("items");
            if ($items && is_array($items)) {
                foreach ($items as $id => $item) {
                    $modelItem = SuratJalanProduct::findOne($id);
                    if ($modelItem) {
                        $modelItem->gudang_id = $item['gudang_id'];
                        $modelItem->batch_id = $item['batch_id'] ?? null;
                        $modelItem->qty_dikirim = (float)$item['qty_dikirim'];
                        $modelItem->qty_diterima = (float)$item['qty_diterima'];
                        $modelItem->qty_sisa = (float)$item['qty_sisa'];
                        $modelItem->price = (float)$item['price'];
                        $modelItem->discount_percent = (float)$item['discount_percent'];
                        $modelItem->is_tampil_izin_edar = $item['is_tampil_izin_edar'];
                        $modelItem->note = $item['note'];
                        $modelItem->calculateAmount();
                        $modelItem->save();
                    }
                }

                $act_delete = $this->request->post('act_delete');
                if ($act_delete) {
                    $item = SuratJalanProduct::findOne($act_delete);
                    if ($item) {
                        $item->delete();
                    }
                }

                Yii::$app->session->setFlash("success", "Perubahan berhasil di simpan");
                return $this->refresh();
            }

            if ($suratJalanProduct->load($this->request->post())) {
                $suratJalanProduct->surat_jalan_id = $model->id;

                if ($model->fakturPenjualan) {
                    $faktur_penjualan_item = FakturPenjualanItem::find()
                        ->where([
                            'faktur_penjualan_id' => $model->fakturPenjualan->id,
                            'product_id' => $suratJalanProduct->product_id
                        ])
                        ->one();
                    if ($faktur_penjualan_item) {
                        /* @var $faktur_penjualan_item FakturPenjualanItem */
                        $suratJalanProduct->qty_faktur_penjualan = (int)$faktur_penjualan_item->qty;
                        $suratJalanProduct->faktur_penjualan_item_id = $faktur_penjualan_item->id;
                    }
                }

                if ($suratJalanProduct->save()) {
                    Yii::$app->session->setFlash("success", "Produk berhasil ditambahkan");
                    return $this->refresh();
                }
            }
        }

        return $this->render('daftar-barang', [
            'model' => $model,
            'suratJalanProduct' => $suratJalanProduct
        ]);
    }


    public function actionDownload($id)
    {
        $non_harga = $this->request->get("non_harga");
        $model = $this->findModel($id);
        // get your HTML raw content without any layouts or scripts
        $content = $this->renderPartial('_download', [
            'model' => $model,
            'non_harga' => $non_harga
        ]);

        $footer = $this->renderPartial('_footer', [
            'model'=>$model,
            'non_harga' => $non_harga
        ]);
        $header = $this->renderPartial('_header', [
            'model'=>$model,
            'non_harga' => $non_harga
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
            'options' => ['title' => 'Surat Jalan : ' . $model->no],
            // call mPDF methods on the fly
            'marginTop'=>65,
            'marginBottom'=>55,
            'methods' => [
//                'SetHeader' => [
//                    $model->fakturPenjualan && $model->fakturPenjualan->isBerpajak() ? Yii::$app->name : ''
//                ],
//                'SetFooter' => ['{PAGENO}'],

                'SetHTMLHeader'=> [
                    $header
                ],
                'SetHTMLFooter'=> [
                    $footer
                ],
            ]
        ]);

        // return the pdf output as per the destination setting
        return $pdf->render();



//        $path = Yii::getAlias('@app/files/surat-jalan/');
//        $file =$path.$model->id.'.pdf';
//        $file_copy =$path.$model->id.'-copy.pdf';
//        $file_print =$path.$model->id.'-print.pdf';
//
//        // setup kartik\mpdf\Pdf component
//        $pdf = new Pdf([
//            // set to use core fonts only
//            'mode' => Pdf::MODE_CORE,
//            // A4 paper format
//            'format' => Pdf::FORMAT_A4,
//            // portrait orientation
//            'orientation' => Pdf::ORIENT_PORTRAIT,
//            // stream to browser inline
//            'destination' => Pdf::DEST_FILE,
//            'filename'=>$file,
//            // your html content input
//            'content' => $content,
//            // format content from your own css file if needed or use the
//            // enhanced bootstrap css built by Krajee for mPDF formatting
//            'cssFile' => '@vendor/kartik-v/yii2-mpdf/src/assets/kv-mpdf-bootstrap.min.css',
//            // any css to be embedded if required
//            'cssInline' => '.kv-heading-1{font-size:18px}',
//            // set mPDF properties on the fly
//            'options' => ['title' => 'Surat Jalan : '.$model->no],
//            // call mPDF methods on the fly
//            'methods' => [
//                'SetHeader' => [
//                    $model->fakturPenjualan && $model->fakturPenjualan->isBerpajak() ? Yii::$app->name : ''
//                ],
//                'SetFooter'=>['{PAGENO}'],
//            ]
//        ]);
//        $pdf->render();
//
//        $pdfCopy = new Pdf([
//            // set to use core fonts only
//            'mode' => Pdf::MODE_CORE,
//            // A4 paper format
//            'format' => Pdf::FORMAT_A4,
//            // portrait orientation
//            'orientation' => Pdf::ORIENT_PORTRAIT,
//            // stream to browser inline
//            'destination' => Pdf::DEST_FILE,
//            'filename'=>$file_copy,
//            // your html content input
//            'content' => $content,
//            // format content from your own css file if needed or use the
//            // enhanced bootstrap css built by Krajee for mPDF formatting
//            'cssFile' => '@vendor/kartik-v/yii2-mpdf/src/assets/kv-mpdf-bootstrap.min.css',
//            // any css to be embedded if required
//            'cssInline' => '.kv-heading-1{font-size:18px}',
//            // set mPDF properties on the fly
//            'options' => ['title' => 'Surat Jalan : '.$model->no, 'showWatermarkImage' => true],
//            // call mPDF methods on the fly
//            'methods' => [
//                'SetHeader' => [
//                    $model->fakturPenjualan && $model->fakturPenjualan->isBerpajak() ? Yii::$app->name : ''
//                ],
//                'SetFooter'=>['{PAGENO}'],
//                'SetWatermarkImage'=>[Yii::getAlias("@webroot") . '/images/copy2.png']
//            ]
//        ]);
//        $pdfCopy->render();
//
//
//        // save to file
////        $pdf->getApi()->Output($file,'F');
////        $pdfCopy->getApi()->Output($file_copy,'F');
//
//
//        // merge file
//        $filenames = [$file, $file_copy, $file_copy];
//        $pdf = new Pdf();
//        $mpdf = $pdf->api;
//        $mpdf = $pdf->getApi();
////        $mpdf->SetImportUse();
//        for ($i = 0; $i<count($filenames);$i++) {
//            $curFile = $filenames[$i];
//            if (file_exists($curFile)){
//                $pageCount = $mpdf->SetSourceFile($curFile);
//                for ($p = 1; $p <= $pageCount; $p++) {
//                    $import_page = $mpdf->ImportPage($p);
//                    $size = $mpdf->getTemplateSize($import_page);
//                    $orientation = $size['width'] > $size['height'] ? "L" : "P";
//                    $mpdf->AddPageByArray(['orientation' => $orientation]);
//                    $mpdf->UseTemplate($import_page);
////                    if (($p==1)){
////                        $mpdf->state = 0;
////                        $mpdf->UseTemplate ($tplId);
////                    }
////                    else {
////                        $mpdf->state = 1;
////                        $mpdf->AddPage($wh['w']>$wh['h']?'L':'P');
////                        $mpdf->UseTemplate($tplId);
////                    }
//                }
//            }
//        }
//        $mpdf->Output($file_print,'F');
//
//
//        return Yii::$app->response->sendFile($file_print, "Surat Jalan - ".$model->no, ['inline'=>true]);
    }


    /**
     * Creates a new SuratJalan model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|Response
     */
    public function actionCreate()
    {
        $model = new SuratJalan();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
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
     * Updates an existing SuratJalan model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);


        if ($model->status == SuratJalan::STATUS_CLOSE) {
            throw new BadRequestHttpException("Surat Jalan sudah tidak dapat di edit/hapus");
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing SuratJalan model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->status == SuratJalan::STATUS_CLOSE) {
            throw new BadRequestHttpException("Surat Jalan sudah tidak dapat di edit/hapus");
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the SuratJalan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return SuratJalan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = SuratJalan::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
