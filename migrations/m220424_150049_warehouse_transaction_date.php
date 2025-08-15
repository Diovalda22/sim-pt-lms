<?php

use yii\db\Migration;

/**
 * Class m220424_150049_warehouse_transaction_date
 */
class m220424_150049_warehouse_transaction_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('warehouse_transaction', 'date_time', $this->date());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220424_150049_warehouse_transaction_date cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220424_150049_warehouse_transaction_date cannot be reverted.\n";

        return false;
    }
    */
}
