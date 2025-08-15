<?php

use yii\db\Migration;

/**
 * Class m230117_094356_wh_trans_rusak_wh_id
 */
class m230117_094356_wh_trans_rusak_wh_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('warehouse_transaction_rusak', 'warehouse_transaction_id',  $this->integer()->null());
        $this->addForeignKey(
            'fk-warehouse_transaction_rusak-warehouse_transaction_id',
            'warehouse_transaction_rusak',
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
        echo "m230117_094356_wh_trans_rusak_wh_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230117_094356_wh_trans_rusak_wh_id cannot be reverted.\n";

        return false;
    }
    */
}
