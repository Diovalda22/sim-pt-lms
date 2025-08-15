<?php

namespace app\controllers;

use app\components\MoneyHelper;
use app\models\Contact;
use app\models\FakturPenjualan;
use app\models\FakturPenjualanItem;
use app\models\FakturPenjualanSearch;
use app\models\SuratJalan;
use app\models\SuratJalanProduct;
use app\models\TransaksiKas;
use Exception;
use kartik\mpdf\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yii;
use yii\base\ErrorException;
use yii\web\Controller;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * FakturPenjualanController implements the CRUD actions for FakturPenjualan model.
 */
class FakturPenjualanController extends Controller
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
     * Lists all FakturPenjualan models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FakturPenjualanSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionList($q = null, $id = null) {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['results' => ['id' => '', 'text' => '']];
        if (!is_null($q)) {
            $query = FakturPenjualan::find()
                ->where(['like', 'no', $q])
                ->limit(20);

            $data = [];
            foreach($query->all() as $item){
                $data[] = ['id'=>$item->id, 'text'=>$item->fullname];
            }
            $out['results'] = array_values($data);
        }
        elseif ($id > 0) {
            $model = FakturPenjualan::findOne($id);
            if(!$model){
                return $out;
            }
            $out['results'] = ['id' => $id, 'text' => $model->fullname];
        }
        return $out;
    }

    public function actionListByContact(){
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $contact_id = $parents[0];
                $out = [];
                // the getSubCatList function will query the database based on the
                // cat_id and return an array like below:
                // [
                //    ['id'=>'<sub-cat-id-1>', 'name'=>'<sub-cat-name1>'],
                //    ['id'=>'<sub-cat_id_2>', 'name'=>'<sub-cat-name2>']
                // ]

                foreach(FakturPenjualan::find()->where(['contact_id'=>$contact_id])->all() as $fp){
                    $out[] = ['id'=>$fp->id, 'name'=>$fp->fullname];
                }
                return ['output'=>$out, 'selected'=>''];
            }
        }
        return ['output'=>'', 'selected'=>''];
    }

    public function actionCreateCustomer(){
        if(!$this->request->isPost){
            throw new MethodNotAllowedHttpException("Request tidak valid");
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = new Contact();
        $model->load($this->request->post());
        $model->type = Contact::TYPE_CUSTOMER;

        if($model->save()){
            return $this->asJson($model->toArray());
        }else{
            $first_error = $model->getFirstErrors();
            throw new \ErrorException("Gagal menyimpan customer . Error : " .implode(", ", $first_error));
        }
    }


    /**
     * Displays a single FakturPenjualan model.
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
        $header = $this->renderPartial('_header', [
            'model'=>$model
        ]);
        $footer = $this->renderPartial('_footer', [
            'model'=>$model
        ]);
        $content = $this->renderPartial('_download', [
            'model'=>$model
        ]);


        $path = Yii::getAlias('@app/files/faktur-penjualan/');
        $file =$path.$model->id.'.pdf';
        $file_copy =$path.$model->id.'-copy.pdf';
        $file_print =$path.$model->id.'-print.pdf';

//        if(file_exists($file_print) && !is_dir($file_print)){
//            return Yii::$app->response->sendFile($file_print, "Faktur Penjualan - ".$model->no, ['inline'=>true]);
//        }

        // setup kartik\mpdf\Pdf component
        $pdf = new Pdf([
            // set to use core fonts only
            'mode' => Pdf::MODE_CORE,
            // A4 paper format
            'format' => Pdf::FORMAT_A4,
            // portrait orientation
            'orientation' => Pdf::ORIENT_PORTRAIT,
            // stream to browser inline
            'destination' => Pdf::DEST_FILE,
            'filename'=>$file,
            // your html content input
            'content' => $content,
            'marginTop'=>65,
            'marginBottom'=>75,
            // format content from your own css file if needed or use the
            // enhanced bootstrap css built by Krajee for mPDF formatting
            'cssFile' => '@vendor/kartik-v/yii2-mpdf/src/assets/kv-mpdf-bootstrap.min.css',
            // any css to be embedded if required
            'cssInline' => 'body{font-size:18px} .table-bordered td, .table-bordered th { border-color: #000000 !important; }',
            'defaultFontSize'=>8,
            // set mPDF properties on the fly
            'options' => [
               'title' => 'Faktur Penjualan : '.$model->no,
            ],
            // call mPDF methods on the fly
            'methods' => [
                'SetHTMLHeader'=> [
                    $header
                ],
                'SetHTMLFooter'=> [
                    $footer
                ],
            ]
        ]);
        $pdf->render();

        $pdfCopy = new Pdf([
            // set to use core fonts only
            'mode' => Pdf::MODE_CORE,
            // A4 paper format
            'format' => Pdf::FORMAT_A4,
            // portrait orientation
            'orientation' => Pdf::ORIENT_PORTRAIT,
            // stream to browser inline
            'destination' => Pdf::DEST_FILE,
            'filename'=>$file_copy,
            // your html content input
            'content' => $content,
            'marginTop'=>60,
            'marginBottom'=>75,
            // format content from your own css file if needed or use the
            // enhanced bootstrap css built by Krajee for mPDF formatting
            'cssFile' => '@vendor/kartik-v/yii2-mpdf/src/assets/kv-mpdf-bootstrap.min.css',
            // any css to be embedded if required
            'cssInline' => '.kv-heading-1{font-size:18px} .table-bordered td, .table-bordered th { border-color: #000000 !important; }',
            // set mPDF properties on the fly
            'options' => ['title' => 'Faktur Penjualan : '.$model->no, 'showWatermarkImage' => true],
            // call mPDF methods on the fly
            'methods' => [
                'SetHTMLHeader'=> [
                    $header
                ],
                'SetHTMLFooter'=> [
                    $footer
                ],
                'SetWatermarkImage'=>[Yii::getAlias("@webroot") . '/images/copy2.png']
            ]
        ]);
        $pdfCopy->render();


        // save to file
//        $pdf->getApi()->Output($file,'F');
//        $pdfCopy->getApi()->Output($file_copy,'F');


        // merge file
        $filenames = [$file, $file_copy, $file_copy];
        $pdf = new Pdf();
        $mpdf = $pdf->api;
        $mpdf = $pdf->getApi();
//        $mpdf->SetImportUse();
        for ($i = 0; $i<count($filenames);$i++) {
            $curFile = $filenames[$i];
            if (file_exists($curFile)){
                $pageCount = $mpdf->SetSourceFile($curFile);
                for ($p = 1; $p <= $pageCount; $p++) {
                    $import_page = $mpdf->ImportPage($p);
                    $size = $mpdf->getTemplateSize($import_page);
                    $orientation = $size['width'] > $size['height'] ? "L" : "P";
                    $mpdf->AddPageByArray(['orientation' => $orientation]);
                    $mpdf->UseTemplate($import_page);
//                    if (($p==1)){
//                        $mpdf->state = 0;
//                        $mpdf->UseTemplate ($tplId);
//                    }
//                    else {
//                        $mpdf->state = 1;
//                        $mpdf->AddPage($wh['w']>$wh['h']?'L':'P');
//                        $mpdf->UseTemplate($tplId);
//                    }
                }
            }
        }
        $mpdf->Output($file_print,'F');


        return Yii::$app->response->sendFile($file_print, "Faktur Penjualan - ".$model->no, ['inline'=>true]);
    }

    public function actionDownloadExcel($id){
        $model = $this->findModel($id);
        if($model->isBerpajak()) {
            $template = Yii::getAlias('@app/files/Template Faktur Penjualan.xlsx');
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($template);
            $activeWorksheet = $spreadsheet->getActiveSheet();
            // HEADER
            $activeWorksheet->setCellValue('G1', ': ' . $model->no);
            $activeWorksheet->setCellValue('G2', ': ' . Yii::$app->formatter->asDate($model->date));
            $activeWorksheet->setCellValue('G3', ': ' . ($model->sales ? $model->sales->id : ''));
            $activeWorksheet->setCellValue('G4', ': ' . Yii::$app->formatter->asDate($model->due_date));
            $activeWorksheet->setCellValue('G5', ': ' . ($model->contact ? $model->contact->getFullname() : ''));
            $activeWorksheet->setCellValue('G6', ': ' . ($model->contact ? $model->contact->address : ''));
            $activeWorksheet->setCellValue('G7', ': ' . ($model->contact ? $model->contact->npwp : ''));
            $activeWorksheet->setCellValue('G8', ': ' . ($model->contact ? $model->contact->npwp_nama : ''));

            // ITEMS
            $n = 0;
            $start_row = 12;
            $max_item = 30;
            foreach ($model->fakturPenjualanItems as $fakturPenjualanItem) {
                if ($n >= $max_item) break;
                $cur_row = $n + $start_row;
                $activeWorksheet->setCellValue('A' . $cur_row, $n + 1);
                $activeWorksheet->setCellValue('B' . $cur_row, $fakturPenjualanItem->qty);

                $unit = null;
                if ($fakturPenjualanItem->product && $fakturPenjualanItem->product->unit) {
                    $unit = $fakturPenjualanItem->product->unit->code;
                }
                $activeWorksheet->setCellValue('C' . $cur_row, $unit);
                $activeWorksheet->setCellValue('D' . $cur_row, $fakturPenjualanItem->product ? $fakturPenjualanItem->product->getFullname():'');
                $activeWorksheet->setCellValue('F' . $cur_row, $fakturPenjualanItem->price);
                $activeWorksheet->setCellValue('G' . $cur_row, $fakturPenjualanItem->discount_percent);
                $activeWorksheet->setCellValue('H' . $cur_row, $fakturPenjualanItem->amount);


                $n++;
            }

            // terbilang
            $activeWorksheet->setCellValue('C42', MoneyHelper::terbilangDecimal($model->amount));

            $activeWorksheet->setCellValue('H42', $model->sub_amount);
            $activeWorksheet->setCellValue('G43', $model->tax_percent . '%');
            $activeWorksheet->setCellValue('H43', $model->tax_total);
            $activeWorksheet->setCellValue('H44', $model->biaya_lainnya);
            $activeWorksheet->setCellValue('H45', $model->amount + $model->biaya_lainnya);


            $activeWorksheet->setCellValue('C55', $model->contact ? $model->contact->getFullname() : '');

            $writer = new Xlsx($spreadsheet);
            $file_path = Yii::getAlias("@app/files/faktur-penjualan/" . $model->id . '.xlsx');
            $writer->save($file_path);


            return Yii::$app->response->sendFile($file_path, 'Faktur Penjualan - ' . $model->id . '.xlsx');
        }else{

            $template = Yii::getAlias('@app/files/Template Faktur Penjualan - Non PPN.xlsx');
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($template);
            $activeWorksheet = $spreadsheet->getActiveSheet();
            // HEADER
            $activeWorksheet->setCellValue('G1', ': ' . $model->no);
            $activeWorksheet->setCellValue('G2', ': ' . Yii::$app->formatter->asDate($model->date));
            $activeWorksheet->setCellValue('G3', ': ' . ($model->sales ? $model->sales->id : ''));
            $activeWorksheet->setCellValue('G4', ': ' . Yii::$app->formatter->asDate($model->due_date));
            $activeWorksheet->setCellValue('G5', ': ' . ($model->contact ? $model->contact->getFullname() : ''));
            $activeWorksheet->setCellValue('G6', ': ' . ($model->contact ? $model->contact->address : ''));

            // ITEMS
            $n = 0;
            $start_row = 10;
            $max_item = 30;
            foreach ($model->fakturPenjualanItems as $fakturPenjualanItem) {
                if ($n >= $max_item) break;
                $cur_row = $n + $start_row;
                $activeWorksheet->setCellValue('A' . $cur_row, $n + 1);
                $activeWorksheet->setCellValue('B' . $cur_row, $fakturPenjualanItem->qty);

                $unit = null;
                if ($fakturPenjualanItem->product && $fakturPenjualanItem->product->unit) {
                    $unit = $fakturPenjualanItem->product->unit->code;
                }
                $activeWorksheet->setCellValue('C' . $cur_row, $unit);
                $activeWorksheet->setCellValue('D' . $cur_row, $fakturPenjualanItem->product ? $fakturPenjualanItem->product->getFullname() : '');
                $activeWorksheet->setCellValue('F' . $cur_row, $fakturPenjualanItem->price);
                $activeWorksheet->setCellValue('G' . $cur_row, $fakturPenjualanItem->discount_percent);
                $activeWorksheet->setCellValue('H' . $cur_row, $fakturPenjualanItem->amount);


                $n++;
            }

            // terbilang
            $activeWorksheet->setCellValue('C40', MoneyHelper::terbilangDecimal($model->amount));

            $activeWorksheet->setCellValue('H40', $model->sub_amount);
            $activeWorksheet->setCellValue('G41', $model->tax_percent . '%');
            $activeWorksheet->setCellValue('H41', $model->tax_total);
            $activeWorksheet->setCellValue('H42', $model->biaya_lainnya);
            $activeWorksheet->setCellValue('H43', $model->amount + $model->biaya_lainnya);


            $activeWorksheet->setCellValue('C53', $model->contact ? $model->contact->getFullname() :'');

            $writer = new Xlsx($spreadsheet);
            $file_path = Yii::getAlias("@app/files/faktur-penjualan/" . $model->id . '.xlsx');
            $writer->save($file_path);


            return Yii::$app->response->sendFile($file_path, 'Faktur Penjualan - ' . $model->id . '.xlsx');
        }
    }
    public function actionGenerateSuratJalan($id){
        if(!$this->request->isPost){
            throw new MethodNotAllowedHttpException("Anda tidak bisa mengakses halaman ini");
        }
        $model = $this->findModel($id);

        $trans = Yii::$app->db->beginTransaction();

        try {
            $suratJalan = new SuratJalan();
            $suratJalan->date = $model->date;
            $suratJalan->contact_id = $model->contact_id;
            $suratJalan->faktur_penjualan_id = $model->id;
            $suratJalan->status = SuratJalan::STATUS_BELUM_DIKIRIM;
            $suratJalan->note = "";

            if (!$suratJalan->save()) {
                throw new ErrorException("Gagal generate surat jalan");
            }

            foreach ($model->fakturPenjualanItems as $fpItem){
                if(!$fpItem->product) continue;
                $suratJalanProduct = new SuratJalanProduct();
                $suratJalanProduct->surat_jalan_id = $suratJalan->id;
                $suratJalanProduct->product_id = $fpItem->product_id;
                $suratJalanProduct->faktur_penjualan_item_id = $fpItem->id;
                $suratJalanProduct->qty_faktur_penjualan = $fpItem->qty;
                $suratJalanProduct->qty_dikirim = $fpItem->qty;
                $suratJalanProduct->qty_diterima = 0;
                $suratJalanProduct->qty_sisa = 0;

                if (!$suratJalanProduct->save()) {
                    throw new ErrorException("Gagal generate surat jalan product");
                }
            }

            $trans->commit();
            Yii::$app->session->setFlash('success', "Surat jalan berhasil dibuat");

            return $this->redirect(['/surat-jalan/view', 'id'=>$suratJalan->id]);
        }catch (Exception $e){
            $trans->rollBack();
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
    }

    /**
     * Creates a new FakturPenjualan model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FakturPenjualan();
        $model->date =date('Y-m-d');
        $model->status_payment = FakturPenjualan::STATUS_PAYMENT_UNPAID;
        $model->save(false);
        $model->addEmptyItem();

        return $this->redirect(['update', 'id'=>$model->id]);
    }

    /**
     * Updates an existing FakturPenjualan model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->setScenario( FakturPenjualan::SCENARIO_UPDATE );
        $modelCustomer = new Contact();
        $modelCustomer->type = Contact::TYPE_CUSTOMER;
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $trans = Yii::$app->db->beginTransaction();
                try {

                    $fakturItems = $this->request->post("FakturPenjualanItem");
                    if($fakturItems && is_array($fakturItems)){
                        foreach($fakturItems as $item){
                            $faktur_penjualan_item = FakturPenjualanItem::findOne($item['id']);
                            if(!$faktur_penjualan_item){
                                continue;
                            }

                            unset($item['id']);
                            $faktur_penjualan_item->load($item, '');
                            $faktur_penjualan_item->save(false);
                        }
                    }

                    $add_item = $this->request->post("add_item");
                    if($add_item){
                        $model->addEmptyItem();
                    }


                    if($model->jenis_pajak_id == 0)
                        $model->jenis_pajak_id = null;

                    $model->calculateTotal();
                    if(!$model->save()){
                        throw new \ErrorException("Gagal menyimpan faktur penjualan");
                    }

                    $trans->commit();

                    $save_and_view = $this->request->post("save_and_view");
                    if($save_and_view){
                        return $this->redirect(['view', 'id'=>$model->id]);
                    }

                    return $this->refresh();
                } catch (Exception $e) {
                    Yii::error($e->getMessage());
                    $trans->rollBack();
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
            'modelCustomer'=>$modelCustomer
        ]);
    }

    /**
     * Deletes an existing FakturPenjualan model.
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

    public function actionDeleteItem($id){
        if(!$this->request->isPost){
            throw new MethodNotAllowedHttpException("Request tidak valid");
        }
        $po_item = FakturPenjualanItem::findOne($id);
        if(!$po_item){
            throw new NotFoundHttpException("Purchase Order Item tidak ditemukan");
        }

        $po_item->delete();

        return $this->asJson(['success'=>1]);
    }


    /**
     * Finds the FakturPenjualan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return FakturPenjualan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = FakturPenjualan::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
