<?php

use yii\db\Migration;

/**
 * Class m220416_143652_sales_retur_sales_id_baru
 */
class m220416_143652_sales_retur_sales_id_baru extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_retur', 'sales_retur_id_baru', $this->integer()->null());
        $this->addForeignKey(
            'fk-sales_retur-sales_retur_id_baru',
            'sales_retur',
            'sales_retur_id_baru',
            'sales',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220416_143652_sales_retur_sales_id_baru cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220416_143652_sales_retur_sales_id_baru cannot be reverted.\n";

        return false;
    }
    */
}
