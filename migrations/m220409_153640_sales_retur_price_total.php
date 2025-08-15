<?php

use yii\db\Migration;

/**
 * Class m220409_153640_sales_retur_price_total
 */
class m220409_153640_sales_retur_price_total extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_retur_product_out', 'price', $this->decimal(16,2)->null());
        $this->addColumn('sales_retur_product_out', 'total', $this->decimal(16,2)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220409_153640_sales_retur_price_total cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220409_153640_sales_retur_price_total cannot be reverted.\n";

        return false;
    }
    */
}
