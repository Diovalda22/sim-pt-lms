<?php

use yii\db\Migration;

/**
 * Class m230122_072203_batch_sn
 */
class m230122_072203_batch_sn extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('batch', 'serial_number', $this->char(50)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230122_072203_batch_sn cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230122_072203_batch_sn cannot be reverted.\n";

        return false;
    }
    */
}
