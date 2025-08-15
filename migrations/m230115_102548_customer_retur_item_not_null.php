<?php

use yii\db\Migration;

/**
 * Class m230115_102548_customer_retur_item_not_null
 */
class m230115_102548_customer_retur_item_not_null extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->dropForeignKey(
            'fk-customer_retur_item-faktur_penjualan_item_id',
            'customer_retur_item'
        );
        $this->dropForeignKey(
            'fk-customer_retur_item-product_id',
            'customer_retur_item'
        );
        $this->alterColumn('customer_retur_item', 'faktur_penjualan_item_id', $this->integer()->null());
        $this->alterColumn('customer_retur_item', 'product_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-customer_retur_item-faktur_penjualan_item_id',
            'customer_retur_item',
            'faktur_penjualan_item_id',
            'faktur_penjualan_item',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-product_id',
            'customer_retur_item',
            'product_id',
            'product',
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
        echo "m230115_102548_customer_retur_item_not_null cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_102548_customer_retur_item_not_null cannot be reverted.\n";

        return false;
    }
    */
}
