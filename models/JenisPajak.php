<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "jenis_pajak".
 *
 * @property int $id
 * @property string $name
 * @property float $tax
 * @property string|null $note
 */
class JenisPajak extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jenis_pajak';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'tax'], 'required'],
            [['tax'], 'number'],
            [['note'], 'string'],
            [['name'], 'string', 'max' => 200],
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
            'tax' => 'Tax',
            'note' => 'Note',
        ];
    }

    public function getFullname(){
        return $this->name .' - '.$this->tax.' %';
    }
}
