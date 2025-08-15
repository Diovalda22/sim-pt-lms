<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lokasi".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $gudang_id
 * @property string|null $code
 * @property string|null $description
 *
 * @property Product[] $products
 * @property Gudang $gudang
 */
class Lokasi extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lokasi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'name', 'gudang_id'], 'required'],
            ['code', 'unique'],
            ['description', 'safe'],
            [['gudang_id'], 'integer'],
            [['name'], 'string', 'max' => 200],

            [['gudang_id'],
                'exist',
                'skipOnError'     => true,
                'targetClass'     => Gudang::className(),
                'targetAttribute' => ['gudang_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
            'gudang_id' => 'Gudang',
        ];
    }

    public function getFullname(){
        return $this->code .' - '.$this->name;
    }

    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBatches()
    {
        return $this->hasMany(Batch::className(), ['lokasi_id' => 'id']);;
    }

    public function getGudang(){
        return $this->hasOne(Gudang::class, ['id'=>'gudang_id']);
    }
}
