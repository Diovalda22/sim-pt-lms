<?php

use yii\db\Migration;

/**
 * Class m221225_082130_warehouse_transaction_batch
 */
class m221225_082130_warehouse_transaction_batch extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('warehouse_transaction', 'batch_id', $this->integer()->notNull());
        $this->addColumn('warehouse_transaction', 'gudang_id', $this->integer()->notNull());
        $this->addForeignKey(
            'fk-warehouse_transaction-batch_id',
            'warehouse_transaction',
            'batch_id',
            'batch',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-warehouse_transaction-gudang_id',
            'warehouse_transaction',
            'gudang_id',
            'gudang',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_082130_warehouse_transaction_batch cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_082130_warehouse_transaction_batch cannot be reverted.\n";

        return false;
    }
    */
}
