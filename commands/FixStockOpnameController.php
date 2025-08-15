<?php

namespace app\commands;

use app\models\StockOpname;
use yii\console\Controller;

class FixStockOpnameController extends Controller
{

    public function actionIndex()
    {
        $stockOpname= StockOpname::findOne(2);

        foreach($stockOpname->stockOpnameProducts as $sop){
            $batch = $sop->batch;
            $sop->system_stock = $batch->getPersediaanBefore($stockOpname->date);
            $sop->diff =  $sop->actual_stock - $sop->system_stock;
            $sop->save(false);
        }
    }
}