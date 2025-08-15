<?php

use yii\db\Migration;

/**
 * Class m230101_115221_drop_sales
 */
class m230101_115221_drop_sales extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropTable('sales_retur_product_out');
        $this->dropTable('sales_retur_product');
        $this->dropTable('sales_retur');
        $this->dropTable('sales_payment');
        $this->dropTable('sales_items');
        $this->dropTable('sales');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_115221_drop_sales cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_115221_drop_sales cannot be reverted.\n";

        return false;
    }
    */
}
