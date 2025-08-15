<?php

use yii\db\Migration;

/**
 * Class m221225_084552_warehouse_transaction_no
 */
class m221225_084552_warehouse_transaction_no extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('warehouse_transaction', 'no', $this->char(20)->unique());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_084552_warehouse_transaction_no cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_084552_warehouse_transaction_no cannot be reverted.\n";

        return false;
    }
    */
}
