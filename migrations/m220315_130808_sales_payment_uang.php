<?php

use yii\db\Migration;

/**
 * Class m220315_130808_sales_payment_uang
 */
class m220315_130808_sales_payment_uang extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_payment', 'uang', $this->decimal(16,2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220315_130808_sales_payment_uang cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220315_130808_sales_payment_uang cannot be reverted.\n";

        return false;
    }
    */
}
