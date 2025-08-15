<?php

use yii\db\Migration;

/**
 * Class m231212_081625_faktur_pembelian_item_product_nullable
 */
class m231212_081625_faktur_pembelian_item_product_nullable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->dropForeignKey('fk-faktur_pembelian_item-product_id', 'faktur_pembelian_item');
        $this->alterColumn('faktur_pembelian_item', 'product_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-faktur_pembelian_item-product_id',
            'faktur_pembelian_item',
            'product_id',
            'product',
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
        echo "m231212_081625_faktur_pembelian_item_product_nullable cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231212_081625_faktur_pembelian_item_product_nullable cannot be reverted.\n";

        return false;
    }
    */
}
