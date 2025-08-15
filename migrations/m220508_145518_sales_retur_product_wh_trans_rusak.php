<?php

use yii\db\Migration;

/**
 * Class m220508_145518_sales_retur_product_wh_trans_rusak
 */
class m220508_145518_sales_retur_product_wh_trans_rusak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_retur_product', 'warehouse_transaction_id_rusak', $this->integer()->null());
        $this->addForeignKey(
            'fk-sales_retur_product-warehouse_transaction_id_rusak',
            'sales_retur_product',
            'warehouse_transaction_id_rusak',
            'warehouse_transaction',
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
        echo "m220508_145518_sales_retur_product_wh_trans_rusak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220508_145518_sales_retur_product_wh_trans_rusak cannot be reverted.\n";

        return false;
    }
    */
}
