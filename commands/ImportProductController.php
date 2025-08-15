<?php

namespace app\commands;

use app\models\Product;
use app\models\ProductCategory;
use app\models\Unit;
use Yii;
use yii\console\Controller;

class ImportProductController extends Controller
{

    public function actionIndex()
    {
        $fileName = Yii::getAlias("@app/commands/DAFTAR PRODUCT.xlsx");

        $data = \moonland\phpexcel\Excel::import($fileName, [
            'setFirstRecordAsKeys' => true,
            'getOnlySheet' => 'Sheet1',
            'setIndexSheetByName' => false
        ]);


        foreach($data as $row=>$d){
            if(empty($d['NAMA PRODUCT'])) continue;

            $product = Product::find()
                ->where(['name'=>$d['NAMA PRODUCT']])
                ->one();

            if(!$product){
                $product = new Product();
                $product->type = Product::TYPE_PRODUCT;
                $product->name = $d['NAMA PRODUCT'];

                $product_category = ProductCategory::find()
                    ->where(['code'=>trim($d['KATEGORI'])])
                    ->one();
                if(!$product_category){
                    $product_category = new ProductCategory();
                    $product_category->name = trim($d['KATEGORI']);
                    $product_category->code = trim($d['KATEGORI']);
                    $product_category->save(false);
                }
                $unit = Unit::find()
                    ->where(['code'=>trim($d['UNIT'])])
                    ->one();
                if(!$unit){
                    $unit = new Unit();
                    $unit->name = trim($d['UNIT']);
                    $unit->code = trim($d['UNIT']);
                    $unit->save(false);
                }
                $product->product_category_id = $product_category->id;
                $product->izin_edar =  $d['IZIN EDAR'];
                $product->tanggal_terbit_izin_edar =  $d['TANGGAL TERBIT NIE'];
                $product->tanggal_berlaku_izin_edar =  $d['MASA BERLAKU NIE'];
                $product->pemilik_izin_edar =  $d['PENDAFTAR/PEMILIK IZIN EDAR'];
                $product->pabrik =  $d['NAMA PABRIK'];
                $product->cat =  $d['CAT'];
                $product->supplier =  $d['SUPPLIER'];
                $product->sale_price =  0;
                $product->buy_price =  0;

                $product->unit_id = $unit->id;

                $product->save(false);
            }
            echo $row.'-SUCCESS'.PHP_EOL;
        }

    }

    public function actionFixSku(){
        foreach(Product::find()->where('sku IS NULL OR sku=""')->all() as $product){
            /* @var $product Product */
            $product->sku = $product->getRealSku();
            $product->save();
        }
    }

}