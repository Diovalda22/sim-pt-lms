<?php

namespace app\models\form;

use yii\base\Model;

class FormAdjustment extends Model
{
    const JENIS_STOCK_IN = 1;
    const JENIS_STOCK_OUT = 2;
    const JENIS_STOCK_LOST = 3;
    const JENIS_STOCK_DAMAGED = 4;

    public $date;
    public $qty;
    public $jenis;
    public $note;

    public function rules(){
        return [
            [['date', 'qty','jenis'], 'required'],
            [['note', 'safe'], 'safe'],
            [['qty', 'jenis'], 'integer']
        ];
    }
}