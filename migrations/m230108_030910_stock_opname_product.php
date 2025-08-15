<?php

use yii\db\Migration;

/**
 * Class m230108_030910_stock_opname_product
 */
class m230108_030910_stock_opname_product extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('stock_opname_product', 'stock_opname_id', $this->integer()->notNull());

        $this->addForeignKey(
            'fk-stock_opname_product-stock_opname_id',
            'stock_opname_product',
            'stock_opname_id',
            'stock_opname',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230108_030910_stock_opname_product cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230108_030910_stock_opname_product cannot be reverted.\n";

        return false;
    }
    */
}
