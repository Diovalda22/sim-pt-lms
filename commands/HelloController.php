<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */
namespace app\commands;

use app\models\Product;
use app\models\Sales;
use app\models\SalesItems;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\GdEscposImage;
use Picqer\Barcode\BarcodeGeneratorJPG;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;
use yii\web\NotFoundHttpException;

/**
 * This command echoes the first argument that you have entered.
 *
 * This command is provided as an example for you to learn how to create console commands.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */


function _tl($s, $l, $p = ' ')
{
    return str_pad($s, $l, $p, STR_PAD_RIGHT);
}

function _tr($s, $l, $p = ' ')
{
    return str_pad($s, $l, $p, STR_PAD_LEFT);
}

function _tc($s, $l, $p = ' ')
{
    return str_pad($s, $l, $p, STR_PAD_BOTH);
}

class HelloController extends Controller
{

    // public function actionTest(){
        
    //     date_default_timezone_set('Asia/Jakarta'); 
    //     $date = Yii::$app->formatter->asDatetime(date("Y-m-d H:i:s"));
    //     echo date_default_timezone_get().PHP_EOL;
    //     echo Yii::$app->timeZone.PHP_EOL;
    //     echo Yii::$app->formatter->timeZone.PHP_EOL;
    //     echo $date.PHP_EOL; 
    //     echo date("Y-m-d H:i:s");
    // }

    function productName(SalesItems $item){

        // if($item->product->type == Product::TYPE_PRODUCT){
        //     $s = ((int) $item->qty).($item->product->unit->name ?? 'pc').' x '.$item->product->name;
        // }else{
            $s = ($item->product->name).($item->text ? (' - '.$item->text) : '');
        // }
        $ss = [];

        $i = 0;
        $n = 0;
        foreach(str_split($s) as $y){
            if(!isset($ss[$i])){
                $ss[$i] = [];
            }

            $ss[$i][] = $y;
            $n++;
            if($n > 40){
                $n = 0;
                $i++;
            }
        }

        foreach($ss as $k=>$v){
            $ss[$k] = implode($v);
        }

        return implode("\n", $ss);
    }
    

    /**
     * This command echoes what you have entered as the message.
     * @param string $message the message to be echoed.
     * @return int Exit code
     */
    public function actionIndex($id)
    {
        $model = Sales::findOne((int) $id);
        if(!$model)
            throw new NotFoundHttpException('Sales tidak ditemukan.');

        $path = Yii::getAlias('@app/web/images/');
        $width = 48;


        $connector = new WindowsPrintConnector(Yii::$app->params['printerName']);
        $printer = new Printer($connector);
        $img = GdEscposImage::load($path . "logo.png", false, ['native']);

        $printer->bitImage($img);
        $printer->text("STRUK PEMBELIAN & LAYANAN");
        $printer->feed();
        $printer->text(_tl('No. ', 10) .": ".$model->getNo());
        $printer->feed();
        $printer->text(_tl('Tanggal', 10).": ".Yii::$app->formatter->asDate($model->date, 'full'));
        $printer->feed();
        $printer->text(_tl('Catatan', 10).": ".$model->notes);
        $printer->feed();

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setBarcodeHeight(70);
        $printer->barcode($model->getNo(), Printer::BARCODE_CODE93);
        $printer->setJustification();

        $printer->text(_tl('', $width, '-'));
        $printer->feed();

        foreach($model->salesItems as $item) {
            $printer->text(_tl($this->productName($item), $width));
            $printer->feed();

            if($item->product->type == Product::TYPE_PRODUCT){
                $productPrice = number_format((float) $item->qty, 2).($item->product->unit->name ?? 'pc')." x ".Yii::$app->formatter->asDecimal($item->sales_price);
            }else{
                $productPrice = number_format((float) $item->qty, 2);
            }

            $printer->text(_tl("    ".$productPrice, 32)._tr('Rp ' . Yii::$app->formatter->asDecimal($item->total), 16));
            $printer->feed();
        }



        $printer->text(_tl('', 48, '-'));
        $printer->feed();

        // TOTAL

        $printer->text(_tl('TOTAL', 10) . _tr('Rp '.Yii::$app->formatter->asDecimal($model->total), 38));
        $printer->feed(2);


        $printer->text(_tc('Di cetak pada : ' . date('Y-m-d H:i:s'), $width));
        $printer->feed();

        $printer->text(_tc("Hanya melayani retur maks 1 hari (24jam) ", $width));
        $printer->feed();
        $printer->text(_tc("setelah tgl cetak.", $width));
        $printer->feed();
        $printer->text(_tc('Semoga hari anda menyenangkan. <3', $width));
        $printer->feed();
        $printer->cut();
        $printer->close();
        return ExitCode::OK;
    }

    public function actionProduct($id)
    {
        $model = Product::findOne((int) $id);
        if(!$model)
            throw new NotFoundHttpException('Product tidak ditemukan.');

        // $path = Yii::getAlias('@app/web/images/');
        // $width = 48;
        

        // echo $model->name;


        $connector = new WindowsPrintConnector(Yii::$app->params['printerName']);
        $printer = new Printer($connector);
        // $printer->close();
        // $printer->setPrintLeftMargin(32);
        
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setPrintWidth(280);
        foreach(explode("\n", wordwrap($model->name, 18)) as $pname){
            $printer->text($pname);
            $printer->feed();
        }
        // $printer->feed();

        $printer->setBarcodeHeight(49);
        $printer->setBarcodeTextPosition(Printer::BARCODE_TEXT_BELOW);
        $printer->barcode($model->realSku, Printer::BARCODE_ITF  );
        $printer->feed();
        $printer->feed();
        $printer->feed();
        $printer->feed();
        // $printer->text('IIIIIIIIIIIIIIIIIIIIII');

        // $printer->cut();
        $printer->close();
        return ExitCode::OK;
    }
}

