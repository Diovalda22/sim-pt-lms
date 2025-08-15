<?php

use yii\db\Migration;

/**
 * Class m250115_035725_pembelian_penjualan_payment_bank
 */
class m250115_035725_pembelian_penjualan_payment_bank extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->addColumn('faktur_pembelian_payment', 'bank_nama', $this->string()->null());
        $this->addColumn('faktur_pembelian_payment', 'bank_no_rekening', $this->string()->null());
        $this->addColumn('faktur_pembelian_payment', 'bank_nama_pemilik', $this->string()->null());
        $this->addColumn('faktur_pembelian_payment', 'bank_referensi', $this->string()->null());


        $this->addColumn('faktur_penjualan_payment', 'bank_nama', $this->string()->null());
        $this->addColumn('faktur_penjualan_payment', 'bank_no_rekening', $this->string()->null());
        $this->addColumn('faktur_penjualan_payment', 'bank_nama_pemilik', $this->string()->null());
        $this->addColumn('faktur_penjualan_payment', 'bank_referensi', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250115_035725_pembelian_penjualan_payment_bank cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250115_035725_pembelian_penjualan_payment_bank cannot be reverted.\n";

        return false;
    }
    */
}
