<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "option".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $value
 */
class Option extends \yii\db\ActiveRecord
{

    const METHOD_CASH_KAS_ID = 'method-cash-kas_id';
    const METHOD_TRANSFER_KAS_ID = 'method-transfer-kas_id';
    const METHOD_TRANSFER_EDC_KAS_ID = 'method-transfer_edc-kas_id';
    const METHOD_TRANSFER_QRIS_KAS_ID = 'method-transfer_qris-kas_id';
    const METHOD_GIRO_KAS_ID = 'method-giro-kas_id';

    const KATEGORI_TRANSAKSI_FAKTUR_PEMBELIAN_PAYMENT = 'kategori_transaksi-faktur_pembelian_payment';
    const KATEGORI_TRANSAKSI_FAKTUR_PENJUALAN_PAYMENT = 'kategori_transaksi-faktur_penjualan_payment';
    const KATEGORI_TRANSAKSI_CUSTOMER_RETUR = 'kategori_transaksi-customer-retur';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'option';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['value'], 'string'],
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
            'value' => 'Value',
        ];
    }

    public static function get($name, $insert = false)
    {
        $opt = self::getByName($name);
        if (!$opt && $insert) {
            self::set($name, '');
            return null;
        }
        return $opt ? $opt->value : null;
    }

    public static function getByName($name)
    {
        return self::find()->where(['name' => $name])->one();
    }

    public static function set($name, $value, $insert = true)
    {
        $opt = self::getByName($name);
        if (!$opt && $insert) {
            $opt = new Option();
            $opt->name = $name;
            $opt->value = $value;
            return $opt->save(false);
        }

        if ($opt) {
            $opt->value = $value;
            return $opt->save(false);
        }

        return false;
    }
}
