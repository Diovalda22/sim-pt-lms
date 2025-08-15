<?php

use yii\db\Migration;

/**
 * Class m230117_071846_supplier_publish
 */
class m230117_071846_supplier_publish extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('supplier_retur', 'status', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230117_071846_supplier_publish cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230117_071846_supplier_publish cannot be reverted.\n";

        return false;
    }
    */
}
