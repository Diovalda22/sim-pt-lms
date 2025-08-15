<?php

namespace app\controllers;

use app\models\Contact;
use app\models\FakturPembelianItem;
use app\models\FakturPenjualan;
use app\models\FakturPenjualanItem;
use app\models\Product;
use app\models\ProductHargaGrosir;
use app\models\ProductSearch;
use Exception;
use Yii;
use yii\base\ErrorException;
use yii\filters\AccessControl;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\web\UnauthorizedHttpException;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends Controller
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
        if ($action->id == 'print') {
            $this->enableCsrfValidation = false;
        }

        if ($action->id == 'get-last-price') {
            $this->enableCsrfValidation = false;
        }
        if ($action->id == 'get-last-buy-price') {
            $this->enableCsrfValidation = false;
        }
        if ($action->id == 'get-product-price-history') {
            $this->enableCsrfValidation = false;
        }
        if ($action->id == 'get-product-buy-price-history') {
            $this->enableCsrfValidation = false;
        }

        return parent::beforeAction($action);
    }

    public function actionGetLastPrice()
    {
        if (!$this->request->isPost) {
            throw new MethodNotAllowedHttpException("Request tidak valid");
        }

        $customer_id = $this->request->post("customer_id");
        $product_id = $this->request->post("product_id");

        if (empty($customer_id) || empty($product_id)) {
            throw new BadRequestHttpException("Customer atau Produk tidak valid");
        }

        $product = Product::findOne($product_id);
        $customer = Contact::findOne($customer_id);

        if (!$product || !$customer) {
            throw new BadRequestHttpException("Customer atau Produk tidak ditemukan");
        }

        return $product->getLastPriceByCustomer($customer->id);
//
//        // find last transactiom
//        $fakturPenjualanItem = FakturPenjualanItem::find()
//            ->leftJoin('faktur_penjualan', 'faktur_penjualan.id= faktur_penjualan_id')
//            ->where([
//                'faktur_penjualan.contact_id' => $customer->id,
//                'faktur_penjualan_item.product_id'=>$product->id
//            ])
//            ->orderBy('faktur_penjualan.date DESC, faktur_penjualan.created_at DESC')
//            ->one();
//
//        /* @var $fakturPenjualanItem FakturPenjualanItem */
//        if($fakturPenjualanItem){
//            return $fakturPenjualanItem->price;
//        }else{
//            return $product->sale_price;
//        }
    }
    public function actionGetLastBuyPrice()
    {
        if (!$this->request->isPost) {
            throw new MethodNotAllowedHttpException("Request tidak valid");
        }

        $supplier_id = $this->request->post("supplier_id");
        $product_id = $this->request->post("product_id");

        if (empty($supplier_id) || empty($product_id)) {
            throw new BadRequestHttpException("Supplier atau Produk tidak valid");
        }

        $product = Product::findOne($product_id);
        $supplier = Contact::findOne($supplier_id);

        if (!$product || !$supplier) {
            throw new BadRequestHttpException("Customer atau Produk tidak ditemukan");
        }

        return $product->getLastBuyPriceBySupplier($supplier->id);
//
//        // find last transactiom
//        $fakturPenjualanItem = FakturPenjualanItem::find()
//            ->leftJoin('faktur_penjualan', 'faktur_penjualan.id= faktur_penjualan_id')
//            ->where([
//                'faktur_penjualan.contact_id' => $customer->id,
//                'faktur_penjualan_item.product_id'=>$product->id
//            ])
//            ->orderBy('faktur_penjualan.date DESC, faktur_penjualan.created_at DESC')
//            ->one();
//
//        /* @var $fakturPenjualanItem FakturPenjualanItem */
//        if($fakturPenjualanItem){
//            return $fakturPenjualanItem->price;
//        }else{
//            return $product->sale_price;
//        }
    }

    public function actionGetProductPriceHistory($id, $item_id){
        $product = Product::findOne($id);

        if(!$product){
            throw new NotFoundHttpException("Product tidak ditemukan");
        }

        $fakturPenjualanItem = FakturPenjualanItem::findOne($item_id);

        if(!$fakturPenjualanItem){
            throw new NotFoundHttpException("Faktur Penjualan Item tidak ditemukan");
        }

        // find last transactiom
        $fakturPenjualanItems = FakturPenjualanItem::find()
            ->leftJoin('faktur_penjualan', 'faktur_penjualan.id= faktur_penjualan_id')
            ->where([
                'faktur_penjualan_item.product_id'=>$product->id,
                'faktur_penjualan.contact_id'=>$fakturPenjualanItem->fakturPenjualan->contact_id
            ])
            ->andWhere('faktur_penjualan.id != :cid',[
                ':cid'=>$fakturPenjualanItem->faktur_penjualan_id
            ])
            ->orderBy('faktur_penjualan.date DESC, faktur_penjualan.created_at DESC')
            ->limit(20)
            ->all();

        $html = '<table class="table table-sm table-bordered table-striped">
            <thead class="table-dark"><tr><th>#</th><th>No. Faktur</th><th>Tgl</th><th>Price</th><th>Disc (%)</th><th class="text-end">Aksi</th></tr></thead><tbody>';

        if(count($fakturPenjualanItems) == 0){
            $html .= '<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>';
        }

        foreach ($fakturPenjualanItems as $n=>$item ){
            /* @var $item FakturPenjualanItem */
            $html .= '<tr><td>'.($n+1).'</td><td>'
                .$item->fakturPenjualan->no.'</td><td>'
                .Yii::$app->formatter->asDate($item->fakturPenjualan->date).'</td><td>'
                .Yii::$app->formatter->asCurrency($item->price).'</td><td>'
                .Yii::$app->formatter->asDecimal($item->discount_percent).'%</td><td class="text-end">'
                .'<button class="btn btn-sm btn-primary" type="button" onclick="setHarga('.$fakturPenjualanItem->id.', '.$item->price.')">Pilih Harga</button> '
                .'<button class="btn btn-sm btn-primary" type="button" onclick="setDiscount('.$fakturPenjualanItem->id.', '.$item->discount_percent.')">Pilih Discount</button></td></tr>';
        }
        $html .= '</tbody></table>';

        $this->response->format = Response::FORMAT_HTML;

        return $html;
    }

    public function actionGetProductBuyPriceHistory($id, $item_id){
        $product = Product::findOne($id);

        if(!$product){
            throw new NotFoundHttpException("Product tidak ditemukan");
        }

        $fakturPembelianItem = FakturPembelianItem::findOne($item_id);

        if(!$fakturPembelianItem){
            throw new NotFoundHttpException("Faktur Penjualan Item tidak ditemukan");
        }

        // find last transactiom
        $fakturPembelianItems = FakturPembelianItem::find()
            ->leftJoin('faktur_pembelian', 'faktur_pembelian.id= faktur_pembelian_id')
            ->where([
                'faktur_pembelian_item.product_id'=>$product->id,
                'faktur_pembelian.contact_id'=>$fakturPembelianItem->fakturPembelian->contact_id
            ])
            ->andWhere('faktur_pembelian.id != :cid',[
                ':cid'=>$fakturPembelianItem->faktur_pembelian_id
            ])
            ->orderBy('faktur_pembelian.date DESC, faktur_pembelian.created_at DESC')
            ->limit(20)
            ->all();

        $html = '<table class="table table-sm table-bordered table-striped">
            <thead class="table-dark"><tr><th>#</th><th>No. Faktur</th><th>Tgl</th><th>Price</th><th>Disc (%)</th><th class="text-end">Aksi</th></tr></thead><tbody>';

        if(count($fakturPembelianItems) == 0){
            $html .= '<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>';
        }

        foreach ($fakturPembelianItems as $n=>$item ){
            /* @var $item FakturPembelianItem */
            $html .= '<tr><td>'.($n+1).'</td><td>'
                .$item->fakturPembelian->no.'</td><td>'
                .Yii::$app->formatter->asDate($item->fakturPembelian->date).'</td><td>'
                .Yii::$app->formatter->asCurrency($item->price).'</td><td>'
                .Yii::$app->formatter->asDecimal($item->discount).'%</td><td class="text-end">'
                .'<button class="btn btn-sm btn-primary" type="button" onclick="setHarga('.$fakturPembelianItem->id.', '.$item->price.')">Pilih Harga</button> '
                .'<button class="btn btn-sm btn-primary" type="button" onclick="setDiscount('.$fakturPembelianItem->id.', '.$item->discount.')">Pilih Discount</button></td></tr>';
        }
        $html .= '</tbody></table>';

        $this->response->format = Response::FORMAT_HTML;

        return $html;
    }

    public function actionHargaGrosir($id)
    {
        $product = $this->findModel($id);

        $model = new ProductHargaGrosir();

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->product_id = $product->id;
            if ($model->save()) {
                return $this->refresh();
            }
        }

        $product_harga_grosir = ProductHargaGrosir::find()->where([
            'product_id' => $product->id
        ])->all();

        return $this->render('harga_grosir', [
            'product' => $product,
            'product_harga_grosir' => $product_harga_grosir,
            'model' => $model
        ]);
    }

    public function actionDeleteHarga($id)
    {
        $model = ProductHargaGrosir::findOne($id);
        if (!$model) {
            throw  new NotFoundHttpException('Aturan harga grosir tidak ditemukan.');
        }

        $product_id = $model->product_id;
        $model->delete();

        Yii::$app->session->setFlash('success', 'Berhasil menghapus aturan');

        return $this->redirect(['harga-grosir', 'id' => $product_id]);
    }

    public function actionPrint($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost) {
            $qty = $this->request->post('qty', 1);

            $path = Yii::getAlias('@app');
            try {
                // $s = exec('"'.Yii::$app->params['phpPath'].'" "'.$path . '\yii" hello\product ' . $id);
                for ($i = 0; $i < $qty; $i++) {
                    $s = exec('"' . Yii::$app->params['phpPath'] . '" "' . $path . '\yii" hello/product ' . $id);
                    // usleep(500);
                }

                return $this->asJson(['status' => 'success', 'qty' => $qty]);
            } catch (Exception $e) {
                echo $e->getMessage();
            }
            exit();
        }

        return $this->render('print', [
            'model' => $model
        ]);
    }

    /**
     * Lists all Product models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionEditHargaMasal()
    {
        if ($this->request->isPost) {
            $product = $this->request->post('product');
            if (is_array(($product))) {
                $trans = Yii::$app->db->beginTransaction();

                try {
                    foreach ($product as $id => $value) {
                        $p = Product::findOne($id);
                        if ($p) {
                            $p->sale_price = $value['harga_jual'];
                            $p->buy_price = $value['harga_beli'];
                            if (!$p->save()) {
                                throw new Exception("Harga gagal disispan.");
                            }
                        }
                    }
                    $trans->commit();
                    Yii::$app->session->setFlash('success', "Berhasil menyimpan harga.");
                    return $this->refresh();
                } catch (Exception $e) {
                    $trans->rollBack();
                    Yii::$app->session->setFlash('error', "Gagal menyimpan harga.");
                }
            }
        }

        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->searchNoLimit($this->request->queryParams);

        return $this->render('edit_harga_masal', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Product model.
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

    /**
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Product();

        $product_category_id = $this->request->get("product_category_id");
        if ($product_category_id) {
            $model->product_category_id = $product_category_id;
        }

        $gudang_id = $this->request->get("gudang_id");

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                if(empty($model->sku)){
                    $model->sku = $model->getRealSku();
                    $model->save(false);
                }
                if ($product_category_id) {
                    return $this->redirect(['/product-category/view', 'id' => $product_category_id]);
                }
                if ($gudang_id) {
                    return $this->redirect(['/gudang/view', 'id' => $gudang_id]);
                }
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
     * Updates an existing Product model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Product model.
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
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Product::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
