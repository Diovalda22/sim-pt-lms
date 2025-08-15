<?php

use yii\db\Migration;

/**
 * Class m220508_035609_sales_retur_product_out_method
 */
class m220508_035609_sales_retur_product_out_method extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_retur_product_out', 'method', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220508_035609_sales_retur_product_out_method cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220508_035609_sales_retur_product_out_method cannot be reverted.\n";

        return false;
    }
    */
}
