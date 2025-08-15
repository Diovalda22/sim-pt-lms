<?php

use yii\db\Migration;

/**
 * Class m220515_084946_sales_note
 */
class m220515_084946_sales_note extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales', 'notes', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220515_084946_sales_note cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220515_084946_sales_note cannot be reverted.\n";

        return false;
    }
    */
}
