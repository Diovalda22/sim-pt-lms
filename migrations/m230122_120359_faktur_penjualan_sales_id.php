<?php

use yii\db\Migration;

/**
 * Class m230122_120359_faktur_penjualan_sales_id
 */
class m230122_120359_faktur_penjualan_sales_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan', 'sales_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-faktur_penjualan-sales_id',
            'faktur_penjualan',
            'sales_id',
            'contact',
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
        echo "m230122_120359_faktur_penjualan_sales_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230122_120359_faktur_penjualan_sales_id cannot be reverted.\n";

        return false;
    }
    */
}
