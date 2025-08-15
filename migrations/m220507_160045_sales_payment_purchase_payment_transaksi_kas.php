<?php

use yii\db\Migration;

/**
 * Class m220507_160045_sales_payment_purchase_payment_transaksi_kas
 */
class m220507_160045_sales_payment_purchase_payment_transaksi_kas extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_payment', 'transaksi_kas_id', $this->integer()->null());
        $this->addColumn('purchases_payment', 'transaksi_kas_id', $this->integer()->null());
        $this->addColumn('sales_retur_product_out', 'transaksi_kas_id', $this->integer()->null());
        $this->addColumn('sales_retur_product_out', 'kas_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-sales_payment-transaksi_kas_id',
            'sales_payment',
            'transaksi_kas_id',
            'transaksi_kas',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-purchases_payment-transaksi_kas_id',
            'purchases_payment',
            'transaksi_kas_id',
            'transaksi_kas',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-sales_retur_product_out-transaksi_kas_id',
            'sales_retur_product_out',
            'transaksi_kas_id',
            'transaksi_kas',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-sales_retur_product_out-kas_id',
            'sales_retur_product_out',
            'kas_id',
            'kas',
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
        echo "m220507_160045_sales_payment_purchase_payment_transaksi_kas cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220507_160045_sales_payment_purchase_payment_transaksi_kas cannot be reverted.\n";

        return false;
    }
    */
}
