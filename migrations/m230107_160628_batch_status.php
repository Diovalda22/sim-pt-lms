<?php

use yii\db\Migration;

/**
 * Class m230107_160628_batch_status
 */
class m230107_160628_batch_status extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('batch', 'is_archived', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230107_160628_batch_status cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230107_160628_batch_status cannot be reverted.\n";

        return false;
    }
    */
}
