<?php

use yii\db\Migration;

/**
 * Class m220508_121313_sales_purchases_due_date
 */
class m220508_121313_sales_purchases_due_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales','due_date', $this->date()->null());
        $this->addColumn('purchase_order','due_date', $this->date()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220508_121313_sales_purchases_due_date cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220508_121313_sales_purchases_due_date cannot be reverted.\n";

        return false;
    }
    */
}
