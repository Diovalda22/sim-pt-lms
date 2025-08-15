<?php

use yii\db\Migration;

/**
 * Class m230107_150818_stock_opname_timestamp
 */
class m230107_150818_stock_opname_timestamp extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('stock_opname','created_at', $this->dateTime()->null());
        $this->addColumn('stock_opname','updated_at', $this->dateTime()->null());
        $this->addColumn('stock_opname','created_by', $this->integer()->null());
        $this->addColumn('stock_opname','updated_by', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230107_150818_stock_opname_timestamp cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230107_150818_stock_opname_timestamp cannot be reverted.\n";

        return false;
    }
    */
}
