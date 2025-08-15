<?php

namespace app\models;

use Yii;
use yii\base\ErrorException;

/**
 * This is the model class for table "gudang".
 *
 * @property int $id
 * @property string|null $code
 * @property string $name
 * @property string|null $description
 * @property string|null $alamat
 * @property string|null $penanggung_jawab
 * @property string|null $no_hp
 *
 * @property Product[] $products
 */
class Gudang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'gudang';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'code'], 'required'],
            [['description', 'alamat', 'penanggung_jawab'], 'string'],
            [['code', 'name'], 'string', 'max' => 200],
            [['no_hp'], 'string', 'max' => 30],
            [['code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Code',
            'name' => 'Name',
            'description' => 'Description',
            'alamat' => 'Alamat',
            'penanggung_jawab' => 'Nama Penanggung Jawab',
            'no_hp' => 'No Hp Penanggung Jawab',
        ];
    }

    public function getFullname(){
        return $this->code .' - '.$this->name;
    }

    private $_products = null;
    public function getProducts(){
        if(!$this->_products) {
            $this->_products = Product::find()
                ->where('EXISTS (select * from batch where batch.product_id = product.id and batch.gudang_id=:id)', [
                    ':id' => $this->id
                ])->all();
        }

        return $this->_products;
    }


}
