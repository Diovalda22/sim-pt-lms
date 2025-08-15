<?php

use yii\db\Migration;

/**
 * Class m240103_080933_penerimaan_barang_product_faktur_pembelian_item_id
 */
class m240103_080933_penerimaan_barang_product_faktur_pembelian_item_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang_product', 'faktur_pembelian_item_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-penerimaan_barang_product-faktur_pembelian_item_id',
            'penerimaan_barang_product',
            'faktur_pembelian_item_id',
            'faktur_pembelian_item',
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
        echo "m240103_080933_penerimaan_barang_product_faktur_pembelian_item_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240103_080933_penerimaan_barang_product_faktur_pembelian_item_id cannot be reverted.\n";

        return false;
    }
    */
}
