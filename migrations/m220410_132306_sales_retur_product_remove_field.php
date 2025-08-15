<?php

use yii\db\Migration;

/**
 * Class m220410_132306_sales_retur_product_remove_field
 */
class m220410_132306_sales_retur_product_remove_field extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('sales_retur_product', 'type_retur');
        $this->dropColumn('sales_retur_product', 'note');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220410_132306_sales_retur_product_remove_field cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220410_132306_sales_retur_product_remove_field cannot be reverted.\n";

        return false;
    }
    */
}
