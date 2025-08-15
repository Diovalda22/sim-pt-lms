<?php

use yii\db\Migration;

/**
 * Class m230107_134443_payment_kas
 */
class m230107_134443_payment_kas extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_pembelian_payment', 'transaksi_kas_id', $this->integer()->null());
        $this->addColumn('faktur_penjualan_payment', 'transaksi_kas_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-faktur_pembelian_payment-transaksi_kas_id',
            'faktur_pembelian_payment',
            'transaksi_kas_id',
            'transaksi_kas',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-faktur_penjualan_payment-transaksi_kas_id',
            'faktur_penjualan_payment',
            'transaksi_kas_id',
            'transaksi_kas',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230107_134443_payment_kas cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230107_134443_payment_kas cannot be reverted.\n";

        return false;
    }
    */
}
