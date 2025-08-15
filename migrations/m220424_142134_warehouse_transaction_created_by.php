<?php

use yii\db\Migration;

/**
 * Class m220424_142134_warehouse_transaction_created_by
 */
class m220424_142134_warehouse_transaction_created_by extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('warehouse_transaction', 'created_by', $this->integer()->null());
        $this->addColumn('warehouse_transaction', 'updated_by', $this->integer()->null());
        $this->addForeignKey(
            'fk-warehouse_transaction-created_by',
            'warehouse_transaction',
            'created_by',
            'user',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-warehouse_transaction-updated_by',
            'warehouse_transaction',
            'updated_by',
            'user',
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
        echo "m220424_142134_warehouse_transaction_created_by cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220424_142134_warehouse_transaction_created_by cannot be reverted.\n";

        return false;
    }
    */
}
