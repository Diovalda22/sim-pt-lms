<?php

use yii\db\Migration;

/**
 * Class m230101_164301_surat_jalan_product_faktur_item
 */
class m230101_164301_surat_jalan_product_faktur_item extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('surat_jalan_product', 'faktur_penjualan_item_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-surat_jalan_product-faktur_penjualan_item_id',
            'surat_jalan_product',
            'faktur_penjualan_item_id',
            'faktur_penjualan_item',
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
        echo "m230101_164301_surat_jalan_product_faktur_item cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_164301_surat_jalan_product_faktur_item cannot be reverted.\n";

        return false;
    }
    */
}
