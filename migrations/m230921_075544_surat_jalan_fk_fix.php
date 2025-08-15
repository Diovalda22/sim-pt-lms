<?php

use yii\db\Migration;

/**
 * Class m230921_075544_surat_jalan_fk_fix
 */
class m230921_075544_surat_jalan_fk_fix extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk-surat_jalan-faktur_penjualan_id', 'surat_jalan');
        $this->addForeignKey(
            'fk-surat_jalan-faktur_penjualan_id',
            'surat_jalan',
            'faktur_penjualan_id',
            'faktur_penjualan',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->dropForeignKey('fk-surat_jalan_product-faktur_penjualan_item_id', 'surat_jalan_product');
        $this->addForeignKey(
            'fk-surat_jalan_product-faktur_penjualan_item_id',
            'surat_jalan_product',
            'faktur_penjualan_item_id',
            'faktur_penjualan_item',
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
        echo "m230921_075544_surat_jalan_fk_fix cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230921_075544_surat_jalan_fk_fix cannot be reverted.\n";

        return false;
    }
    */
}
