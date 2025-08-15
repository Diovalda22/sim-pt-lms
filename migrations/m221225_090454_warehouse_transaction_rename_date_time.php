<?php

use yii\db\Migration;

/**
 * Class m221225_090454_warehouse_transaction_rename_date_time
 */
class m221225_090454_warehouse_transaction_rename_date_time extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameColumn('warehouse_transaction', 'date_time', 'date');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_090454_warehouse_transaction_rename_date_time cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_090454_warehouse_transaction_rename_date_time cannot be reverted.\n";

        return false;
    }
    */
}
