<?php

use yii\db\Migration;

/**
 * Class m240103_080156_penerimaan_barang_faktur_pembelian_id
 */
class m240103_080156_penerimaan_barang_faktur_pembelian_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang','faktur_pembelian_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-penerimaan_barang-faktur_pembelian_id',
            'penerimaan_barang',
            'faktur_pembelian_id',
            'faktur_pembelian',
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
        echo "m240103_080156_penerimaan_barang_faktur_pembelian_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240103_080156_penerimaan_barang_faktur_pembelian_id cannot be reverted.\n";

        return false;
    }
    */
}
