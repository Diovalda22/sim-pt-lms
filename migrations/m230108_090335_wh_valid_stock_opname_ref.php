<?php

use yii\db\Migration;

/**
 * Class m230108_090335_wh_valid_stock_opname_ref
 */
class m230108_090335_wh_valid_stock_opname_ref extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('warehouse_transaction', 'stock_opname_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-warehouse_transaction-stock_opname_id',
            'warehouse_transaction',
            'stock_opname_id',
            'stock_opname',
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
        echo "m230108_090335_wh_valid_stock_opname_ref cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230108_090335_wh_valid_stock_opname_ref cannot be reverted.\n";

        return false;
    }
    */
}
