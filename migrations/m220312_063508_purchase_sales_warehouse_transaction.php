<?php

use yii\db\Migration;

/**
 * Class m220312_063508_purchase_sales_warehouse_transaction
 */
class m220312_063508_purchase_sales_warehouse_transaction extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_items', 'warehouse_transaction_id', $this->integer()->null());
        $this->addColumn('purchases_items', 'warehouse_transaction_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-sales_items-warehouse_transaction_id',
            'sales_items',
            'warehouse_transaction_id',
            'warehouse_transaction',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-purchases_item-warehouse_transaction_id',
            'purchases_items',
            'warehouse_transaction_id',
            'warehouse_transaction',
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
        echo "m220312_063508_purchase_sales_warehouse_transaction cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220312_063508_purchase_sales_warehouse_transaction cannot be reverted.\n";

        return false;
    }
    */
}
