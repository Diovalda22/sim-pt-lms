<?php

use yii\db\Migration;

/**
 * Class m220428_142926_retur_warehouse_transaction
 */
class m220428_142926_retur_warehouse_transaction extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_retur_product', 'warehouse_transaction_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-sales_retur_product-warehouse_transaction_id',
            'sales_retur_product',
            'warehouse_transaction_id',
            'warehouse_transaction',
            'id',
            'SET NULL',
            'CASCADE'
        );


        $this->addColumn('sales_retur_product_out', 'warehouse_transaction_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-sales_retur_product_out-warehouse_transaction_id',
            'sales_retur_product_out',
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
        echo "m220428_142926_retur_warehouse_transaction cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220428_142926_retur_warehouse_transaction cannot be reverted.\n";

        return false;
    }
    */
}
