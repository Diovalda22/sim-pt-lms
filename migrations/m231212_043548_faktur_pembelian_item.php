<?php

use yii\db\Migration;

/**
 * Class m231212_043548_faktur_pembelian_item
 */
class m231212_043548_faktur_pembelian_item extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('faktur_pembelian_item', [
            'id'=>$this->primaryKey(),
            'faktur_pembelian_id'=>$this->integer()->notNull(),
            'purchase_order_item_id'=>$this->integer()->null(),
            'product_id'=>$this->integer()->notNull(),
            'text'=>$this->text(),
            'qty'=>$this->decimal(16,2),
            'price'=>$this->decimal(16,2),
            'discount'=>$this->decimal(16,2),
            'price_after_discount'=>$this->decimal(16,2),
            'total'=>$this->decimal(16,2),
        ]);

        $this->addForeignKey(
            'fk-faktur_pembelian_item-faktur_pembelian_id',
            'faktur_pembelian_item',
            'faktur_pembelian_id',
            'faktur_pembelian',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-faktur_pembelian_item-product_id',
            'faktur_pembelian_item',
            'product_id',
            'product',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-faktur_pembelian_item-purchase_order_item_id',
            'faktur_pembelian_item',
            'purchase_order_item_id',
            'purchase_order_item',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->addColumn('purchase_order_item', 'discount', $this->decimal(16,2));
        $this->addColumn('purchase_order_item', 'price_after_discount', $this->decimal(16,2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231212_043548_faktur_pembelian_item cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231212_043548_faktur_pembelian_item cannot be reverted.\n";

        return false;
    }
    */
}
