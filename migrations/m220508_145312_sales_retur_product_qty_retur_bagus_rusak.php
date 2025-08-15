<?php

use yii\db\Migration;

/**
 * Class m220508_145312_sales_retur_product_qty_retur_bagus_rusak
 */
class m220508_145312_sales_retur_product_qty_retur_bagus_rusak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_retur_product', 'qty_bagus', $this->decimal(16,2));
        $this->addColumn('sales_retur_product', 'qty_rusak', $this->decimal(16,2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220508_145312_sales_retur_product_qty_retur_bagus_rusak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220508_145312_sales_retur_product_qty_retur_bagus_rusak cannot be reverted.\n";

        return false;
    }
    */
}
