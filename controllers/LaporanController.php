<?php

namespace app\controllers;

use app\models\Batch;
use app\models\Contact;
use app\models\CustomerRetur;
use app\models\FakturPembelian;
use app\models\FakturPembelianItem;
use app\models\FakturPembelianPayment;
use app\models\FakturPenjualan;
use app\models\FakturPenjualanItem;
use app\models\FakturPenjualanPayment;
use app\models\Gudang;
use app\models\KategoriTransaksi;
use app\models\PenerimaanBarang;
use app\models\Product;
use app\models\PurchaseOrder;
use app\models\SupplierRetur;
use app\models\SuratJalan;
use app\models\SuratJalanProduct;
use app\models\TransaksiKas;
use app\models\WarehouseTransaction;
use DateInterval;
use DatePeriod;
use DateTime;
use Exception;
use kartik\mpdf\Pdf;
use Mpdf\MpdfException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use setasign\Fpdi\PdfParser\CrossReference\CrossReferenceException;
use setasign\Fpdi\PdfParser\PdfParserException;
use setasign\Fpdi\PdfParser\Type\PdfTypeException;
use Yii;
use yii\base\InvalidConfigException;
use yii\filters\AccessControl;
use yii\web\Controller;

class LaporanController extends Controller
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
            ]
        );
    }

    public function beforeAction($action)
    {
        return parent::beforeAction($action);
    }

    public function actionPersediaan()
    {
        $pdf = $this->request->get('pdf');
        $date_mulai = $this->request->get('date_mulai');
        $date_sampai = $this->request->get('date_sampai');
        $gudang_id = $this->request->get('gudang_id');

        $gudang = Gudang::findOne($gudang_id);


        $xlsx = $this->request->get('xlsx');
        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            // header
            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'SKU');
            $sheet->setCellValue('C1', 'Produk');
            $sheet->setCellValue('D1', 'Satuan');
            $sheet->setCellValue('E1', 'Stock Awal');
            $sheet->setCellValue('F1', 'Arus Masuk');
            $sheet->setCellValue('G1', 'Arus Keluar');
            $sheet->setCellValue('H1', 'Persediaan (Qty)');
            $sheet->setCellValue('I1', 'Hilang');
            $sheet->setCellValue('J1', 'Rusak');

            $row = 2;

            $n = 1;
            foreach ($gudang->products as $product) {
                $sheet->setCellValue('A' . $row, $n);
                $sheet->setCellValue('B' . $row, $product->sku);
                $sheet->setCellValue('C' . $row, $product->name);
                $sheet->setCellValue('D' . $row, $product->unit->name);
                $sheet->setCellValue('E' . $row, $date_mulai ? Yii::$app->formatter->asDecimal($product->getPersediaan($gudang->id, null, $date_mulai)) : 0);
                $sheet->setCellValue('F' . $row, $product->getArusMasuk($gudang->id, $date_mulai, $date_sampai, true));
                $sheet->setCellValue('G' . $row, $product->getArusKeluar($gudang->id, $date_mulai, $date_sampai, true));
                $sheet->setCellValue('H' . $row, $product->getPersediaan($gudang->id, $date_mulai, $date_sampai));
                $sheet->setCellValue('I' . $row, $product->getPersediaanRusak($gudang->id, $date_mulai, $date_sampai, true));
                $sheet->setCellValue('J' . $row, $product->getPersediaanHilang($gudang->id, $date_mulai, $date_sampai, true));
                $row++;
                $n++;
            }
            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-persediaan.xlsx"');
            $writer->save('php://output');
            exit();
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_persediaan_gudang', [
                'date_mulai' => $date_mulai,
                'date_sampai' => $date_sampai,
                'gudang_id' => $gudang_id,
                'gudang' => $gudang,
                'pdf' => $pdf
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Persediaan'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('persediaan', [
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'gudang_id' => $gudang_id,
            'gudang' => $gudang
        ]);
    }

    public function actionProductKadaluarsa()
    {
        $pdf = $this->request->get("pdf");
        $xlsx = $this->request->get("xlsx");


        // query batch where expired date <= now order by product name and expired date
        $data_expired = Batch::find()
            ->with('product', 'supplier')
            ->leftJoin('product', 'product.id = batch.product_id')
            ->where(['<=', 'expired_date', date('Y-m-d')])
            ->andWhere(['>', 'qty', 0])
            ->andWhere(['is_archived' => 0])
            ->orderBy([
                'expired_date' => 'ASC',
                'product.name' => 'ASC'
            ])
            ->all();

        // query batch where expired date in 2 weeks order by product name and expired date
        $date = new DateTime();
        $date->add(new DateInterval('P14D'));
        $data_expired_2weeks = Batch::find()
            ->with('product', 'supplier')
            ->leftJoin('product', 'product.id = batch.product_id')
            ->where(['<=', 'expired_date', $date->format('Y-m-d')])
            ->andWhere(['>', 'expired_date', date('Y-m-d')])
            ->andWhere(['>', 'qty', 0])
            ->andWhere(['is_archived' => 0])
            ->orderBy([
                'expired_date' => 'ASC',
                'product.name' => 'ASC'
            ])
            ->all();


        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Kadaluarsa');
            // sheet data expired

            // header
            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'SKU');
            $sheet->setCellValue('C1', 'Product');
            $sheet->setCellValue('D1', 'No. Batch');
            $sheet->setCellValue('E1', 'SN');
            $sheet->setCellValue('F1', 'Tanggal Produksi');
            $sheet->setCellValue('G1', 'Supplier');
            $sheet->setCellValue('H1', 'No. Izin Edar');
            $sheet->setCellValue('I1', 'ED');
            $sheet->setCellValue('J1', 'Qty Kadaluarsa');

            // content
            $row = 2;

            foreach ($data_expired as $n => $batch) {
                /* @var $batch Batch */
                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $batch->product->sku);
                $sheet->setCellValue('C' . $row, $batch->product->name);
                $sheet->setCellValue('D' . $row, $batch->no);
                $sheet->setCellValue('E' . $row, $batch->serial_number);
                $sheet->setCellValue('F' . $row, $batch->tanggal_produksi);
                $sheet->setCellValue('G' . $row, $batch->supplier?->name);
                $sheet->setCellValue('H' . $row, $batch->no_izin_edar);
                $sheet->setCellValue('I' . $row, $batch->expired_date);
                $sheet->setCellValue('J' . $row, $batch->qty);

                $row++;
            }


            // create new sheet
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Dalam 2 Minggu');

            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'SKU');
            $sheet->setCellValue('C1', 'Product');
            $sheet->setCellValue('D1', 'No. Batch');
            $sheet->setCellValue('E1', 'SN');
            $sheet->setCellValue('F1', 'Tanggal Produksi');
            $sheet->setCellValue('G1', 'Supplier');
            $sheet->setCellValue('H1', 'No. Izin Edar');
            $sheet->setCellValue('I1', 'ED');
            $sheet->setCellValue('J1', 'Qty Kadaluarsa');

            $row = 2;

            foreach ($data_expired_2weeks as $n => $batch) {
                /* @var $batch Batch */
                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $batch->product->sku);
                $sheet->setCellValue('C' . $row, $batch->product->name);
                $sheet->setCellValue('D' . $row, $batch->no);
                $sheet->setCellValue('E' . $row, $batch->serial_number);
                $sheet->setCellValue('F' . $row, $batch->tanggal_produksi);
                $sheet->setCellValue('G' . $row, $batch->supplier?->name);
                $sheet->setCellValue('H' . $row, $batch->no_izin_edar);
                $sheet->setCellValue('I' . $row, $batch->expired_date);
                $sheet->setCellValue('J' . $row, $batch->qty);

                $row++;
            }


            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-product-kadaluarsa.xlsx"');
            $writer->save('php://output');
            exit();
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_product_kadaluarsa', [
                'data_expired' => $data_expired,
                'data_expired_2weeks' => $data_expired_2weeks,
                'pdf' => $pdf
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Product Kadaluarsa'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('product-kadaluarsa', [
            'data_expired' => $data_expired,
            'data_expired_2weeks' => $data_expired_2weeks,
        ]);
    }

    public function actionProductIzinEdarKadaluarsa()
    {
        $pdf = $this->request->get("pdf");
        $xlsx = $this->request->get("xlsx");


        // query batch where expired date <= now order by product name and expired date
        $data_expired = Product::find()
            ->where(['<=', 'tanggal_berlaku_izin_edar', date('Y-m-d')])
            ->all();


        // query batch where expired date in 2 weeks order by product name and expired date
        $date = new DateTime();
        $date->add(new DateInterval('P14D'));
        $data_expired_2weeks = Product::find()
            ->where(['<=', 'tanggal_berlaku_izin_edar', $date->format('Y-m-d')])
            ->andWhere(['>', 'tanggal_berlaku_izin_edar', date('Y-m-d')])
            ->all();
        //            ->createCommand()->rawSql;
        //
        //        echo $data_expired_2weeks;
        //        exit();


        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Kadaluarsa');
            // sheet data expired

            // header
            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'SKU');
            $sheet->setCellValue('C1', 'Product');
            $sheet->setCellValue('D1', 'Supplier');
            $sheet->setCellValue('E1', 'No. Izin Edar');
            $sheet->setCellValue('F1', 'Tanggal Terbit Izin Edar');
            $sheet->setCellValue('G1', 'Tanggal Berlaku Izin Edar');
            $sheet->setCellValue('H1', 'Pemilik Izin Edar');

            // content
            $row = 2;

            foreach ($data_expired as $n => $product) {
                /* @var $product Product */
                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $product->sku);
                $sheet->setCellValue('C' . $row, $product->name);
                $sheet->setCellValue('E' . $row, $product->supplier);
                $sheet->setCellValue('E' . $row, $product->izin_edar);
                $sheet->setCellValue('F' . $row, $product->tanggal_terbit_izin_edar);
                $sheet->setCellValue('G' . $row, $product->tanggal_berlaku_izin_edar);
                $sheet->setCellValue('H' . $row, $product->pemilik_izin_edar);

                $row++;
            }


            // create new sheet
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Dalam 2 Minggu');

            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'SKU');
            $sheet->setCellValue('C1', 'Product');
            $sheet->setCellValue('D1', 'Supplier');
            $sheet->setCellValue('E1', 'No. Izin Edar');
            $sheet->setCellValue('F1', 'Tanggal Terbit Izin Edar');
            $sheet->setCellValue('G1', 'Tanggal Berlaku Izin Edar');
            $sheet->setCellValue('H1', 'Pemilik Izin Edar');

            $row = 2;

            foreach ($data_expired_2weeks as $n => $product) {
                /* @var $product Product */
                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $product->sku);
                $sheet->setCellValue('C' . $row, $product->name);
                $sheet->setCellValue('E' . $row, $product->supplier);
                $sheet->setCellValue('E' . $row, $product->izin_edar);
                $sheet->setCellValue('F' . $row, $product->tanggal_terbit_izin_edar);
                $sheet->setCellValue('G' . $row, $product->tanggal_berlaku_izin_edar);
                $sheet->setCellValue('H' . $row, $product->pemilik_izin_edar);

                $row++;
            }


            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-product-izin-edar.xlsx"');
            $writer->save('php://output');
            exit();
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_product_izin_edar_kadaluarsa', [
                'data_expired' => $data_expired,
                'data_expired_2weeks' => $data_expired_2weeks,
                'pdf' => $pdf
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Product Izin Edar Kadaluarsa'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('product-izin-edar-kadaluarsa', [
            'data_expired' => $data_expired,
            'data_expired_2weeks' => $data_expired_2weeks,
        ]);
    }

    public function actionStockProduct()
    {
        $pdf = $this->request->get("pdf");
        $xlsx = $this->request->get("xlsx");
        $product_id = $this->request->get("product_id");
        $date_mulai = $this->request->get("date_mulai");
        $date_sampai = $this->request->get("date_sampai");

        $product = null;

        if ($product_id) $product = Product::findOne($product_id);

        $data = [];

        if ($product) {
            $query = WarehouseTransaction::find()
                ->where([
                    'product_id' => $product_id
                ]);

            if ($date_mulai) {
                $query->andWhere(['>=', 'date', $date_mulai]);
            }
            if ($date_sampai) {
                $query->andWhere(['<=', 'date', $date_sampai]);
            }

            $wh_trans = $query
                ->orderBy([
                    'date' => 'DESC',
                    'created_at' => 'DESC'
                ])
                ->all();

            foreach ($wh_trans as $trans) {
                /* @var $trans WarehouseTransaction */
                $data[] = [
                    'no' => $trans->id,
                    'tanggal' => $trans->date,
                    'jenis' => $pdf || $xlsx ? $trans->getTypeString() : $trans->getTypeHtml(),
                    'qty' => $trans->qty,
                    'batch' => $trans->batch?->no,
                    'surat_jalan' => $trans->getSuratJalan()?->no,
                    'penerima' => $trans->getSuratJalan()?->nama_penerima,
                    'customer' => $trans->getSuratJalan()?->contact?->name,
                    'supplier' => $trans->batch?->supplier?->name,
                    'ED' => $trans->batch?->expired_date,
                    'harga_jual' => $trans->product->sale_price,
                    'harga_beli' => $trans->batch?->harga_beli,
                ];
            }
        }

        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            // header
            $sheet->setCellValue('A1', 'No..');
            $sheet->setCellValue('B1', 'Tanggal');
            $sheet->setCellValue('C1', 'Jenis');
            $sheet->setCellValue('D1', 'Qty');
            $sheet->setCellValue('E1', 'Batch');
            $sheet->setCellValue('F1', 'SJ');
            $sheet->setCellValue('G1', 'Penerima');
            $sheet->setCellValue('H1', 'Customer');
            $sheet->setCellValue('I1', 'Supplier');
            $sheet->setCellValue('J1', 'ED');
            $sheet->setCellValue('K1', 'Harga Jual');
            $sheet->setCellValue('L1', 'Harga Beli');

            // content
            $row = 2;

            foreach ($data as $n => $d) {
                $sheet->setCellValue('A' . $row, $d['no']);
                $sheet->setCellValue('B' . $row, $d['tanggal']);
                $sheet->setCellValue('C' . $row, $d['jenis']);
                $sheet->setCellValue('D' . $row, $d['qty']);
                $sheet->setCellValue('E' . $row, $d['batch']);
                $sheet->setCellValue('F' . $row, $d['surat_jalan']);
                $sheet->setCellValue('G' . $row, $d['penerima']);
                $sheet->setCellValue('H' . $row, $d['customer']);
                $sheet->setCellValue('I' . $row, $d['supplier']);
                $sheet->setCellValue('J' . $row, $d['ED']);
                $sheet->setCellValue('K' . $row, $d['harga_jual']);
                $sheet->setCellValue('L' . $row, $d['harga_beli']);

                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-stock-product.xlsx"');
            $writer->save('php://output');
            exit();
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_stock_product', [
                'date_mulai' => $date_mulai,
                'date_sampai' => $date_sampai,
                'product' => $product,
                'data' => $data,
                'pdf' => $pdf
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Stock Product'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('stock-product', [
            'product_id' => $product_id,
            'product' => $product,
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'data' => $data
        ]);
    }


    public function actionStockProductKemenkes()
    {
        $pdf = $this->request->get("pdf");
        $xlsx = $this->request->get("xlsx");
        $gudang_id = $this->request->get("gudang_id");
        $product_id = $this->request->get("product_id");
        $date_mulai = $this->request->get("date_mulai", date('Y-m-') . '01');
        $date_sampai = $this->request->get("date_sampai", date('Y-m-d'));

        if (empty($date_mulai)) {
            $date_mulai = date('Y-m-') . '01';
        }

        if (empty($date_sampai)) {
            $date_sampai = date('Y-m-d');
        }

        $product = null;
        $gudang = null;

        if ($product_id) $product = Product::findOne($product_id);
        if ($gudang_id) $gudang = Gudang::findOne($gudang_id);

        $data = [];

        if ($product && $gudang) {
            $query = WarehouseTransaction::find()
                ->where([
                    'product_id' => $product_id,
                    'gudang_id' => $gudang->id,
                    'type' => [
                        WarehouseTransaction::TYPE_DEBIT,
                        WarehouseTransaction::TYPE_CREDIT
                    ]
                ]);

            if ($date_mulai) {
                $query->andWhere(['>=', 'date', $date_mulai]);
            }
            if ($date_sampai) {
                $query->andWhere(['<=', 'date', $date_sampai]);
            }

            $wh_trans = $query
                ->orderBy([
                    'date' => 'DESC',
                    'created_at' => 'DESC'
                ])
                ->all();

            $date_mulai_m1h = date('Y-m-d', strtotime($date_mulai . '  -1 days'));

            // get stock awal
            $stock = $product->getPersediaan($gudang->id, null, $date_mulai_m1h);
            foreach ($wh_trans as $trans) {
                /* @var $trans WarehouseTransaction */
                $stock_awal = $stock;

                if ($trans->type == WarehouseTransaction::TYPE_DEBIT) {
                    $stock += $trans->qty;
                } else {
                    $stock -= $trans->qty;
                }

                // get penerimaan barang product
                $penProduct = $trans->getPenerimaanBarangProduct();

                $suratJalanItem = SuratJalanProduct::find()
                    ->where(['product_id' => $product_id])
                    ->andWhere(['warehouse_transaction_id' => $trans->id])
                    ->one();
                /* @var $suratJalanItem SuratJalanProduct */


                $data[] = [
                    'no' => $trans->id,
                    'tanggal' => $trans->date,
                    'jenis' => $pdf || $xlsx ? $trans->getTypeString() : $trans->getTypeHtml(),
                    'type' => $trans->type,
                    'qty' => $trans->qty,
                    'sn' => $trans->batch->serial_number,
                    'batch' => $trans->batch?->no,
                    'tanggal_produksi' => $trans->batch?->tanggal_produksi,
                    'ED' => $trans->batch?->expired_date,
                    'stock_awal' => $stock_awal,
                    'no_faktur_pembelian' => $penProduct ? $penProduct->penerimaanBarang->no_surat_jalan : '',
                    'tanggal_masuk' => $penProduct ? $penProduct->penerimaanBarang->date : '',
                    'supplier' => $penProduct ? $penProduct->penerimaanBarang->contact->name : '',
                    'no_faktur_penjualan' => $trans->getSuratJalan()?->fakturPenjualan?->no,
                    'no_surat_jalan' => $trans->getSuratJalan()?->no,
                    'customer' => $trans->getSuratJalan()?->contact?->name,
                    'stock' => $stock,
                    'catatan' => $suratJalanItem ? $suratJalanItem->note : ''
                ];
            }
        }

        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            // summary product
            $row = 1;
            $sheet->setCellValue('B' . $row, 'NO IZIN EDAR');
            $sheet->setCellValue('C' . $row, $product->izin_edar);
            $row++;
            $sheet->setCellValue('B' . $row, 'NAMA BARANG');
            $sheet->setCellValue('C' . $row, $product->name);
            $sheet->setCellValue('E' . $row, 'CAT');
            $sheet->setCellValue('F' . $row, $product->cat);
            $row++;

            $sheet->setCellValue('B' . $row, 'KEMASAN');
            $sheet->setCellValue('C' . $row, $product->kemasan);
            $row++;
            $sheet->setCellValue('B' . $row, 'ISI');
            $sheet->setCellValue('C' . $row, $product->isi_kemasan);
            $row++;
            $sheet->setCellValue('B' . $row, 'SATUAN');
            $sheet->setCellValue('C' . $row, $product->unit?->code);
            $row++;

            // header
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'SN');
            $sheet->setCellValue('C' . $row, 'BATCH');
            $sheet->setCellValue('D' . $row, 'TANGGAL PRODUKSI');
            $sheet->setCellValue('E' . $row, 'TANGGAL EXPIRED');
            $sheet->setCellValue('F' . $row, 'STOCK AWAL');
            $sheet->setCellValue('G' . $row, 'STOCK MASUK');
            $sheet->setCellValue('K' . $row, 'STOCK KELUAR');
            $sheet->setCellValue('P' . $row, 'STOCK');
            $sheet->setCellValue('Q' . $row, 'CATATAN');
            $row++;

            $sheet->setCellValue('G' . $row, 'NO SURAT JALAN MASUK');
            $sheet->setCellValue('H' . $row, 'SUPPLIER');
            $sheet->setCellValue('I' . $row, 'JML BARANG MASUK');
            $sheet->setCellValue('J' . $row, 'TANGGAL MASUK');
            $sheet->setCellValue('K' . $row, 'NO SJ');
            $sheet->setCellValue('L' . $row, 'NO FAKTUR KELUAR');
            $sheet->setCellValue('M' . $row, 'CUSTOMER');
            $sheet->setCellValue('N' . $row, 'JML BARANG KELUAR');
            $sheet->setCellValue('O' . $row, 'TANGGAL KELUAR');
            $row++;

            // content

            foreach ($data as $n => $d) {
                $sheet->setCellValue('A' . $row, $d['no']);
                $sheet->setCellValue('B' . $row, $d['sn']);
                $sheet->setCellValue('C' . $row, $d['batch']);
                $sheet->setCellValue('D' . $row, $d['tanggal_produksi']);
                $sheet->setCellValue('E' . $row, $d['ED']);
                $sheet->setCellValue('F' . $row, $d['stock_awal']);

                if ($d['type'] == WarehouseTransaction::TYPE_DEBIT) {
                    $sheet->setCellValue('G' . $row, $d['no_faktur_pembelian']);
                    $sheet->setCellValue('H' . $row, $d['supplier']);
                    $sheet->setCellValue('I' . $row, $d['qty']);
                    $sheet->setCellValue('J' . $row, $d['tanggal_masuk']);
                } else {
                    $sheet->setCellValue('K' . $row, $d['no_surat_jalan']);
                    $sheet->setCellValue('L' . $row, $d['no_faktur_penjualan']);
                    $sheet->setCellValue('M' . $row, $d['customer']);
                    $sheet->setCellValue('N' . $row, $d['qty']);
                    $sheet->setCellValue('O' . $row, $d['tanggal']);
                }
                $sheet->setCellValue('P' . $row, $d['stock']);
                $sheet->setCellValue('Q' . $row, $d['catatan']);


                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-stock-product-kemenkes.xlsx"');
            $writer->save('php://output');
            exit();
        }

        return $this->render('stock-product-kemenkes', [
            'product_id' => $product_id,
            'product' => $product,
            'gudang_id' => $gudang_id,
            'gudang' => $gudang,
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'data' => $data
        ]);
    }

    public function actionFakturPenjualan()
    {
        $pdf = $this->request->get("pdf");
        $xlsx = $this->request->get("xlsx");
        $customer_id = $this->request->get("customer_id");
        $date_mulai = $this->request->get("date_mulai");
        $date_sampai = $this->request->get("date_sampai");

        /* @var $customer Contact */
        $customer = null;

        if ($customer_id)
            $customer = Contact::find()
                ->where(['id' => $customer_id, 'type' => Contact::TYPE_CUSTOMER])
                ->one();

        $data = [];

        $query = FakturPenjualan::find();
        if ($customer) {
            $query->andWhere([
                'contact_id' => $customer->id
            ]);
        }

        if ($date_mulai) {
            $query->andWhere(['>=', 'date', $date_mulai]);
        }
        if ($date_sampai) {
            $query->andWhere(['<=', 'date', $date_sampai]);
        }

        $faktur_penjualans = $query->all();

        foreach ($faktur_penjualans as $faktur) {
            /* @var $faktur FakturPenjualan */
            $payment = $faktur->getFakturPenjualanPayments()->one();
            /* @var $payment FakturPenjualanPayment */
            $data[] = [
                'id' => $faktur->id,
                'no' => $faktur->no,
                'tanggal' => $faktur->date,
                'customer' => $faktur->contact?->name,
                'company' => $faktur->contact?->company,
                'npwp' => $faktur->contact?->npwp,
                'jml_setelah_ppn' => $faktur->amount,
                'dpp' => $faktur->sub_amount,
                'ppn' => $faktur->tax_total,
                'ongkir' => $faktur->biaya_lainnya,
                'jenis_pelunasan' => $payment ? $payment->method : "",
                'jenis_pelunasan_string' => $payment ? $payment->getMethodString() : "",
                'tgl_pelunasan' => $payment ? $payment->date : "",
                'keterangan' => $faktur->note . ($payment ? " " . $payment->note : ''),
                'status_payment' => $faktur->getStatusPaymentHtml()
            ];
        }

        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            // header
            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'Tanggal Faktur');
            $sheet->setCellValue('C1', 'Nama Customer');
            $sheet->setCellValue('D1', 'Nama Perusahaan');
            $sheet->setCellValue('E1', 'NPWP');
            $sheet->setCellValue('F1', 'No Faktur Pajak');
            $sheet->setCellValue('G1', 'Jml Setelah PPN (Rp)');
            $sheet->setCellValue('H1', 'PPN (Rp)');
            $sheet->setCellValue('I1', 'DPP (Rp)');
            $sheet->setCellValue('J1', 'Ongkir (Rp)');
            $sheet->setCellValue('K1', 'Pelunasan Tunai');
            $sheet->setCellValue('L1', 'Pelunasan Non Tunai');
            $sheet->setCellValue('M1', 'Tanggal Lunas');
            $sheet->setCellValue('N1', 'Estimasi PPH 23');
            $sheet->setCellValue('O1', 'PPH Pasal 22 Pemerintah');
            $sheet->setCellValue('P1', 'Keterangan');

            // content
            $row = 2;

            foreach ($data as $n => $d) {
                $sheet->setCellValue('A' . $row, $d['id']);
                $sheet->setCellValue('B' . $row, $d['tanggal']);
                $sheet->setCellValue('C' . $row, $d['customer']);
                $sheet->setCellValue('D' . $row, $d['company']);
                $sheet->setCellValue('E' . $row, $d['npwp']);
                $sheet->setCellValue('F' . $row, $d['no']);
                $sheet->setCellValue('G' . $row, $d['jml_setelah_ppn']);
                $sheet->setCellValue('H' . $row, $d['ppn']);
                $sheet->setCellValue('I' . $row, $d['dpp']);
                $sheet->setCellValue('J' . $row, $d['ongkir']);

                if ($d['jenis_pelunasan'] === FakturPenjualanPayment::METHOD_TUNAI) {
                    $sheet->setCellValue('K' . $row, 'Ya');
                }
                if ($d['jenis_pelunasan'] === FakturPenjualanPayment::METHOD_TRANSFER || $d['jenis_pelunasan'] === FakturPenjualanPayment::METHOD_GIRO_CEK) {
                    $sheet->setCellValue('L' . $row, 'Ya');
                }
                $sheet->setCellValue('M' . $row, $d['tgl_pelunasan']);
                $sheet->setCellValue('P' . $row, $d['keterangan']);

                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-faktur-penjualan.xlsx"');
            $writer->save('php://output');
            exit();
        }


        return $this->render('faktur-penjualan', [
            'customer_id' => $customer_id,
            'customer' => $customer,
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'data' => $data
        ]);
    }


    public function actionFakturPembelian()
    {
        $pdf = $this->request->get("pdf");
        $xlsx = $this->request->get("xlsx");
        $supplier_id = $this->request->get("supplier_id");
        $date_mulai = $this->request->get("date_mulai");
        $date_sampai = $this->request->get("date_sampai");
        $company = $this->request->get("company");
        $payment_status = $this->request->get("payment_status");

        /* @var $supplier Contact */
        $supplier = null;

        if ($supplier_id)
            $supplier = Contact::find()
                ->where(['id' => $supplier_id, 'type' => Contact::TYPE_VENDOR])
                ->one();

        $data = [];

        $query = FakturPembelian::find()
            ->leftJoin('contact', 'contact.id = faktur_pembelian.contact_id');
        if ($supplier) {
            $query->andWhere([
                'contact_id' => $supplier->id
            ]);
        }

        if ($date_mulai) {
            $query->andWhere(['>=', 'date', $date_mulai]);
        }
        if ($date_sampai) {
            $query->andWhere(['<=', 'date', $date_sampai]);
        }
        if ($company) {
            $query->andWhere(['LIKE', 'contact.company', $company]);
        }
        if (!empty($payment_status)) {
            $query->andWhere(['status_payment' => $payment_status]);
        }
        $faktur_pembelian = $query->all();

        foreach ($faktur_pembelian as $faktur) {
            /* @var $faktur FakturPembelian */
            $payment = $faktur->getFakturPembelianPayments()->one();
            /* @var $payment FakturPembelianPayment */
            $data[] = [
                'id' => $faktur->id,
                'no' => $faktur->no,
                'tanggal' => $faktur->date,
                'customer' => $faktur->contact?->name,
                'company' => $faktur->contact?->company,
                'npwp' => $faktur->contact?->npwp,
                'jml_setelah_ppn' => $faktur->amount,
                'dpp' => $faktur->sub_amount,
                'ppn' => $faktur->tax_total,
                'ongkir' => $faktur->ongkir,
                'jenis_pelunasan' => $payment ? $payment->method : "",
                'jenis_pelunasan_string' => $payment ? $payment->getMethodString() : "",
                'tgl_pelunasan' => $payment ? $payment->date : "",
                'keterangan' => $faktur->note . ($payment ? " " . $payment->note : ''),
                'status_payment' => $faktur->getStatusPaymentHtml()
            ];
        }

        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            // header
            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'Tanggal Faktur');
            $sheet->setCellValue('C1', 'Nama Supplier');
            $sheet->setCellValue('D1', 'Nama Perusahaan');
            $sheet->setCellValue('E1', 'NPWP');
            $sheet->setCellValue('F1', 'No Faktur');
            $sheet->setCellValue('G1', 'Jml Setelah PPN (Rp)');
            $sheet->setCellValue('H1', 'PPN (Rp)');
            $sheet->setCellValue('I1', 'DPP (Rp)');
            $sheet->setCellValue('J1', 'Ongkir (Rp)');
            $sheet->setCellValue('K1', 'Pelunasan Tunai');
            $sheet->setCellValue('L1', 'Pelunasan Non Tunai');
            $sheet->setCellValue('M1', 'Tanggal Lunas');
            $sheet->setCellValue('N1', 'Keterangan');

            // content
            $row = 2;

            foreach ($data as $n => $d) {
                $sheet->setCellValue('A' . $row, $d['id']);
                $sheet->setCellValue('B' . $row, $d['tanggal']);
                $sheet->setCellValue('C' . $row, $d['customer']);
                $sheet->setCellValue('D' . $row, $d['company']);
                $sheet->setCellValue('E' . $row, $d['npwp']);
                $sheet->setCellValue('F' . $row, $d['no']);
                $sheet->setCellValue('G' . $row, $d['jml_setelah_ppn']);
                $sheet->setCellValue('H' . $row, $d['ppn']);
                $sheet->setCellValue('I' . $row, $d['dpp']);
                $sheet->setCellValue('J' . $row, $d['ongkir']);

                if ($d['jenis_pelunasan'] === FakturPembelianPayment::METHOD_TUNAI) {
                    $sheet->setCellValue('K' . $row, 'Ya');
                }
                if ($d['jenis_pelunasan'] === FakturPembelianPayment::METHOD_TRANSFER || $d['jenis_pelunasan'] === FakturPembelianPayment::METHOD_GIRO_CEK) {
                    $sheet->setCellValue('L' . $row, 'Ya');
                }
                $sheet->setCellValue('M' . $row, $d['tgl_pelunasan']);
                $sheet->setCellValue('N' . $row, $d['keterangan']);

                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-faktur-pembelian.xlsx"');
            $writer->save('php://output');
            exit();
        }


        return $this->render('faktur-pembelian', [
            'supplier_id' => $supplier_id,
            'supplier' => $supplier,
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'company' => $company,
            'payment_status' => $payment_status,
            'data' => $data
        ]);
    }


    public function actionPembelian()
    {
        $xlsx = $this->request->get("xlsx");
        $date_mulai = $this->request->get('date_mulai', date('Y-m') . '-01');
        $date_sampai = $this->request->get('date_sampai', date('Y-m-d'));
        $supplier_id = $this->request->get('supplier_id');
        $product_id = $this->request->get('product_id');
        $company = $this->request->get('company');

        $supplier = null;
        if ($supplier_id) {
            $supplier = Contact::find()->where([
                'id' => $supplier_id,
                'type' => Contact::TYPE_VENDOR
            ])->one();
        }
        $product = null;
        if ($product_id) {
            $product = Product::findOne($product_id);
        }


        $data = [];
        $query = FakturPembelianItem::find()
            ->leftJoin('faktur_pembelian', 'faktur_pembelian.id = faktur_pembelian_id')
            ->leftJoin('contact', 'faktur_pembelian.contact_id = contact.id')
            ->where('faktur_pembelian.date >= :dm AND faktur_pembelian.date <= :ds', [
                ':dm' => $date_mulai,
                ':ds' => $date_sampai
            ]);

        if ($supplier) {
            $query->andWhere(['faktur_pembelian.contact_id' => $supplier->id]);
        }
        if ($product) {
            $query->andWhere(['faktur_pembelian_item.product_id' => $product->id]);
        }
        if ($company) {
            $query->andWhere(['LIKE', 'contact.company', $company]);
        }

        //        $faktur_pembelian_id = null;

        $faktur_pembelian_items = $query->orderBy('faktur_pembelian_id')->all();
        foreach ($faktur_pembelian_items as $index => $item) {
            /* @var FakturPembelianItem $item */
            $payment = $item->fakturPembelian->getFakturPembelianPayments()
                ->orderBy('id DESC')->one();

            /* @var $payment FakturPembelianPayment */

            $data[] = [
                'faktur_id' => $item->fakturPembelian->id,
                'tanggal_pembelian' => $item->fakturPembelian->date,
                'no_faktur' => $item->fakturPembelian->no,
                'no_faktur_pajak' => $item->fakturPembelian->no_faktur_pajak,
                'nama_contact' => $item->fakturPembelian->contact?->name,
                'nama_perusahaan' => $item->fakturPembelian->contact?->company,
                'npwp' => $item->fakturPembelian->contact?->npwp,
                'nama_barang' => $item->product?->name,
                'harga_satuan' => $item->price,
                'jml_pembelian' => $item->qty,
                'satuan' => $item->product?->unit->code,
                'discount' => $item->discount,
                'ppn' => $item->fakturPembelian->tax_percent,
                'harga_barang_total_belum_pajak' => $item->total,
                'harga_barang_total' => $item->total + ($item->total * $item->fakturPembelian->tax_percent / 100),
                'harga_barang_total_faktur' => $item->fakturPembelian->amount,
                'ongkir' => $item->fakturPembelian->ongkir,
                'pelunasan_tunai' => $payment ? ($payment->method == FakturPembelianPayment::METHOD_TUNAI ? 1 : 0) : 0,
                'pelunasan_non_tunai' => $payment ? ($payment->method != FakturPembelianPayment::METHOD_TUNAI ? 1 : 0) : 0,
                'tanggal_lunas' => $payment ? $payment->date : '',
                'keterangan' => $payment ? $payment->note : '',
            ];

            //            if($faktur_pembelian_id == null) $faktur_pembelian_id = $item->faktur_pembelian_id;
            //
            //            $next = $faktur_pembelian_items[$index + 1] ?? null;
            //            /* @var FakturPembelianItem|null $next */
            //            if($next && $faktur_pembelian_id !== $next->faktur_pembelian_id){
            //                // tambahkan ongkir
            //                if($item->fakturPembelian->ongkir > 0){
            //                    $data[] = [
            //                        'faktur_id' => $item->fakturPembelian->id,
            //                        'tanggal_pembelian' => $item->fakturPembelian->date,
            //                        'no_faktur' => $item->fakturPembelian->no,
            //                        'nama_perusahaan' => $item->fakturPembelian->contact?->name,
            //                        'npwp' => $item->fakturPembelian->contact?->npwp,
            //                        'nama_barang' => 'ONGKIR',
            //                        'harga_satuan' => $item->fakturPembelian->ongkir,
            //                        'jml_pembelian' => 1,
            //                        'satuan' => '',
            //                        'discount' => '',
            //                        'ppn' => '',
            //                        'harga_barang_total' => $item->fakturPembelian->ongkir,
            //                        'harga_barang_total_faktur' => $item->fakturPembelian->ongkir,
            //                        'pelunasan_tunai' => $payment ? ($payment->method == FakturPembelianPayment::METHOD_TUNAI ? 1 : 0) : 0,
            //                        'pelunasan_non_tunai' => $payment ? ($payment->method != FakturPembelianPayment::METHOD_TUNAI ? 1 : 0) : 0,
            //                        'tanggal_lunas' => $payment ? $payment->date : '',
            //                        'keterangan' => $payment ? $payment->note : '',
            //                    ];
            //                }
            //
            //                $faktur_pembelian_id = $next->faktur_pembelian_id;
            //            }
        }


        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $row = 1;

            // header
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Tgl Pembelian');
            $sheet->setCellValue('C' . $row, 'Nomor Faktur');
            $sheet->setCellValue('D' . $row, 'Nomor Faktur Pajak');
            $sheet->setCellValue('E' . $row, 'Nama Contact');
            $sheet->setCellValue('F' . $row, 'Nama Perusahaan');
            $sheet->setCellValue('G' . $row, 'NPWP');
            $sheet->setCellValue('H' . $row, 'Nama Barang');
            $sheet->setCellValue('I' . $row, 'Harga Barang Satuan');
            $sheet->setCellValue('J' . $row, 'Jumlah Pembelian');
            $sheet->setCellValue('K' . $row, 'Satuan');
            $sheet->setCellValue('L' . $row, 'Disc (%)');
            $sheet->setCellValue('M' . $row, 'PPN (%)');
            $sheet->setCellValue('N' . $row, 'Harga Barang Total');
            $sheet->setCellValue('O' . $row, 'Harga Barang Total');
            $sheet->setCellValue('P' . $row, 'Ongkir');
            $sheet->setCellValue('Q' . $row, 'Harga Barang Total Faktur');
            $sheet->setCellValue('R' . $row, 'Pelunasan');
            $sheet->setCellValue('U' . $row, 'Keterangan');
            $row++;
            $sheet->setCellValue('I' . $row, '(Belum Termasuk PPN)');
            $sheet->setCellValue('N' . $row, '(Belum Termasuk PPN)');
            $sheet->setCellValue('O' . $row, '(Sudah Termasuk PPN)');
            $sheet->setCellValue('Q' . $row, '(Sudah Termasuk PPN & Ongkos Kirim)');
            $sheet->setCellValue('R' . $row, 'Tunai');
            $sheet->setCellValue('S' . $row, 'Non Tunai');
            $sheet->setCellValue('T' . $row, 'Tgl Lunas');
            $row++;

            // content

            $n = 0;
            $last_faktur_id = null;
            foreach ($data as $n => $d) {
                $is_diff = $last_faktur_id != $d['faktur_id'];
                $last_faktur_id = $d['faktur_id'];

                $n++;

                $sheet->setCellValue('A' . $row, $n);

                if ($is_diff) {
                    $sheet->setCellValue('B' . $row, $d['tanggal_pembelian']);
                    $sheet->setCellValue('C' . $row, $d['no_faktur']);
                    $sheet->setCellValue('D' . $row, $d['no_faktur_pajak']);
                    $sheet->setCellValue('E' . $row, $d['nama_contact']);
                    $sheet->setCellValue('F' . $row, $d['nama_perusahaan']);
                    $sheet->setCellValue('G' . $row, $d['npwp']);
                }
                $sheet->setCellValue('H' . $row, $d['nama_barang']);
                $sheet->setCellValue('I' . $row, $d['harga_satuan']);
                $sheet->setCellValue('J' . $row, $d['jml_pembelian']);
                $sheet->setCellValue('K' . $row, $d['satuan']);
                $sheet->setCellValue('L' . $row, $d['discount']);
                $sheet->setCellValue('M' . $row, $d['ppn']);
                $sheet->setCellValue('N' . $row, $d['harga_barang_total_belum_pajak']);
                $sheet->setCellValue('O' . $row, $d['harga_barang_total']);
                if ($is_diff)
                    $sheet->setCellValue('P' . $row, $d['ongkir']);
                if ($is_diff)
                    $sheet->setCellValue('Q' . $row, $d['harga_barang_total_faktur']);
                if ($is_diff)
                    $sheet->setCellValue('R' . $row, $d['pelunasan_tunai'] == 1 ? "Ya" : "");
                if ($is_diff)
                    $sheet->setCellValue('S' . $row, $d['pelunasan_non_tunai'] == 1 ? "Ya" : "");
                if ($is_diff)
                    $sheet->setCellValue('T' . $row, $d['tanggal_lunas']);
                if ($is_diff)
                    $sheet->setCellValue('U' . $row, $d['keterangan']);

                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-pembelian.xlsx"');
            $writer->save('php://output');
            exit();
        }


        return $this->render('pembelian', [
            'data' => $data,
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'supplier_id' => $supplier_id,
            'supplier' => $supplier,
            'product_id' => $product_id,
            'company' => $company
        ]);
    }

    public function actionPenjualan()
    {
        $xlsx = $this->request->get("xlsx");
        $date_mulai = $this->request->get('date_mulai', date('Y-m') . '-01');
        $date_sampai = $this->request->get('date_sampai', date('Y-m-d'));
        $customer_id = $this->request->get('customer_id');

        $customer = null;
        if ($customer_id) {
            $customer = Contact::find()->where([
                'id' => $customer_id,
                'type' => Contact::TYPE_CUSTOMER
            ])->one();
        }

        $data = [];
        $query = FakturPenjualanItem::find()
            ->leftJoin('faktur_penjualan', 'faktur_penjualan.id = faktur_penjualan_id')
            ->where('faktur_penjualan.date >= :dm AND faktur_penjualan.date <= :ds', [
                ':dm' => $date_mulai,
                ':ds' => $date_sampai
            ]);

        if ($customer) {
            $query->andWhere(['faktur_penjualan.contact_id' => $customer->id]);
        }

        $faktur_penjualan_items = $query
            ->orderBy('faktur_penjualan_id')
            ->all();

        //        $faktur_penjualan_id = null;

        foreach ($faktur_penjualan_items as $index => $item) {
            /* @var FakturPenjualanItem $item */
            $payment = $item->fakturPenjualan->getFakturPenjualanPayments()
                ->orderBy('id DESC')->one();

            /* @var $payment FakturPenjualanPayment */

            $data[] = [
                'faktur_id' => $item->fakturPenjualan->id,
                'tanggal_pembelian' => $item->fakturPenjualan->date,
                'no_faktur' => $item->fakturPenjualan->no,
                'no_faktur_pajak' => $item->fakturPenjualan->no_faktur_pajak,
                'nama_contact' => $item->fakturPenjualan->contact?->name,
                'nama_perusahaan' => $item->fakturPenjualan->contact?->company,
                'npwp' => $item->fakturPenjualan->contact?->npwp,
                'nama_barang' => $item->product?->name,
                'harga_satuan' => $item->price,
                'jml_pembelian' => $item->qty,
                'satuan' => $item->product?->unit->code,
                'discount' => $item->discount_percent,
                'ppn' => $item->fakturPenjualan->tax_percent,
                'harga_barang_total_belum_pajak' => $item->amount,
                'harga_barang_total' => $item->amount + ($item->amount * $item->fakturPenjualan->tax_percent / 100),
                'harga_barang_total_faktur' => $item->fakturPenjualan->amount + $item->fakturPenjualan->biaya_lainnya,
                'ongkir' => $item->fakturPenjualan->biaya_lainnya,
                'pelunasan_tunai' => $payment ? ($payment->method == FakturPenjualanPayment::METHOD_TUNAI ? 1 : 0) : 0,
                'pelunasan_non_tunai' => $payment ? ($payment->method != FakturPenjualanPayment::METHOD_TUNAI ? 1 : 0) : 0,
                'tanggal_lunas' => $payment ? $payment->date : '',
                'keterangan' => ($item->fakturPenjualan->note) . ($payment ? $payment->note : ''),
            ];


            //            if($faktur_penjualan_id == null) $faktur_penjualan_id = $item->faktur_penjualan_id;
            //
            //            $next = $faktur_penjualan_items[$index + 1] ?? null;
            //            /* @var FakturPenjualanItem|null $next */
            //            if($next && $faktur_penjualan_id !== $next->faktur_penjualan_id){
            //                // tambahkan ongkir
            //                if($item->fakturPenjualan->biaya_lainnya > 0){
            //                    $data[] = [
            //                        'faktur_id' => $item->fakturPenjualan->id,
            //                        'tanggal_pembelian' => $item->fakturPenjualan->date,
            //                        'no_faktur' => $item->fakturPenjualan->no,
            //                        'nama_perusahaan' => $item->fakturPenjualan->contact?->name,
            //                        'npwp' => $item->fakturPenjualan->contact?->npwp,
            //                        'nama_barang' => 'ONGKIR',
            //                        'harga_satuan' => $item->fakturPenjualan->biaya_lainnya,
            //                        'jml_pembelian' => 1,
            //                        'satuan' => '',
            //                        'discount' => '',
            //                        'ppn' => '',
            //                        'harga_barang_total' => $item->fakturPenjualan->biaya_lainnya,
            //                        'harga_barang_total_faktur' => $item->fakturPenjualan->biaya_lainnya,
            //                        'pelunasan_tunai' => $payment ? ($payment->method == FakturPenjualanPayment::METHOD_TUNAI ? 1 : 0) : 0,
            //                        'pelunasan_non_tunai' => $payment ? ($payment->method != FakturPenjualanPayment::METHOD_TUNAI ? 1 : 0) : 0,
            //                        'tanggal_lunas' => $payment ? $payment->date : '',
            //                        'keterangan' => $payment ? $payment->note : '',
            //                    ];
            //                }
            //
            //                $faktur_penjualan_id = $next->faktur_penjualan_id;
            //            }
        }


        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $row = 1;

            // header
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Tgl Penjualan');
            $sheet->setCellValue('C' . $row, 'Nomor Faktur');
            $sheet->setCellValue('D' . $row, 'Nomor Faktur Pajak');
            $sheet->setCellValue('E' . $row, 'Nama Customer');
            $sheet->setCellValue('F' . $row, 'Nama Perusahaan');
            $sheet->setCellValue('G' . $row, 'NPWP');
            $sheet->setCellValue('H' . $row, 'Nama Barang');
            $sheet->setCellValue('I' . $row, 'Harga Barang Satuan');
            $sheet->setCellValue('J' . $row, 'Jumlah Penjualan');
            $sheet->setCellValue('K' . $row, 'Satuan');
            $sheet->setCellValue('L' . $row, 'Disc (%)');
            $sheet->setCellValue('M' . $row, 'PPN (%)');
            $sheet->setCellValue('N' . $row, 'Harga Barang Total');
            $sheet->setCellValue('O' . $row, 'Harga Barang Total');
            $sheet->setCellValue('P' . $row, 'Ongkos Kirim');
            $sheet->setCellValue('Q' . $row, ' Harga Barang Total Faktur ');
            $sheet->setCellValue('R' . $row, 'Pelunasan');
            $sheet->setCellValue('U' . $row, 'Keterangan');
            $row++;
            $sheet->setCellValue('I' . $row, '(Belum Termasuk PPN)');
            $sheet->setCellValue('N' . $row, '(Belum Termasuk PPN)');
            $sheet->setCellValue('O' . $row, '(Sudah Termasuk PPN)');
            $sheet->setCellValue('Q' . $row, '(Sudah Termasuk PPN & Ongkos Kirim)');
            $sheet->setCellValue('R' . $row, 'Tunai');
            $sheet->setCellValue('S' . $row, 'Non Tunai');
            $sheet->setCellValue('T' . $row, 'Tgl Lunas');
            $row++;

            // content

            $n = 0;
            $last_faktur_id = null;
            foreach ($data as $n => $d) {
                $is_diff = $last_faktur_id != $d['faktur_id'];
                $last_faktur_id = $d['faktur_id'];

                $n++;

                $sheet->setCellValue('A' . $row, $n);

                if ($is_diff) {
                    $sheet->setCellValue('B' . $row, $d['tanggal_pembelian']);
                    $sheet->setCellValue('C' . $row, $d['no_faktur']);
                    $sheet->setCellValue('D' . $row, $d['no_faktur_pajak']);
                    $sheet->setCellValue('E' . $row, $d['nama_contact']);
                    $sheet->setCellValue('F' . $row, $d['nama_perusahaan']);
                    $sheet->setCellValue('G' . $row, $d['npwp']);
                }
                $sheet->setCellValue('H' . $row, $d['nama_barang']);
                $sheet->setCellValue('I' . $row, $d['harga_satuan']);
                $sheet->setCellValue('J' . $row, $d['jml_pembelian']);
                $sheet->setCellValue('K' . $row, $d['satuan']);
                $sheet->setCellValue('L' . $row, $d['discount']);
                $sheet->setCellValue('M' . $row, $d['ppn']);
                $sheet->setCellValue('N' . $row, $d['harga_barang_total_belum_pajak']);
                $sheet->setCellValue('O' . $row, $d['harga_barang_total']);
                if ($is_diff)
                    $sheet->setCellValue('P' . $row, $d['ongkir']);
                if ($is_diff)
                    $sheet->setCellValue('Q' . $row, $d['harga_barang_total_faktur']);
                if ($is_diff)
                    $sheet->setCellValue('R' . $row, $d['pelunasan_tunai'] == 1 ? "Ya" : "");
                if ($is_diff)
                    $sheet->setCellValue('S' . $row, $d['pelunasan_non_tunai'] == 1 ? "Ya" : "");
                if ($is_diff)
                    $sheet->setCellValue('T' . $row, $d['tanggal_lunas']);
                if ($is_diff)
                    $sheet->setCellValue('U' . $row, $d['keterangan']);

                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-penjualan.xlsx"');
            $writer->save('php://output');
            exit();
        }


        return $this->render('penjualan', [
            'data' => $data,
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'customer_id' => $customer_id,
            'customer' => $customer
        ]);
    }

    public function actionLabaRugi()
    {

        $pdf = $this->request->get('pdf');
        $date_mulai = $this->request->get('date_mulai', date('Y') . '-01-01');
        $date_sampai = $this->request->get('date_sampai', date('Y-m-d'));

        $fakturPenjualans = FakturPenjualan::find()
            ->where('date BETWEEN :d1 AND :d2', [
                ':d1' => $date_mulai,
                ':d2' => $date_sampai
            ])
            ->all();
        $transaksiPendapatans = [];

        foreach (KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENDAPATAN])->all() as $katPendapatan) {
            /* @var $katPendapatan KategoriTransaksi */
            $trans = TransaksiKas::find()
                ->where('date BETWEEN :d1 AND :d2', [
                    ':d1' => $date_mulai,
                    ':d2' => $date_sampai
                ])
                ->andWhere([
                    'type' => TransaksiKas::TYPE_DEBIT,
                    'kategori_transaksi_id' => $katPendapatan->id,
                    'is_withdraw' => 0,
                    'is_deposit' => 0,
                ])
                ->sum('total');

            if ($trans > 0) {
                $transaksiPendapatans[] = [
                    'name' => $katPendapatan->name,
                    'total' => $trans
                ];
            }
        }
        $trans = TransaksiKas::find()
            ->where('date BETWEEN :d1 AND :d2', [
                ':d1' => $date_mulai,
                ':d2' => $date_sampai
            ])
            ->andWhere([
                'type' => TransaksiKas::TYPE_DEBIT,
                'is_withdraw' => 0,
                'is_deposit' => 0,
            ])
            ->andWhere('kategori_transaksi_id IS NULL')
            ->sum('total');
        if ($trans > 0) {
            $transaksiPendapatans[] = [
                'name' => 'Lain-lain',
                'total' => $trans
            ];
        }

        $fakturPembelians = FakturPembelian::find()
            ->where('date BETWEEN :d1 AND :d2', [
                ':d1' => $date_mulai,
                ':d2' => $date_sampai
            ])
            ->all();


        $transaksiPengeluarans = [];

        foreach (KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENGELUARAN])->all() as $katPengeluaran) {
            /* @var $katPengeluaran KategoriTransaksi */
            $trans = TransaksiKas::find()
                ->where('date BETWEEN :d1 AND :d2', [
                    ':d1' => $date_mulai,
                    ':d2' => $date_sampai
                ])
                ->andWhere([
                    'type' => TransaksiKas::TYPE_CREDIT,
                    'kategori_transaksi_id' => $katPengeluaran->id,
                    'is_withdraw' => 0,
                    'is_deposit' => 0,
                ])
                ->sum('total');

            if ($trans > 0) {
                $transaksiPengeluarans[] = [
                    'name' => $katPengeluaran->name,
                    'total' => $trans
                ];
            }
        }
        $trans = TransaksiKas::find()
            ->where('date BETWEEN :d1 AND :d2', [
                ':d1' => $date_mulai,
                ':d2' => $date_sampai
            ])
            ->andWhere([
                'type' => TransaksiKas::TYPE_CREDIT,
                'is_withdraw' => 0,
                'is_deposit' => 0,
            ])
            ->andWhere('kategori_transaksi_id IS NULL')
            ->sum('total');
        if ($trans > 0) {
            $transaksiPengeluarans[] = [
                'name' => 'Lain-lain',
                'total' => $trans
            ];
        }


        $date1 = new DateTime($date_mulai);
        $date2 = new DateTime($date_sampai);
        $interval = $date1->diff($date2);
        $lama_hari = $interval->days;

        $label_name = '';
        $label = [];
        $data = [];

        if ($lama_hari <= 31) {
            // chart harian

            $label_name = 'Hari';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1D'),
                $date2
            );

            $list_date = [];

            foreach ($period as $key => $value) {
                $date = $value->format('Y-m-d');
                $list_date[] = $date;
            }
            $list_date[] = $date2->format('Y-m-d');

            $list_pendapatan = [];
            $list_pengeluaran = [];
            $list_laba_rugi = [];

            foreach ($list_date as $date) {
                $formatted = Yii::$app->formatter->asDate($date);
                if (!in_array($formatted, $label)) {
                    $label[] = $formatted;
                }

                $pendapatan = (float)TransaksiKas::find()
                    ->where([
                        'date' => $date,
                        'type' => TransaksiKas::TYPE_DEBIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->sum('total');
                $list_pendapatan[] = $pendapatan;


                $pengeluaran = ((float)TransaksiKas::find()
                    ->where([
                        'date' => $date,
                        'type' => TransaksiKas::TYPE_CREDIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->sum('total'));

                $list_pengeluaran[] = -1 * $pengeluaran;
                $list_laba_rugi[] = ($pendapatan - $pengeluaran);
            }
            $data[] = [
                'name' => 'Pendapatan',
                'data' => $list_pendapatan,
                'type' => 'column',
            ];

            $data[] = [
                'name' => 'Pengeluaran',
                'data' => $list_pengeluaran,
                'type' => 'column',
            ];

            $data[] = [
                'name' => 'Laba Rugi',
                'data' => $list_laba_rugi,
                'type' => 'line',
            ];
        } else if ($lama_hari < 365) {
            // chart bulanan
            $months = [
                '01' => 'Jan',
                '02' => 'Feb',
                '03' => 'Mar',
                '04' => 'Apr',
                '05' => 'Mei',
                '06' => 'Jun',
                '07' => 'Jul',
                '08' => 'Agu',
                '09' => 'Sep',
                '10' => 'Okt',
                '11' => 'Nov',
                '12' => 'Des',
            ];

            $label_name = 'Bulan';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1M'),
                $date2
            );

            $list_month = [];

            foreach ($period as $key => $value) {
                $month = $value->format('m');
                $year = $value->format('Y');
                $list_month[] = ['year' => $year, 'month' => $month];
            }
            $m = $date2->format('m');
            $y = $date2->format('Y');
            if (!in_array(['year' => $y, 'month' => $m], $list_month))
                $list_month[] = ['year' => $y, 'month' => $m];


            $list_pendapatan = [];
            $list_pengeluaran = [];
            $list_laba_rugi = [];

            foreach ($list_month as $k) {
                $month = $k['month'];
                $year = $k['year'];

                $l = $months[$month] . ' ' . $year;

                if (!in_array($l, $label)) {
                    $label[] = $l;
                }

                $pendapatan = ((float)TransaksiKas::find()
                    ->where([
                        'type' => TransaksiKas::TYPE_DEBIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('MONTH(date) = :m AND YEAR(date) = :y', [
                        ':m' => $month,
                        ':y' => $year,
                    ])
                    ->sum('total'));

                $list_pendapatan[] = $pendapatan;

                $pengeluaran = ((float)TransaksiKas::find()
                    ->where([
                        'type' => TransaksiKas::TYPE_CREDIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('MONTH(date) = :m AND YEAR(date) = :y', [
                        ':m' => $month,
                        ':y' => $year,
                    ])
                    ->sum('total'));
                $list_pengeluaran[] = -1 * $pengeluaran;

                $list_laba_rugi[] = $pendapatan - $pengeluaran;
            }


            $data[] = [
                'name' => 'Pendapatan',
                'data' => $list_pendapatan,
                'type' => 'column',
            ];

            $data[] = [
                'name' => 'Pengeluaran',
                'data' => $list_pengeluaran,
                'type' => 'column',
            ];

            $data[] = [
                'name' => 'Laba Rugi',
                'data' => $list_laba_rugi,
                'type' => 'line',
            ];
        } else {
            // chart tahunan

            $label_name = 'Tahun';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1Y'),
                $date2
            );

            $list_year = [];

            foreach ($period as $key => $value) {
                $year = $value->format('Y');
                $list_year[] = $year;
            }
            $y = $date2->format('Y');
            if (!in_array($y, $list_year))
                $list_year[] = $y;


            $d = [
                'name' => 'Pendapatan',
                'data' => [],
                'type' => 'column'
            ];


            $list_pendapatan = [];
            $list_pengeluaran = [];
            $list_laba_rugi = [];

            foreach ($list_year as $year) {

                if (!in_array($year, $label)) {
                    $label[] = $year;
                }

                $pendapatan = (float)TransaksiKas::find()
                    ->where([
                        'type' => TransaksiKas::TYPE_DEBIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('YEAR(date) = :y', [
                        ':y' => $year,
                    ])
                    ->sum('total');
                $pengeluaran = (float)TransaksiKas::find()
                    ->where([
                        'type' => TransaksiKas::TYPE_CREDIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('YEAR(date) = :y', [
                        ':y' => $year,
                    ])
                    ->sum('total');
                $list_pendapatan[] = $pendapatan;
                $list_pengeluaran[] = -1 * $pengeluaran;
                $list_laba_rugi[] = $pendapatan - $pengeluaran;
            }

            $data[] = [
                'name' => 'Pendapatan',
                'data' => $list_pendapatan,
                'type' => 'column',
            ];

            $data[] = [
                'name' => 'Pengeluaran',
                'data' => $list_pengeluaran,
                'type' => 'column',
            ];

            $data[] = [
                'name' => 'Laba Rugi',
                'data' => $list_laba_rugi,
                'type' => 'line',
            ];
        }


        $xlsx = $this->request->get('xlsx');
        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            // header
            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'Sumber');
            $sheet->setCellValue('C1', 'Pendapatan');
            $sheet->setCellValue('D1', 'Pengeluaran');

            $row = 2;

            $sheet->setCellValue('A' . $row, 'PENDAPATAN');
            $row++;

            $total_pendapatan = 0;
            $total_pengeluaran = 0;
            $n = 1;

            foreach ($transaksiPendapatans as $trans) {
                $total_pendapatan += $trans['total'];

                $sheet->setCellValue('A' . $row, $n);
                $sheet->setCellValue('B' . $row, $trans['name']);
                $sheet->setCellValue('C' . $row, $trans['total']);
                $row++;
                $n++;
            }
            $sheet->setCellValue('A' . $row, 'PENGELUARAN');
            $row++;


            foreach ($transaksiPengeluarans as $trans) {
                $total_pengeluaran += $trans['total'];

                $sheet->setCellValue('A' . $row, $n);
                $sheet->setCellValue('B' . $row, $trans['name']);
                $sheet->setCellValue('D' . $row, $trans['total']);
                $row++;
                $n++;
            }
            $sheet->setCellValue('A' . $row, 'TOTAL');
            $sheet->setCellValue('C' . $row, $total_pendapatan);
            $sheet->setCellValue('D' . $row, $total_pengeluaran);
            $row++;


            $laba_rugi = ($total_pendapatan) - ($total_pengeluaran);
            $sheet->setCellValue('A' . $row, 'LABA RUGI ( INCOME - EXPENSE )');
            $sheet->setCellValue('C' . $row, $laba_rugi);
            $sheet->setCellValue('D' . $row, $laba_rugi > 0 ? 'LABA / UNTUNG' : 'RUGI');

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-laba-rugi.xlsx"');
            $writer->save('php://output');
            exit();
        }


        if ($pdf == 1) {
            $content = $this->renderPartial('_laba_rugi', [
                'date_mulai' => $date_mulai,
                'date_sampai' => $date_sampai,
                'fakturPenjualans' => $fakturPenjualans,
                'fakturPembelians' => $fakturPembelians,
                'transaksiPengeluarans' => $transaksiPengeluarans,
                'transaksiPendapatans' => $transaksiPendapatans,
                'data' => $data,
                'label' => $label,
                'label_name' => $label_name,
                'pdf' => $pdf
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Laba Rugi'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('laba_rugi', [
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'fakturPenjualans' => $fakturPenjualans,
            'fakturPembelians' => $fakturPembelians,
            'transaksiPengeluarans' => $transaksiPengeluarans,
            'transaksiPendapatans' => $transaksiPendapatans,
            'data' => $data,
            'label' => $label,
            'label_name' => $label_name,
        ]);
    }

    /**
     * @throws MpdfException
     * @throws CrossReferenceException
     * @throws InvalidConfigException
     * @throws PdfParserException
     * @throws PdfTypeException
     * @throws Exception
     */
    public function actionPendapatan()
    {
        $pdf = $this->request->get('pdf');
        $xlsx = $this->request->get('xlsx');
        $date_mulai = $this->request->get('date_mulai', date('Y') . '-01-01');
        $date_sampai = $this->request->get('date_sampai', date('Y-m-d'));


        $transaksiPendapatans = [];

        foreach (KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENDAPATAN])->all() as $katPendapatan) {
            /* @var $katPendapatan KategoriTransaksi */
            $trans = TransaksiKas::find()
                ->where('date BETWEEN :d1 AND :d2', [
                    ':d1' => $date_mulai,
                    ':d2' => $date_sampai
                ])
                ->andWhere([
                    'type' => TransaksiKas::TYPE_DEBIT,
                    'kategori_transaksi_id' => $katPendapatan->id,
                    'is_withdraw' => 0,
                    'is_deposit' => 0,
                ])
                ->sum('total');

            if ($trans > 0) {
                $list_transaksi = TransaksiKas::find()
                    ->where('date BETWEEN :d1 AND :d2', [
                        ':d1' => $date_mulai,
                        ':d2' => $date_sampai
                    ])
                    ->andWhere([
                        'type' => TransaksiKas::TYPE_DEBIT,
                        'kategori_transaksi_id' => $katPendapatan->id,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])->all();
                $transaksiPendapatans[] = [
                    'name' => $katPendapatan->name,
                    'total' => $trans,
                    'list_transaksi' => $list_transaksi
                ];
            }
        }
        $trans = TransaksiKas::find()
            ->where('date BETWEEN :d1 AND :d2', [
                ':d1' => $date_mulai,
                ':d2' => $date_sampai
            ])
            ->andWhere([
                'type' => TransaksiKas::TYPE_DEBIT,
                'is_withdraw' => 0,
                'is_deposit' => 0,
            ])
            ->andWhere('kategori_transaksi_id IS NULL')
            ->sum('total');
        if ($trans > 0) {
            $list_transaksi = TransaksiKas::find()
                ->where('date BETWEEN :d1 AND :d2', [
                    ':d1' => $date_mulai,
                    ':d2' => $date_sampai
                ])
                ->andWhere([
                    'type' => TransaksiKas::TYPE_DEBIT,
                    'is_withdraw' => 0,
                    'is_deposit' => 0,
                ])
                ->andWhere('kategori_transaksi_id IS NULL')
                ->all();
            $transaksiPendapatans[] = [
                'name' => 'Lain-lain',
                'total' => $trans,
                'list_transaksi' => $list_transaksi
            ];
        }

        $date1 = new DateTime($date_mulai);
        $date2 = new DateTime($date_sampai);
        $interval = $date1->diff($date2);
        $lama_hari = $interval->days;

        $label_name = '';
        $label = [];
        $data = [];


        $kategori_transaksi = KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENDAPATAN])->all();

        if ($lama_hari <= 31) {
            // chart harian

            $label_name = 'Hari';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1D'),
                $date2
            );

            $list_date = [];

            foreach ($period as $key => $value) {
                $date = $value->format('Y-m-d');
                $list_date[] = $date;
            }
            $list_date[] = $date2->format('Y-m-d');


            foreach ($kategori_transaksi as $kat) {
                /* @var $kat KategoriTransaksi */


                $d = [
                    'name' => $kat->name,
                    'data' => [],
                    'type' => 'column'
                ];

                foreach ($list_date as $date) {

                    $formatted = Yii::$app->formatter->asDate($date);
                    if (!in_array($formatted, $label)) {
                        $label[] = $formatted;
                    }

                    $d['data'][] = (float)TransaksiKas::find()
                        ->where([
                            'date' => $date,
                            'type' => TransaksiKas::TYPE_DEBIT,
                            'kategori_transaksi_id' => $kat->id,
                            'is_withdraw' => 0,
                            'is_deposit' => 0,
                        ])
                        ->sum('total');
                }

                $data[] = $d;
            }

            // Lainnya
            $d = [
                'name' => 'Lainnya',
                'data' => [],
                'type' => 'column'
            ];

            foreach ($list_date as $date) {
                $d['data'][] = (float)TransaksiKas::find()
                    ->where([
                        'date' => $date,
                        'type' => TransaksiKas::TYPE_DEBIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('kategori_transaksi_id IS NULL')
                    ->sum('total');
            }
            $data[] = $d;
        } else if ($lama_hari < 365) {
            // chart bulanan
            $months = [
                '01' => 'Jan',
                '02' => 'Feb',
                '03' => 'Mar',
                '04' => 'Apr',
                '05' => 'Mei',
                '06' => 'Jun',
                '07' => 'Jul',
                '08' => 'Agu',
                '09' => 'Sep',
                '10' => 'Okt',
                '11' => 'Nov',
                '12' => 'Des',
            ];

            $label_name = 'Bulan';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1M'),
                $date2
            );

            $list_month = [];

            foreach ($period as $key => $value) {
                $month = $value->format('m');
                $year = $value->format('Y');
                $list_month[] = ['year' => $year, 'month' => $month];
            }
            $m = $date2->format('m');
            $y = $date2->format('Y');
            if (!in_array(['year' => $y, 'month' => $m], $list_month))
                $list_month[] = ['year' => $y, 'month' => $m];


            foreach ($kategori_transaksi as $kat) {
                /* @var $kat KategoriTransaksi */


                $d = [
                    'name' => $kat->name,
                    'data' => [],
                    'type' => 'column'
                ];

                foreach ($list_month as $k) {
                    $month = $k['month'];
                    $year = $k['year'];

                    $l = $months[$month] . ' ' . $year;

                    if (!in_array($l, $label)) {
                        $label[] = $l;
                    }

                    $d['data'][] = (float)TransaksiKas::find()
                        ->where([
                            'type' => TransaksiKas::TYPE_DEBIT,
                            'kategori_transaksi_id' => $kat->id,
                            'is_withdraw' => 0,
                            'is_deposit' => 0,
                        ])
                        ->andWhere('MONTH(date) = :m AND YEAR(date) = :y', [
                            ':m' => $month,
                            ':y' => $year,
                        ])
                        ->sum('total');
                }

                $data[] = $d;
            }

            // Lainnya
            $d = [
                'name' => 'Lainnya',
                'data' => [],
                'type' => 'column'
            ];

            foreach ($list_month as $k) {
                $month = $k['month'];
                $year = $k['year'];
                $d['data'][] = (float)TransaksiKas::find()
                    ->where([
                        'type' => TransaksiKas::TYPE_DEBIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('kategori_transaksi_id IS NULL')
                    ->andWhere('MONTH(date) = :m AND YEAR(date) = :y', [
                        ':m' => $month,
                        ':y' => $year,
                    ])
                    ->sum('total');
            }
            $data[] = $d;
        } else {
            // chart tahunan

            $label_name = 'Tahun';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1Y'),
                $date2
            );

            $list_year = [];

            foreach ($period as $key => $value) {
                $year = $value->format('Y');
                $list_year[] = $year;
            }
            $y = $date2->format('Y');
            if (!in_array($y, $list_year))
                $list_year[] = $y;

            foreach ($kategori_transaksi as $kat) {
                /* @var $kat KategoriTransaksi */

                $d = [
                    'name' => $kat->name,
                    'data' => [],
                    'type' => 'column'
                ];

                foreach ($list_year as $year) {

                    if (!in_array($year, $label)) {
                        $label[] = $year;
                    }

                    $d['data'][] = (float)TransaksiKas::find()
                        ->where([
                            'type' => TransaksiKas::TYPE_DEBIT,
                            'kategori_transaksi_id' => $kat->id,
                            'is_withdraw' => 0,
                            'is_deposit' => 0,
                        ])
                        ->andWhere('YEAR(date) = :y', [
                            ':y' => $year,
                        ])
                        ->sum('total');
                }

                $data[] = $d;
            }

            // Lainnya
            $d = [
                'name' => 'Lainnya',
                'data' => [],
                'type' => 'column'
            ];

            foreach ($list_year as $year) {
                $d['data'][] = (float)TransaksiKas::find()
                    ->where([
                        'type' => TransaksiKas::TYPE_DEBIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('kategori_transaksi_id IS NULL')
                    ->andWhere('YEAR(date) = :y', [
                        ':y' => $year,
                    ])
                    ->sum('total');
            }
            $data[] = $d;
        }


        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $activeWorksheet = $spreadsheet->getActiveSheet();
            // HEADER
            $activeWorksheet->setCellValue('A1', 'No.');
            $activeWorksheet->setCellValue('B1', 'Tanggal');
            $activeWorksheet->setCellValue('C1', 'Akun');
            $activeWorksheet->setCellValue('D1', 'Tunai/Non Tunai');
            $activeWorksheet->setCellValue('E1', 'Kategori');
            $activeWorksheet->setCellValue('F1', 'Keterangan');
            $activeWorksheet->setCellValue('G1', 'Debit');
            $activeWorksheet->setCellValue('H1', 'Credit');
            $activeWorksheet->setCellValue('I1', 'Customer');
            $activeWorksheet->setCellValue('J1', 'Faktur Penjualan');
            $activeWorksheet->setCellValue('K1', 'Nilai Faktur Penjualan');
            $activeWorksheet->setCellValue('L1', 'Faktur Penjualan Payment');
            $activeWorksheet->setCellValue('M1', 'Catatan');
            // DATA
            $n = 2;
            foreach ($transaksiPendapatans as $transaksiPendapatan) {
                foreach ($transaksiPendapatan['list_transaksi'] as $transaksi) {
                    /* @var $transaksi TransaksiKas */

                    $customer = $transaksi->contact;
                    $fakturPenjualanPayment = $transaksi->fakturPenjualanPayment;

                    $catatan = '';
                    if($fakturPenjualanPayment){
                        $catatan .= ' '. $fakturPenjualanPayment->fakturPenjualan->note;
                        $catatan .= PHP_EOL.' '. $fakturPenjualanPayment->note;
                    }
                    $activeWorksheet->setCellValue('A' . $n, $transaksi->no);
                    $activeWorksheet->setCellValue('B' . $n, $transaksi->date);
                    $activeWorksheet->setCellValue('C' . $n, $transaksi->kas->name);
                    $activeWorksheet->setCellValue('D' . $n, $transaksi->kas->is_bank ? 'Non Tunai' : 'Tunai');
                    $activeWorksheet->setCellValue('E' . $n, $transaksiPendapatan['name']);
                    $activeWorksheet->setCellValue('F' . $n, $transaksi->note);
                    $activeWorksheet->setCellValue('G' . $n, $transaksi->type == TransaksiKas::TYPE_DEBIT ? $transaksi->total : '');
                    $activeWorksheet->setCellValue('H' . $n, $transaksi->type == TransaksiKas::TYPE_CREDIT ? $transaksi->total : '');
                    $activeWorksheet->setCellValue('I' . $n, $customer ? $customer->name : '');
                    $activeWorksheet->setCellValue('J' . $n, $fakturPenjualanPayment ? $fakturPenjualanPayment->fakturPenjualan->no : '');
                    $activeWorksheet->setCellValue('K' . $n, $fakturPenjualanPayment ? $fakturPenjualanPayment->fakturPenjualan->amount : '');
                    $activeWorksheet->setCellValue('L' . $n, $fakturPenjualanPayment ? $fakturPenjualanPayment->no : '');
                    $activeWorksheet->setCellValue('M' . $n, $catatan);
                    $n++;
                }
            }

            $writer = new Xlsx($spreadsheet);
            $file_path = Yii::getAlias("@app/files/laporan/" . date('YmdHis') . '-pendapatan.xlsx');
            $writer->save($file_path);


            return Yii::$app->response->sendFile($file_path, 'Laporan Pendapatan ' . date('Y-m-d') . '.xlsx');
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_pendapatan', [
                'date_mulai' => $date_mulai,
                'date_sampai' => $date_sampai,
                'pdf' => 1,
                'transaksiPendapatans' => $transaksiPendapatans,
                'data' => $data,
                'label' => $label,
                'label_name' => $label_name,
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Pendapatan'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('pendapatan', [
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'transaksiPendapatans' => $transaksiPendapatans,
            'data' => $data,
            'label' => $label,
            'label_name' => $label_name,
        ]);
    }

    public function actionPengeluaran()
    {

        $xlsx = $this->request->get('xlsx');
        $pdf = $this->request->get('pdf');
        $date_mulai = $this->request->get('date_mulai', date('Y') . '-01-01');
        $date_sampai = $this->request->get('date_sampai', date('Y-m-d'));


        $transaksiPengeluaran = [];

        foreach (
            KategoriTransaksi::find()
                ->select(['kategori_transaksi.*', '(select count(*) from kategori_transaksi c where c.parent_id = kategori_transaksi.id) as count_child'])
                ->where(['type' => KategoriTransaksi::TYPE_PENGELUARAN])
                ->having('count_child = 0')->all() as $katPendapatan
        ) {
            /* @var $katPendapatan KategoriTransaksi */
            $trans = TransaksiKas::find()
                ->where('date BETWEEN :d1 AND :d2', [
                    ':d1' => $date_mulai,
                    ':d2' => $date_sampai
                ])
                ->andWhere([
                    'type' => TransaksiKas::TYPE_CREDIT,
                    'kategori_transaksi_id' => $katPendapatan->id,
                    'is_withdraw' => 0,
                    'is_deposit' => 0,
                ])
                ->sum('total');

            if ($trans > 0) {
                $list_transaksi = TransaksiKas::find()
                    ->where('date BETWEEN :d1 AND :d2', [
                        ':d1' => $date_mulai,
                        ':d2' => $date_sampai
                    ])
                    ->andWhere([
                        'type' => TransaksiKas::TYPE_CREDIT,
                        'kategori_transaksi_id' => $katPendapatan->id,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])->all();
                $transaksiPengeluaran[] = [
                    'name' => $katPendapatan->name,
                    'id' => $katPendapatan->id,
                    'total' => $trans,
                    'list_transaksi' => $list_transaksi
                ];
            }
        }
        $trans = TransaksiKas::find()
            ->where('date BETWEEN :d1 AND :d2', [
                ':d1' => $date_mulai,
                ':d2' => $date_sampai
            ])
            ->andWhere([
                'type' => TransaksiKas::TYPE_CREDIT,
                'is_withdraw' => 0,
                'is_deposit' => 0,
            ])
            ->andWhere('kategori_transaksi_id IS NULL')
            ->sum('total');
        if ($trans > 0) {
            $list_transaksi = TransaksiKas::find()
                ->where('date BETWEEN :d1 AND :d2', [
                    ':d1' => $date_mulai,
                    ':d2' => $date_sampai
                ])
                ->andWhere([
                    'type' => TransaksiKas::TYPE_CREDIT,
                    'is_withdraw' => 0,
                    'is_deposit' => 0,
                ])
                ->andWhere('kategori_transaksi_id IS NULL')
                ->all();
            $transaksiPengeluaran[] = [
                'name' => 'Lain-lain',
                'total' => $trans,
                'list_transaksi' => $list_transaksi
            ];
        }

        $date1 = new DateTime($date_mulai);
        $date2 = new DateTime($date_sampai);
        $interval = $date1->diff($date2);
        $lama_hari = $interval->days;

        $label_name = '';
        $label = [];
        $data = [];


        $kategori_transaksi = KategoriTransaksi::find()
            ->select(['kategori_transaksi.*', '(select count(*) from kategori_transaksi c where c.parent_id = kategori_transaksi.id) as count_child'])
            ->where(['type' => KategoriTransaksi::TYPE_PENGELUARAN])
            ->having('`count_child` = 0')
            ->all();

        if ($lama_hari <= 31) {
            // chart harian

            $label_name = 'Hari';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1D'),
                $date2
            );

            $list_date = [];

            foreach ($period as $key => $value) {
                $date = $value->format('Y-m-d');
                $list_date[] = $date;
            }
            $list_date[] = $date2->format('Y-m-d');


            foreach ($kategori_transaksi as $kat) {
                /* @var $kat KategoriTransaksi */


                $d = [
                    'name' => $kat->name,
                    'data' => [],
                    'type' => 'column'
                ];

                foreach ($list_date as $date) {

                    $formatted = Yii::$app->formatter->asDate($date);
                    if (!in_array($formatted, $label)) {
                        $label[] = $formatted;
                    }

                    $d['data'][] = (float)TransaksiKas::find()
                        ->where([
                            'date' => $date,
                            'type' => TransaksiKas::TYPE_CREDIT,
                            'kategori_transaksi_id' => $kat->id,
                            'is_withdraw' => 0,
                            'is_deposit' => 0,
                        ])
                        ->sum('total');
                }

                $data[] = $d;
            }

            // Lainnya
            $d = [
                'name' => 'Lainnya',
                'data' => [],
                'type' => 'column'
            ];

            foreach ($list_date as $date) {
                $d['data'][] = (float)TransaksiKas::find()
                    ->where([
                        'date' => $date,
                        'type' => TransaksiKas::TYPE_CREDIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('kategori_transaksi_id IS NULL')
                    ->sum('total');
            }
            $data[] = $d;
        } else if ($lama_hari < 365) {
            // chart bulanan
            $months = [
                '01' => 'Jan',
                '02' => 'Feb',
                '03' => 'Mar',
                '04' => 'Apr',
                '05' => 'Mei',
                '06' => 'Jun',
                '07' => 'Jul',
                '08' => 'Agu',
                '09' => 'Sep',
                '10' => 'Okt',
                '11' => 'Nov',
                '12' => 'Des',
            ];

            $label_name = 'Bulan';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1M'),
                $date2
            );

            $list_month = [];

            foreach ($period as $key => $value) {
                $month = $value->format('m');
                $year = $value->format('Y');
                $list_month[] = ['year' => $year, 'month' => $month];
            }
            $m = $date2->format('m');
            $y = $date2->format('Y');
            if (!in_array(['year' => $y, 'month' => $m], $list_month))
                $list_month[] = ['year' => $y, 'month' => $m];


            foreach ($kategori_transaksi as $kat) {
                /* @var $kat KategoriTransaksi */


                $d = [
                    'name' => $kat->name,
                    'data' => [],
                    'type' => 'column'
                ];

                foreach ($list_month as $k) {
                    $month = $k['month'];
                    $year = $k['year'];

                    $l = $months[$month] . ' ' . $year;

                    if (!in_array($l, $label)) {
                        $label[] = $l;
                    }

                    $d['data'][] = (float)TransaksiKas::find()
                        ->where([
                            'type' => TransaksiKas::TYPE_CREDIT,
                            'kategori_transaksi_id' => $kat->id,
                            'is_withdraw' => 0,
                            'is_deposit' => 0,
                        ])
                        ->andWhere('MONTH(date) = :m AND YEAR(date) = :y', [
                            ':m' => $month,
                            ':y' => $year,
                        ])
                        ->sum('total');
                }

                $data[] = $d;
            }

            // Lainnya
            $d = [
                'name' => 'Lainnya',
                'data' => [],
                'type' => 'column'
            ];

            foreach ($list_month as $k) {
                $month = $k['month'];
                $year = $k['year'];
                $d['data'][] = (float)TransaksiKas::find()
                    ->where([
                        'type' => TransaksiKas::TYPE_CREDIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('kategori_transaksi_id IS NULL')
                    ->andWhere('MONTH(date) = :m AND YEAR(date) = :y', [
                        ':m' => $month,
                        ':y' => $year,
                    ])
                    ->sum('total');
            }
            $data[] = $d;
        } else {
            // chart tahunan

            $label_name = 'Tahun';

            $period = new DatePeriod(
                $date1,
                new DateInterval('P1Y'),
                $date2
            );

            $list_year = [];

            foreach ($period as $key => $value) {
                $year = $value->format('Y');
                $list_year[] = $year;
            }
            $y = $date2->format('Y');
            if (!in_array($y, $list_year))
                $list_year[] = $y;

            foreach ($kategori_transaksi as $kat) {
                /* @var $kat KategoriTransaksi */

                $d = [
                    'name' => $kat->name,
                    'data' => [],
                    'type' => 'column'
                ];

                foreach ($list_year as $year) {

                    if (!in_array($year, $label)) {
                        $label[] = $year;
                    }

                    $d['data'][] = (float)TransaksiKas::find()
                        ->where([
                            'type' => TransaksiKas::TYPE_CREDIT,
                            'kategori_transaksi_id' => $kat->id,
                            'is_withdraw' => 0,
                            'is_deposit' => 0,
                        ])
                        ->andWhere('YEAR(date) = :y', [
                            ':y' => $year,
                        ])
                        ->sum('total');
                }

                $data[] = $d;
            }

            // Lainnya
            $d = [
                'name' => 'Lainnya',
                'data' => [],
                'type' => 'column'
            ];

            foreach ($list_year as $year) {
                $d['data'][] = (float)TransaksiKas::find()
                    ->where([
                        'type' => TransaksiKas::TYPE_CREDIT,
                        'is_withdraw' => 0,
                        'is_deposit' => 0,
                    ])
                    ->andWhere('kategori_transaksi_id IS NULL')
                    ->andWhere('YEAR(date) = :y', [
                        ':y' => $year,
                    ])
                    ->sum('total');
            }
            $data[] = $d;
        }

        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $activeWorksheet = $spreadsheet->getActiveSheet();
            // HEADER
            $activeWorksheet->setCellValue('A1', 'No.');
            $activeWorksheet->setCellValue('B1', 'Tanggal');
            $activeWorksheet->setCellValue('C1', 'Akun');
            $activeWorksheet->setCellValue('D1', 'Tunai / Non Tunai');
            $activeWorksheet->setCellValue('E1', 'Kategori Lv 1');
            $activeWorksheet->setCellValue('F1', 'Kategori Lv 2');
            $activeWorksheet->setCellValue('G1', 'Kategori Lv 3');
            $activeWorksheet->setCellValue('H1', 'Kategori Lv 4');
            $activeWorksheet->setCellValue('I1', 'Keterangan');
            $activeWorksheet->setCellValue('J1', 'Debit');
            $activeWorksheet->setCellValue('K1', 'Credit');
            $activeWorksheet->setCellValue('L1', 'Supplier');
            $activeWorksheet->setCellValue('M1', 'Faktur Pembelian');
            $activeWorksheet->setCellValue('N1', 'Nilai Faktur Pembelian');
            $activeWorksheet->setCellValue('O1', 'Faktur Pembelian Payment');
            $activeWorksheet->setCellValue('P1', 'Catatan');
            // DATA
            $n = 2;
            foreach ($transaksiPengeluaran as $tp) {
                $kategori_transaksi = null;
                if ($tp['id']) {
                    $kategori_transaksi = KategoriTransaksi::findOne($tp['id']);
                }
                $kat_1 = '';
                $kat_2 = '';
                $kat_3 = '';
                $kat_4 = '';

                if (!$kategori_transaksi) {
                    $kat_1 = $tp['name'];
                } else {
                    if ($kategori_transaksi->isLevel4()) {
                        $kat_4 = $kategori_transaksi->name;
                        $kat_3 = $kategori_transaksi->parent->name;
                        $kat_2 = $kategori_transaksi->parent->parent->name;
                        $kat_1 = $kategori_transaksi->parent->parent->parent->name;
                    }
                    if ($kategori_transaksi->isLevel3()) {
                        $kat_3 = $kategori_transaksi->name;
                        $kat_2 = $kategori_transaksi->parent->name;
                        $kat_1 = $kategori_transaksi->parent->parent->name;
                    }

                    if ($kategori_transaksi->isLevel2()) {
                        $kat_2 = $kategori_transaksi->name;
                        $kat_1 = $kategori_transaksi->parent->name;
                    }

                    if ($kategori_transaksi->isLevel1()) {
                        $kat_1 = $kategori_transaksi->name;
                    }
                }
                foreach ($tp['list_transaksi'] as $transaksi) {
                    /* @var $transaksi TransaksiKas */


                    $supplier = $transaksi->contact;
                    $fakturPembelianPayment = $transaksi->fakturPembelianPayment;

                    $catatan = '';
                    if($fakturPembelianPayment){
                        $catatan .= ' '. $fakturPembelianPayment->fakturPembelian->note;
                        $catatan .= PHP_EOL.' '. $fakturPembelianPayment->note;
                    }

                    $activeWorksheet->setCellValue('A' . $n, $transaksi->no);
                    $activeWorksheet->setCellValue('B' . $n, $transaksi->date);
                    $activeWorksheet->setCellValue('C' . $n, $transaksi->kas->name);
                    $activeWorksheet->setCellValue('D' . $n, $transaksi->kas->is_bank ? 'Non Tunai' : 'Tunai');
                    $activeWorksheet->setCellValue('E' . $n, $kat_1);
                    $activeWorksheet->setCellValue('F' . $n, $kat_2);
                    $activeWorksheet->setCellValue('G' . $n, $kat_3);
                    $activeWorksheet->setCellValue('H' . $n, $kat_4);
                    $activeWorksheet->setCellValue('I' . $n, $transaksi->note);
                    $activeWorksheet->setCellValue('J' . $n, $transaksi->type == TransaksiKas::TYPE_DEBIT ? $transaksi->total : '');
                    $activeWorksheet->setCellValue('K' . $n, $transaksi->type == TransaksiKas::TYPE_CREDIT ? $transaksi->total : '');
                    $activeWorksheet->setCellValue('L' . $n, $supplier ? $supplier->name : '');
                    $activeWorksheet->setCellValue('M' . $n, $fakturPembelianPayment ? $fakturPembelianPayment->fakturPembelian->no : '');
                    $activeWorksheet->setCellValue('N' . $n, $fakturPembelianPayment ? $fakturPembelianPayment->fakturPembelian->amount : '');
                    $activeWorksheet->setCellValue('O' . $n, $fakturPembelianPayment ? $fakturPembelianPayment->no : '');
                    $activeWorksheet->setCellValue('P' . $n, $catatan);
                    $n++;
                }
            }

            $writer = new Xlsx($spreadsheet);
            $file_path = Yii::getAlias("@app/files/laporan/" . date('YmdHis') . '-pengeluaran.xlsx');
            $writer->save($file_path);


            return Yii::$app->response->sendFile($file_path, 'Laporan Pengeluaran ' . date('Y-m-d') . '.xlsx');
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_pengeluaran', [
                'date_mulai' => $date_mulai,
                'date_sampai' => $date_sampai,
                'pdf' => 1,
                'transaksiPengeluaran' => $transaksiPengeluaran,
                'data' => $data,
                'label' => $label,
                'label_name' => $label_name,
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Pengeluaran'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('pengeluaran', [
            'date_mulai' => $date_mulai,
            'date_sampai' => $date_sampai,
            'transaksiPengeluaran' => $transaksiPengeluaran,
            'data' => $data,
            'label' => $label,
            'label_name' => $label_name,
        ]);
    }


    public function actionHutang()
    {
        $pdf = $this->request->get('pdf');

        $date = $this->request->get('date', date('Y-m-d'));
        $date = date('Y-m-d', strtotime($date));
        $supplier_id = $this->request->get('supplier_id');
        $company_id = $this->request->get('company_id');

        $query = FakturPembelian::find()
            ->select([
                'faktur_pembelian.*',
                '(SELECT SUM(amount) FROM faktur_pembelian_payment WHERE faktur_pembelian_id = faktur_pembelian.id AND date <= "' . $date . '") AS current_amount_paid'
            ])
            ->leftJoin('contact', 'contact_id = contact.id')
            ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
            ->andWhere('due_date <= :date', [
                'date' => $date
            ]);
        $query2 = FakturPembelian::find()
            ->select([
                'faktur_pembelian.*',
                '(SELECT SUM(amount) FROM faktur_pembelian_payment WHERE faktur_pembelian_id = faktur_pembelian.id AND date <= "' . $date . '") AS current_amount_paid'
            ])
            ->leftJoin('contact', 'contact_id = contact.id')
            ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
            ->andWhere('due_date > :date', [
                'date' => $date
            ]);;

        if ($supplier_id) {
            $query->andWhere(['contact_id' => $supplier_id]);
            $query2->andWhere(['contact_id' => $supplier_id]);
        }

        if($company_id){
            $query->andWhere(['contact.company' => $company_id]);
            $query2->andWhere(['contact.company' => $company_id]);
        }
        $fakturPembelianJatuhTempo = $query->all();
        $fakturPembelian = $query2->all();

        $supplier = null;
        if ($supplier_id) {
            $supplier = Contact::find()
                ->where(['id' => $supplier_id, 'type' => Contact::TYPE_VENDOR])
                ->one();
        }


        $xlsx = $this->request->get('xlsx');
        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // if ($supplier) {
            // header
            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'NO. FAKTUR');
            $sheet->setCellValue('C1', 'NO. FAKTUR PAJAK');
            $sheet->setCellValue('D1', 'STATUS PEMBAYARAN');
            $sheet->setCellValue('E1', 'DATE');
            $sheet->setCellValue('F1', 'DUE DATE');
            $sheet->setCellValue('G1', 'UMUR KETERLAMBATAN');
            $sheet->setCellValue('H1', 'COMPANY');
            $sheet->setCellValue('I1', 'CONTACT');
            $sheet->setCellValue('J1', 'NPWP');
            $sheet->setCellValue('K1', 'TOTAL');
            $sheet->setCellValue('L1', 'ONGKIR');
            $sheet->setCellValue('M1', 'TERBAYAR');
            $sheet->setCellValue('N1', 'BELUM TERBAYAR');

            $total = 0;
            $total_paid = 0;
            $total_unpaid = 0;
            $total_ongkir = 0;

            $sheet->setCellValue('A2', 'Faktur Pembelian Jatuh Tempo');

            $row = 3;
            foreach ($fakturPembelianJatuhTempo as $n => $pembelian) {
                /* @var $pembelian FakturPembelian */
                $total += $pembelian->amount - $pembelian->ongkir;

                $curr_paid_query = Yii::$app->db->createCommand('SELECT SUM(amount)  AS current_amount_paid FROM faktur_pembelian_payment WHERE faktur_pembelian_id = '.$pembelian->id.' AND date <= "' . $date . '"')
                    ->queryOne();
                $curr_paid = $curr_paid_query['current_amount_paid'];

                $total_paid += $curr_paid;
                $total_ongkir += $pembelian->ongkir;
                $total_unpaid += $pembelian->amount - $curr_paid;


                $c = \Carbon\Carbon::parse($pembelian->due_date);
                if ($c->lessThan(\Carbon\Carbon::now())) {
                    $keterlambatan = number_format($c->diffInDays(\Carbon\Carbon::now()), 0) . ' Hari';
                } else {
                    $keterlambatan = '0 Hari';
                }

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $pembelian->no);
                $sheet->setCellValue('C' . $row, $pembelian->no_faktur_pajak);
                $sheet->setCellValue('D' . $row, $pembelian->getStatusPaymentString());
                $sheet->setCellValue('E' . $row, $pembelian->date);
                $sheet->setCellValue('F' . $row, $pembelian->due_date);
                $sheet->setCellValue('G' . $row, $keterlambatan);
                $sheet->setCellValue('H' . $row, $pembelian->contact?->company);
                $sheet->setCellValue('I' . $row, $pembelian->contact?->name);
                $sheet->setCellValue('J' . $row, $pembelian->contact?->npwp);
                $sheet->setCellValue('K' . $row, $pembelian->amount - $pembelian->ongkir);
                $sheet->setCellValue('L' . $row, $pembelian->ongkir);
                $sheet->setCellValue('M' . $row, $curr_paid);
                $sheet->setCellValue('N' . $row, $pembelian->amount - $curr_paid);
                $row++;
            }

            $sheet->setCellValue('A' . $row, 'Faktur Pembelian');
            $row++;


            foreach ($fakturPembelian as $n => $pembelian) {
                /* @var $pembelian FakturPembelian */
                $total += $pembelian->amount - $pembelian->ongkir;


                $curr_paid_query = Yii::$app->db->createCommand('SELECT SUM(amount) AS current_amount_paid FROM faktur_pembelian_payment WHERE faktur_pembelian_id = '.$pembelian->id.' AND date <= "' . $date . '"')
                    ->queryOne();
                $curr_paid = $curr_paid_query['current_amount_paid'];



                $total_paid += $curr_paid;
                $total_unpaid += $pembelian->amount - $curr_paid;
                $total_ongkir += $pembelian->ongkir;


                $c = \Carbon\Carbon::parse($pembelian->due_date);
                if ($c->lessThan(\Carbon\Carbon::now())) {
                    $keterlambatan = number_format($c->diffInDays(\Carbon\Carbon::now()), 0) . ' Hari';
                } else {
                    $keterlambatan = '0 Hari';
                }

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $pembelian->no);
                $sheet->setCellValue('C' . $row, $pembelian->no_faktur_pajak);
                $sheet->setCellValue('D' . $row, $pembelian->getStatusPaymentString());
                $sheet->setCellValue('E' . $row, $pembelian->date);
                $sheet->setCellValue('F' . $row, $pembelian->due_date);
                $sheet->setCellValue('G' . $row, $keterlambatan);
                $sheet->setCellValue('H' . $row, $pembelian->contact?->company);
                $sheet->setCellValue('I' . $row, $pembelian->contact?->name);
                $sheet->setCellValue('J' . $row, $pembelian->contact?->npwp);
                $sheet->setCellValue('K' . $row, $pembelian->amount - $pembelian->ongkir);
                $sheet->setCellValue('L' . $row, $pembelian->ongkir);
                $sheet->setCellValue('M' . $row, $curr_paid);
                $sheet->setCellValue('N' . $row, $pembelian->amount - $curr_paid);
                $row++;
            }
            $sheet->setCellValue('K' . $row, $total);
            $sheet->setCellValue('L' . $row, $total_ongkir);
            $sheet->setCellValue('M' . $row, $total_paid);
            $sheet->setCellValue('N' . $row, $total_unpaid);


            if (!$supplier) {
                $sheet = $spreadsheet->createSheet();
                $sheet->setTitle('Supplier');

                // header
                $sheet->setCellValue('A1', 'No.');
                $sheet->setCellValue('B1', 'Supplier');
                $sheet->setCellValue('C1', 'NPWP');
                $sheet->setCellValue('D1', 'Phone');
                $sheet->setCellValue('E1', 'Email');
                $sheet->setCellValue('F1', 'Hutang');
                $sheet->setCellValue('G1', 'Terbayar');
                $sheet->setCellValue('H1', 'Sisa');

                // content
                $row = 2;

                $total = 0;
                $total_terbayar = 0;
                $total_sisa = 0;
                foreach (Contact::find()->where(['type' => Contact::TYPE_VENDOR])->all() as $n => $supp) {
                    /* @var $supplier Contact */
                    $hutang = FakturPembelian::find()->where(['contact_id' => $supp->id])
                        ->select([
                            'faktur_pembelian.*',
                            '(SELECT SUM(amount) FROM faktur_pembelian_payment WHERE faktur_pembelian_id = faktur_pembelian.id AND date <= "' . $date . '") AS current_amount_paid'
                        ])
                        ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
                        ->andWhere('date <= :date', ['date' => $date])
                        ->sum('amount+ongkir');

                    $paid = FakturPembelian::find()->where(['contact_id' => $supp->id])
                        ->select([
                            'faktur_pembelian.*',
                            '(SELECT SUM(amount) FROM faktur_pembelian_payment WHERE faktur_pembelian_id = faktur_pembelian.id AND date <= "' . $date . '") AS current_amount_paid'
                        ])
                        ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
                        ->andWhere('date <= :date', ['date' => $date])
                        ->sum('current_amount_paid');
                    // $paid = FakturPembelian::find()->where(['contact_id' => $supplier->id])
                    //     ->andWhere(['!=', 'status_payment', FakturPembelian::STATUS_PAYMENT_PAID])
                    //     ->sum('amount_paid');

                    // $paid = FakturPembelianPayment::find()->where(['contact_id' => $supplier->id])
                    //     ->where('date <= :date', ['date' => $date])
                    //     ->sum('amount');
                    $sisa = $hutang - $paid;

                    $total += $hutang;
                    $total_terbayar += $paid;
                    $total_sisa += $sisa;

                    $sheet->setCellValue('A' . $row, $n + 1);
                    $sheet->setCellValue('B' . $row, $supp->name);
                    $sheet->setCellValue('C' . $row, $supp->npwp);
                    $sheet->setCellValue('D' . $row, $supp->phone);
                    $sheet->setCellValue('E' . $row, $supp->email);
                    $sheet->setCellValue('F' . $row, $hutang);
                    $sheet->setCellValue('G' . $row, $paid);
                    $sheet->setCellValue('H' . $row, $sisa);

                    $row++;
                }
                $sheet->setCellValue('F' . $row, $total);
                $sheet->setCellValue('G' . $row, $total_terbayar);
                $sheet->setCellValue('H' . $row, $total_sisa);
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-hutang-' . ($supplier ? ' - ' . $supplier->name : ' All') . '.xlsx"');
            $writer->save('php://output');
            exit();
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_hutang', [
                'supplier_id' => $supplier_id,
                'company_id' => $company_id,
                'date' => $date,
                'fakturPembelianJatuhTempo' => $fakturPembelianJatuhTempo,
                'fakturPembelian' => $fakturPembelian,
                'pdf' => 1,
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Hutang'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('hutang', [
            'supplier_id' => $supplier_id,
            'company_id' => $company_id,
            'date' => $date,
            'fakturPembelianJatuhTempo' => $fakturPembelianJatuhTempo,
            'fakturPembelian' => $fakturPembelian,
        ]);
    }


    public function actionPiutang()
    {
        $pdf = $this->request->get('pdf');

        $customer_id = $this->request->get('customer_id');
        $date = $this->request->get('date', date('Y-m-d'));
        $date = date('Y-m-d', strtotime($date));

        $company_id = $this->request->get('company_id');

        // $query = FakturPenjualan::find()
        //     ->where(
        //         [
        //             'OR',
        //             ['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID],
        //             'status_payment IS NULL'
        //         ]
        //     )
        //     ->andWhere('due_date <= NOW()');

        // $query2 = FakturPenjualan::find()
        //     ->where(
        //         [
        //             'OR',
        //             ['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID],
        //             'status_payment IS NULL'
        //         ]
        //     )
        //     ->andWhere('due_date > NOW()');

        $query = FakturPenjualan::find()
            ->select([
                'faktur_penjualan.*',
                '(SELECT SUM(amount) FROM faktur_penjualan_payment WHERE faktur_penjualan_id = faktur_penjualan.id AND date <= "' . $date . '") AS current_amount_paid'
            ])
            ->leftJoin('contact', 'contact_id = contact.id')
            ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
            ->andWhere('due_date <= :date', [
                'date' => $date
            ]);
        $query2 = FakturPenjualan::find()
            ->select([
                'faktur_penjualan.*',
                '(SELECT SUM(amount) FROM faktur_penjualan_payment WHERE faktur_penjualan_id = faktur_penjualan.id AND date <= "' . $date . '") AS current_amount_paid'
            ])
            ->leftJoin('contact', 'contact_id = contact.id')
            ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
            ->andWhere('due_date > :date', [
                'date' => $date
            ]);;

        if ($customer_id) {
            $query->andWhere(['contact_id' => $customer_id]);
            $query2->andWhere(['contact_id' => $customer_id]);
        }
        if($company_id){
            $query->andWhere(['contact.company' => $company_id]);
            $query2->andWhere(['contact.company' => $company_id]);
        }
        $fakturPenjualanJatuhTempo = $query->all();
        $fakturPenjualan = $query2->all();


        $customer = null;
        if ($customer_id) {
            $customer = Contact::find()
                ->where(['id' => $customer_id, 'type' => Contact::TYPE_CUSTOMER])
                ->one();
        }


        $xlsx = $this->request->get('xlsx');
        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();


            // header
            $sheet->setCellValue('A1', 'No.');
            $sheet->setCellValue('B1', 'NO. FAKTUR');
            $sheet->setCellValue('C1', 'NO. FAKTUR PAJAK');
            $sheet->setCellValue('D1', 'STATUS PEMBAYARAN');
            $sheet->setCellValue('E1', 'DATE');
            $sheet->setCellValue('F1', 'DUE DATE');
            $sheet->setCellValue('G1', 'UMUR KETERLAMBATAN');
            $sheet->setCellValue('H1', 'COMPANY');
            $sheet->setCellValue('I1', 'CONTACT');
            $sheet->setCellValue('J1', 'NPWP');
            $sheet->setCellValue('K1', 'TOTAL');
            $sheet->setCellValue('L1', 'ONGKIR');
            $sheet->setCellValue('M1', 'TERBAYAR');
            $sheet->setCellValue('N1', 'BELUM TERBAYAR');

            $total = 0;
            $total_paid = 0;
            $total_unpaid = 0;
            $total_ongkir = 0;

            $sheet->setCellValue('A2', 'Faktur Penjualan Jatuh Tempo');

            $row = 3;
            foreach ($fakturPenjualanJatuhTempo as $n => $penjualan) {
                /* @var $penjualan FakturPenjualan */
                $total += $penjualan->amount;
                $total_ongkir += $penjualan->biaya_lainnya;

                $curr_paid_query = Yii::$app->db->createCommand('SELECT SUM(amount) as current_amount_paid FROM faktur_penjualan_payment WHERE faktur_penjualan_id = '.$penjualan->id.' AND date <= "' . $date . '"')
                    ->queryOne();
                $curr_paid = $curr_paid_query['current_amount_paid'];

                $total_paid += $curr_paid;
                $total_unpaid += $penjualan->amount + $penjualan->biaya_lainnya - $curr_paid;

                $c = \Carbon\Carbon::parse($penjualan->due_date);
                if ($c->lessThan(\Carbon\Carbon::now())) {
                    $keterlambatan = number_format($c->diffInDays(\Carbon\Carbon::now()), 0) . ' Hari';
                } else {
                    $keterlambatan = '0 Hari';
                }

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $penjualan->no);
                $sheet->setCellValue('C' . $row, $penjualan->no_faktur_pajak);
                $sheet->setCellValue('D' . $row, $penjualan->getStatusPaymentString());
                $sheet->setCellValue('E' . $row, $penjualan->date);
                $sheet->setCellValue('F' . $row, $penjualan->due_date);
                $sheet->setCellValue('G' . $row, $keterlambatan);
                $sheet->setCellValue('H' . $row, $penjualan->contact?->company);
                $sheet->setCellValue('I' . $row, $penjualan->contact?->name);
                $sheet->setCellValue('J' . $row, $penjualan->contact?->npwp);
                $sheet->setCellValue('K' . $row, $penjualan->amount);
                $sheet->setCellValue('L' . $row, $penjualan->biaya_lainnya);
                $sheet->setCellValue('M' . $row, $curr_paid);
                $sheet->setCellValue('N' . $row, $penjualan->amount + $penjualan->biaya_lainnya - $curr_paid);
                $row++;
            }

            $sheet->setCellValue('A' . $row, 'Faktur Penjualan');
            $row++;


            foreach ($fakturPenjualan as $n => $penjualan) {
                /* @var $penjualan FakturPenjualan */
                $total += $penjualan->amount;
                $curr_paid_query = Yii::$app->db->createCommand('SELECT SUM(amount)  as current_amount_paid FROM faktur_penjualan_payment WHERE faktur_penjualan_id = '.$penjualan->id.' AND date <= "' . $date . '"')
                    ->queryOne();
                $curr_paid = $curr_paid_query['current_amount_paid'];
                $total_paid += $curr_paid;
                $total_ongkir += $penjualan->biaya_lainnya;
                $total_unpaid += $penjualan->amount + $penjualan->biaya_lainnya - $curr_paid;

                $c = \Carbon\Carbon::parse($penjualan->due_date);
                if ($c->lessThan(\Carbon\Carbon::now())) {
                    $keterlambatan = number_format($c->diffInDays(\Carbon\Carbon::now()), 0) . ' Hari';
                } else {
                    $keterlambatan = '0 Hari';
                }

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $penjualan->no);
                $sheet->setCellValue('C' . $row, $penjualan->no_faktur_pajak);
                $sheet->setCellValue('D' . $row, $penjualan->getStatusPaymentString());
                $sheet->setCellValue('E' . $row, $penjualan->date);
                $sheet->setCellValue('F' . $row, $penjualan->due_date);
                $sheet->setCellValue('G' . $row, $keterlambatan);
                $sheet->setCellValue('H' . $row, $penjualan->contact?->company);
                $sheet->setCellValue('I' . $row, $penjualan->contact?->name);
                $sheet->setCellValue('J' . $row, $penjualan->contact?->npwp);
                $sheet->setCellValue('K' . $row, $penjualan->amount);
                $sheet->setCellValue('L' . $row, $penjualan->biaya_lainnya);
                $sheet->setCellValue('M' . $row, $curr_paid);
                $sheet->setCellValue('N' . $row, $penjualan->amount - $curr_paid);
                $row++;
            }
            $sheet->setCellValue('K' . $row, $total);
            $sheet->setCellValue('L' . $row, $total_ongkir);
            $sheet->setCellValue('M' . $row, $total_paid);
            $sheet->setCellValue('N' . $row, $total_unpaid);


            if (!$customer) {

                // create new sheet
                $sheet = $spreadsheet->createSheet();
                $sheet->setTitle('Customer');

                // header
                $sheet->setCellValue('A1', 'No.');
                $sheet->setCellValue('B1', 'Customer');
                $sheet->setCellValue('C1', 'NPWP');
                $sheet->setCellValue('D1', 'Phone');
                $sheet->setCellValue('E1', 'Email');
                $sheet->setCellValue('F1', 'Piutang');
                $sheet->setCellValue('G1', 'Terbayar');
                $sheet->setCellValue('H1', 'Sisa');

                // content
                $row = 2;

                $total = 0;
                $total_terbayar = 0;
                $total_sisa = 0;
                foreach (Contact::find()->where(['type' => Contact::TYPE_CUSTOMER])->all() as $n => $cust) {
                    /* @var $customer Contact */
                    // $piutang = FakturPenjualan::find()->where(['contact_id' => $customer->id])
                    //     ->andWhere(
                    //         [
                    //             'OR',
                    //             ['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID],
                    //             'status_payment IS NULL'
                    //         ]
                    //     )
                    //     ->sum('amount');
                    // $paid = FakturPenjualan::find()->where(['contact_id' => $customer->id])
                    //     ->andWhere(
                    //         [
                    //             'OR',
                    //             ['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID],
                    //             'status_payment IS NULL'
                    //         ]
                    //     )
                    //     ->sum('amount_paid');

                    $piutang = FakturPenjualan::find()->where(['contact_id' => $cust->id])
                        ->select([
                            'faktur_penjualan.*',
                            '(SELECT SUM(amount) FROM faktur_penjualan_payment WHERE faktur_penjualan_id = faktur_penjualan.id AND date <= "' . $date . '") AS current_amount_paid'
                        ])
                        ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
                        ->andWhere('date <= :date', ['date' => $date])
                        ->sum('amount');

                    $paid = FakturPenjualan::find()->where(['contact_id' => $cust->id])
                        ->select([
                            'faktur_penjualan.*',
                            '(SELECT SUM(amount) FROM faktur_penjualan_payment WHERE faktur_penjualan_id = faktur_penjualan.id AND date <= "' . $date . '") AS current_amount_paid'
                        ])
                        ->having('current_amount_paid < amount OR current_amount_paid IS NULL')
                        ->andWhere('date <= :date', ['date' => $date])
                        ->sum('current_amount_paid');

                    $sisa = $piutang - $paid;
                    $total += $piutang;
                    $total_terbayar += $paid;
                    $total_sisa += $sisa;

                    $sheet->setCellValue('A' . $row, $n + 1);
                    $sheet->setCellValue('B' . $row, $cust->name);
                    $sheet->setCellValue('C' . $row, $cust->npwp);
                    $sheet->setCellValue('D' . $row, $cust->phone);
                    $sheet->setCellValue('E' . $row, $cust->email);
                    $sheet->setCellValue('F' . $row, $piutang);
                    $sheet->setCellValue('G' . $row, $paid);
                    $sheet->setCellValue('H' . $row, $sisa);

                    $row++;
                }
                $sheet->setCellValue('F' . $row, $total);
                $sheet->setCellValue('G' . $row, $total_terbayar);
                $sheet->setCellValue('H' . $row, $total_sisa);
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-piutang-' . ($customer ? ' - ' . $customer->name : 'All') . '.xlsx"');
            $writer->save('php://output');
            exit();
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_piutang', [
                'customer_id' => $customer_id,
                'company_id' => $company_id,
                'date' => $date,
                'fakturPenjualanJatuhTempo' => $fakturPenjualanJatuhTempo,
                'fakturPenjualan' => $fakturPenjualan,
                'pdf' => 1,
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Piutang'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('piutang', [
            'customer_id' => $customer_id,
            'company_id' => $company_id,
            'date' => $date,
            'fakturPenjualanJatuhTempo' => $fakturPenjualanJatuhTempo,
            'fakturPenjualan' => $fakturPenjualan,
        ]);
    }

    public function actionCustomer()
    {
        $pdf = $this->request->get('pdf');

        $customer_id = $this->request->get('customer_id');
        $customer = Contact::findOne(['id' => $customer_id, 'type' => Contact::TYPE_CUSTOMER]);

        $fakturPenjualan = $customer ? FakturPenjualan::find()->andWhere(['contact_id' => $customer_id])->all() : [];
        $fakturPenjualanPayment = $customer ? FakturPenjualanPayment::find()->andWhere(['contact_id' => $customer_id])->all() : [];
        $suratJalan = $customer ? SuratJalan::find()->andWhere(['contact_id' => $customer_id])->all() : [];
        $customerRetur = $customer ? CustomerRetur::find()->andWhere(['contact_id' => $customer_id])->all() : [];

        $xlsx = $this->request->get("xlsx");
        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // content

            $sheet->setCellValue('A1', "Customer");
            $sheet->setCellValue('B1', $customer->name);
            $sheet->setCellValue('A3', "Daftar Faktur Penjualan");
            $row = 4;

            // header
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Faktur Penjualan');
            $sheet->setCellValue('C' . $row, 'Due date');
            $sheet->setCellValue('D' . $row, 'Contact');
            $sheet->setCellValue('E' . $row, 'Total');
            $sheet->setCellValue('F' . $row, 'Terbayar');
            $sheet->setCellValue('G' . $row, 'Belum Terbayar');
            $row++;

            $total = 0;
            $total_paid = 0;
            $total_unpaid = 0;
            foreach ($fakturPenjualan as $n => $penjualan) {
                /* @var $penjualan FakturPenjualan */
                $total += $penjualan->amount;
                $total_paid += $penjualan->amount_paid;
                $total_unpaid += $penjualan->amount - $penjualan->amount_paid;

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $penjualan->no);
                $sheet->setCellValue('C' . $row, $penjualan->due_date);
                $sheet->setCellValue('D' . $row, $penjualan->contact?->name);
                $sheet->setCellValue('E' . $row, $penjualan->amount);
                $sheet->setCellValue('F' . $row, $penjualan->amount_paid);
                $sheet->setCellValue('G' . $row, $penjualan->amount);

                $row++;
            }
            $sheet->setCellValue('E' . $row, $total);
            $sheet->setCellValue('F' . $row, $total_paid);
            $sheet->setCellValue('G' . $row, $total_unpaid);


            $row += 4;

            $sheet->setCellValue('A' . $row, "Daftar Faktur Penjualan Payment");
            $row++;
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Faktur Penjualan');
            $sheet->setCellValue('C' . $row, 'Date Payment');
            $sheet->setCellValue('D' . $row, 'Method');
            $sheet->setCellValue('E' . $row, 'Note');
            $sheet->setCellValue('F' . $row, 'Total');
            $row++;


            $total = 0;
            foreach ($fakturPenjualanPayment as $n => $payment) {
                /* @var $payment FakturPenjualanPayment */
                $total += $payment->amount;

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $payment->no);
                $sheet->setCellValue('C' . $row, $payment->date);
                $sheet->setCellValue('D' . $row, $payment->getMethodString());
                $sheet->setCellValue('E' . $row, $payment->note);
                $sheet->setCellValue('F' . $row, $payment->amount);

                $row++;
            }
            $sheet->setCellValue('E' . $row, $total);

            $row += 4;

            $sheet->setCellValue('A' . $row, "Daftar Surat Jalan");
            $row++;
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Faktur Penjualan');
            $sheet->setCellValue('C' . $row, 'Date');
            $sheet->setCellValue('D' . $row, 'Pengirim');
            $sheet->setCellValue('E' . $row, 'Method');
            $sheet->setCellValue('F' . $row, 'Diterima Oleh');
            $sheet->setCellValue('G' . $row, 'Note');
            $sheet->setCellValue('H' . $row, 'Status');
            $row++;


            foreach ($suratJalan as $n => $sj) {
                /* @var $sj SuratJalan */

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $sj->no);
                $sheet->setCellValue('C' . $row, $sj->fakturPenjualan->no);
                $sheet->setCellValue('D' . $row, $sj->date);
                $sheet->setCellValue('E' . $row, $sj->nama_pengirim);
                $sheet->setCellValue('F' . $row, $sj->nama_penerima);
                $sheet->setCellValue('G' . $row, $sj->note);
                $sheet->setCellValue('H' . $row, $sj->getStatusString());

                $row++;
            }


            $row += 4;

            $sheet->setCellValue('A' . $row, "Daftar Customer Retur");
            $row++;
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Faktur Penjualan');
            $sheet->setCellValue('C' . $row, 'Date');
            $sheet->setCellValue('D' . $row, 'Status');
            $sheet->setCellValue('E' . $row, 'Nilai Retur');
            $sheet->setCellValue('F' . $row, 'Ganti Produk');
            $sheet->setCellValue('G' . $row, 'Ganti Tunai');
            $row++;


            $total_retur = 0;
            $total_ganti_product = 0;
            $total_ganti_cash = 0;

            foreach ($customerRetur as $n => $cr) {
                /* @var $cr CustomerRetur */
                $total_retur += $cr->retur_amount;
                $total_ganti_cash += $cr->ganti_amount_cash;
                $total_ganti_product += $cr->ganti_amount_product;

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $sj->fakturPenjualan->no);
                $sheet->setCellValue('C' . $row, $sj->date);
                $sheet->setCellValue('D' . $row, $sj->getStatuString());
                $sheet->setCellValue('E' . $row, $sj->retur_amount);
                $sheet->setCellValue('F' . $row, $sj->ganti_amount_product);
                $sheet->setCellValue('G' . $row, $sj->ganti_amount_cash);

                $row++;
            }
            $sheet->setCellValue('E' . $row, $total_retur);
            $sheet->setCellValue('F' . $row, $total_ganti_cash);
            $sheet->setCellValue('G' . $row, $total_ganti_product);

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-customer.xlsx"');
            $writer->save('php://output');
            exit();
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_customer', [
                'customer' => $customer,
                'customer_id' => $customer_id,
                'fakturPenjualan' => $fakturPenjualan,
                'fakturPenjualanPayment' => $fakturPenjualanPayment,
                'suratJalan' => $suratJalan,
                'customerRetur' => $customerRetur,
                'pdf' => 1,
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Customer'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);
            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('customer', [
            'customer' => $customer,
            'customer_id' => $customer_id,
            'fakturPenjualan' => $fakturPenjualan,
            'fakturPenjualanPayment' => $fakturPenjualanPayment,
            'suratJalan' => $suratJalan,
            'customerRetur' => $customerRetur,
        ]);
    }

    public function actionSupplier()
    {
        $pdf = $this->request->get('pdf');

        $supplier_id = $this->request->get('supplier_id');
        $supplier = Contact::findOne(['id' => $supplier_id, 'type' => Contact::TYPE_VENDOR]);

        $purchaseOrder = $supplier ? PurchaseOrder::find()->andWhere(['contact_id' => $supplier_id])->all() : [];
        $fakturPembelian = $supplier ? FakturPembelian::find()->andWhere(['contact_id' => $supplier_id])->all() : [];
        $fakturPembelianPayment = $supplier ? FakturPembelianPayment::find()->andWhere(['contact_id' => $supplier_id])->all() : [];
        $penerimaanBarang = $supplier ? PenerimaanBarang::find()->andWhere(['contact_id' => $supplier_id])->all() : [];
        $supplierRetur = $supplier ? SupplierRetur::find()->andWhere(['contact_id' => $supplier_id])->all() : [];


        $xlsx = $this->request->get("xlsx");
        if ($xlsx) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // content

            $sheet->setCellValue('A1', "Supplier");
            $sheet->setCellValue('B1', $supplier->name);
            $sheet->setCellValue('A3', "Daftar Purchase Order");
            $row = 4;

            // header
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Purchase Order');
            $sheet->setCellValue('C' . $row, 'Date');
            $sheet->setCellValue('D' . $row, 'Contact');
            $sheet->setCellValue('E' . $row, 'Total');
            $row++;

            $total = 0;
            foreach ($purchaseOrder as $n => $purchase) {
                /* @var $purchase FakturPembelian */
                $total += $purchase->total;

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $purchase->no);
                $sheet->setCellValue('C' . $row, $purchase->date);
                $sheet->setCellValue('D' . $row, $purchase->contact->name);
                $sheet->setCellValue('E' . $row, $purchase->total);

                $row++;
            }
            $sheet->setCellValue('E' . $row, $total);


            $row += 4;

            $sheet->setCellValue('A' . $row, "Daftar Faktur Pembelian");
            $row++;
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Faktur Pembelian');
            $sheet->setCellValue('C' . $row, 'Due Date');
            $sheet->setCellValue('C' . $row, 'Contat');
            $sheet->setCellValue('D' . $row, 'Total');
            $sheet->setCellValue('E' . $row, 'Terbayar');
            $sheet->setCellValue('F' . $row, 'Belum Terbayar');
            $row++;


            $total = 0;
            $total_paid = 0;
            $total_unpaid = 0;
            foreach ($fakturPembelian as $n => $pembelian) {
                /* @var $pembelian FakturPembelian */
                $total += $pembelian->amount;
                $total_paid += $pembelian->amount_paid;
                $total_unpaid += $pembelian->amount - $pembelian->amount_paid;

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $pembelian->no);
                $sheet->setCellValue('C' . $row, $pembelian->due_date);
                $sheet->setCellValue('D' . $row, $pembelian->contact->name);
                $sheet->setCellValue('E' . $row, $pembelian->amount);
                $sheet->setCellValue('F' . $row, $pembelian->amount_paid);
                $sheet->setCellValue('G' . $row, $pembelian->amount - $pembelian->amount_paid);

                $row++;
            }
            $sheet->setCellValue('E' . $row, $total);
            $sheet->setCellValue('F' . $row, $total_paid);
            $sheet->setCellValue('G' . $row, $total_unpaid);

            $row += 4;

            $sheet->setCellValue('A' . $row, "Daftar Faktur Pembelian Payment");
            $row++;
            $sheet->setCellValue('A' . $row, 'No.');
            $sheet->setCellValue('B' . $row, 'Faktur Pembelian');
            $sheet->setCellValue('C' . $row, 'Date Payment');
            $sheet->setCellValue('D' . $row, 'Method');
            $sheet->setCellValue('E' . $row, 'Note');
            $sheet->setCellValue('F' . $row, 'Total');
            $row++;


            foreach ($fakturPembelianPayment as $n => $payment) {
                /* @var $payment FakturPembelianPayment */
                $total += $payment->amount;

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $payment->no);
                $sheet->setCellValue('C' . $row, $payment->date);
                $sheet->setCellValue('D' . $row, $payment->getMethodString());
                $sheet->setCellValue('E' . $row, $payment->note);
                $sheet->setCellValue('F' . $row, $payment->amount);

                $row++;
            }


            $row += 4;

            $sheet->setCellValue('A' . $row, "Daftar Penerimaan Barang");
            $row++;
            $sheet->setCellValue('A' . $row, '#');
            $sheet->setCellValue('B' . $row, 'No.');
            $sheet->setCellValue('C' . $row, 'Purchase Order');
            $sheet->setCellValue('D' . $row, 'Date');
            $sheet->setCellValue('E' . $row, 'Pengirim');
            $sheet->setCellValue('F' . $row, 'Diterima Oleh');
            $sheet->setCellValue('G' . $row, 'Note');
            $sheet->setCellValue('H' . $row, 'Status');
            $row++;


            foreach ($penerimaanBarang as $n => $sj) {
                /* @var $sj PenerimaanBarang */

                $sheet->setCellValue('A' . $row, $n + 1);
                $sheet->setCellValue('B' . $row, $sj->no);
                $sheet->setCellValue('C' . $row, $sj->purchaseOrder?->no);
                $sheet->setCellValue('D' . $row, $sj->date);
                $sheet->setCellValue('E' . $row, $sj->nama_pengirim);
                $sheet->setCellValue('F' . $row, $sj->nama_penerima);
                $sheet->setCellValue('G' . $row, $sj->note);
                $sheet->setCellValue('H' . $row, $sj->getStatusString());

                $row++;
            }


            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="laporan-customer.xlsx"');
            $writer->save('php://output');
            exit();
        }

        if ($pdf == 1) {
            $content = $this->renderPartial('_supplier', [
                'supplier' => $supplier,
                'supplier_id' => $supplier_id,
                'purchaseOrder' => $purchaseOrder,
                'fakturPembelian' => $fakturPembelian,
                'fakturPembelianPayment' => $fakturPembelianPayment,
                'penerimaanBarang' => $penerimaanBarang,
                'supplierRetur' => $supplierRetur,
                'pdf' => 1,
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
                //                'cssFile' => '@npm/bootstrap/dist/css/bootstrap.css',
                // any css to be embedded if required
                'cssInline' => '.kv-heading-1{font-size:18px}',
                // set mPDF properties on the fly
                'options' => ['title' => 'Laporan Supplier'],
                // call mPDF methods on the fly
                'methods' => [
                    'SetFooter' => [Yii::$app->name . ' - Halaman {PAGENO}'],
                ]
            ]);

            // return the pdf output as per the destination setting
            return $pdf->render();
        }

        return $this->render('supplier', [
            'supplier' => $supplier,
            'supplier_id' => $supplier_id,
            'purchaseOrder' => $purchaseOrder,
            'fakturPembelian' => $fakturPembelian,
            'fakturPembelianPayment' => $fakturPembelianPayment,
            'penerimaanBarang' => $penerimaanBarang,
            'supplierRetur' => $supplierRetur,
        ]);
    }
}
