<?php

use yii\db\Migration;

/**
 * Class m220723_144739_product_multi_price
 */
class m220723_144739_product_multi_price extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('product_harga_grosir', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'min_quantity' => $this->integer(),
            'max_quanitty' => $this->integer(),
            'price' => $this->decimal(16, 2)
        ]);

        $this->addForeignKey(
            'fk-product_harga_grosir-product_id',
            'product_harga_grosir',
            'product_id',
            'product',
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
        echo "m220723_144739_product_multi_price cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220723_144739_product_multi_price cannot be reverted.\n";

        return false;
    }
    */
}
