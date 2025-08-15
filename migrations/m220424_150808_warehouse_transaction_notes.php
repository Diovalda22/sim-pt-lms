<?php

use yii\db\Migration;

/**
 * Class m220424_150808_warehouse_transaction_notes
 */
class m220424_150808_warehouse_transaction_notes extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('warehouse_transaction', 'note', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220424_150808_warehouse_transaction_notes cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220424_150808_warehouse_transaction_notes cannot be reverted.\n";

        return false;
    }
    */
}
