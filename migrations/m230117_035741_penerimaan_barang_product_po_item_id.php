<?php

use yii\db\Migration;

/**
 * Class m230117_035741_penerimaan_barang_product_po_item_id
 */
class m230117_035741_penerimaan_barang_product_po_item_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang_product', 'purchase_order_item_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-penerimaan_barang_product-purchase_order_item_id',
            'penerimaan_barang_product',
            'purchase_order_item_id',
            'purchase_order_item',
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
        echo "m230117_035741_penerimaan_barang_product_po_item_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230117_035741_penerimaan_barang_product_po_item_id cannot be reverted.\n";

        return false;
    }
    */
}
