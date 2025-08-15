<?php

use yii\db\Migration;

/**
 * Class m221218_142239_product_gudang_id
 */
class m221218_142239_product_gudang_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'gudang_id', $this->integer()->notNull());
        $this->addForeignKey(
            'fk-product-gudang_id',
            'product',
            'gudang_id',
            'gudang',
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
        echo "m221218_142239_product_gudang_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221218_142239_product_gudang_id cannot be reverted.\n";

        return false;
    }
    */
}
