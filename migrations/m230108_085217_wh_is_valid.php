<?php

use yii\db\Migration;

/**
 * Class m230108_085217_wh_is_valid
 */
class m230108_085217_wh_is_valid extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('warehouse_transaction', 'is_valid', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230108_085217_wh_is_valid cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230108_085217_wh_is_valid cannot be reverted.\n";

        return false;
    }
    */
}
