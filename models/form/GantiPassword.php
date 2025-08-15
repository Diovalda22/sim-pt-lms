<?php

namespace app\models\form;

use yii\base\Model;

class GantiPassword extends Model
{
    public $password;
    public $re_password;

    public function rules()
    {
        return [
            [['password', 're_password'], 'required'],
            [['password', 're_password'], 'string', 'min'=>5],
            [['re_password'], 'compare', 'compareAttribute'=>'password'],
        ];
    }

}