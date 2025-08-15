<?php

use yii\db\Migration;

/**
 * Class m220507_115058_sales_retur_product_sales_item_id
 */
class m220507_115058_sales_retur_product_sales_item_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_retur_product', 'sales_items_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-sales_retur_product-sales_items_id',
            'sales_retur_product',
            'sales_items_id',
            'sales_items',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220507_115058_sales_retur_product_sales_item_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220507_115058_sales_retur_product_sales_item_id cannot be reverted.\n";

        return false;
    }
    */
}
