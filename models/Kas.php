<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "kas".
 *
 * @property int $id
 * @property string $name
 * @property string|null $note
 * @property int $is_bank
 *
 * @property TransaksiKas[] $transaksiKas
 * @property TransaksiKas $lastTransaksiKas
 */
class Kas extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['note'], 'string'],
            [['name'], 'string', 'max' => 200],
            [['name'], 'unique'],
            [['is_bank'], 'integer'],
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
            'note' => 'Note',
            'is_bank' => 'Apakah Akun Bank?',
        ];
    }

    private $_last_transaksi_kas = null;

    public function getLastTransaksiKas(){
        if(!$this->_last_transaksi_kas){
            $this->_last_transaksi_kas =  TransaksiKas::find()
                ->where(['kas_id'=>$this->id])
                ->orderBy('date DESC, id DESC')
                ->one();
        }
        return $this->_last_transaksi_kas;
    }

    public function getBalance($date_start = null, $date_end = null){
        $saldo_sebelum = 0;
        if(empty($date_start)){
            $date_start = '1990-01-01';
        }else{
            $saldo_sebelum = $this->getBalance(null, $date_start);
        }

        if(empty($date_end)){
            $date_end = date('Y-m-d');
        }

        return ((float) TransaksiKas::find()
            ->where(['kas_id'=>$this->id, 'type'=>TransaksiKas::TYPE_DEBIT])
            ->andWhere('date BETWEEN :d1 AND :d2', [
                ':d1'=>$date_start,
                ':d2'=>$date_end
            ])
            ->sum('total'))
            -
            ((float) TransaksiKas::find()
                ->where(['kas_id'=>$this->id, 'type'=>TransaksiKas::TYPE_CREDIT])
                ->andWhere('date BETWEEN :d1 AND :d2', [
                    ':d1'=>$date_start,
                    ':d2'=>$date_end
                ])
                ->sum('total'));

    }

    /**
     * Gets query for [[TransaksiKas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransaksiKas()
    {
        return $this->hasMany(TransaksiKas::className(), ['kas_id' => 'id']);
    }
}
