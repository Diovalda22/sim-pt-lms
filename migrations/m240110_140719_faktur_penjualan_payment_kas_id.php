<?php

use yii\db\Migration;

/**
 * Class m240110_140719_faktur_penjualan_payment_kas_id
 */
class m240110_140719_faktur_penjualan_payment_kas_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan_payment', 'kas_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-faktur_penjualan_payment-kas_id',
            'faktur_penjualan_payment',
            'kas_id',
            'kas',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addColumn('faktur_pembelian_payment', 'kas_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-faktur_pembelian_payment-kas_id',
            'faktur_pembelian_payment',
            'kas_id',
            'kas',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240110_140719_faktur_penjualan_payment_kas_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240110_140719_faktur_penjualan_payment_kas_id cannot be reverted.\n";

        return false;
    }
    */
}
