<?php

use yii\db\Migration;

/**
 * Class m230920_170937_penerimaan_barang_product_tanggal_produksi_no_izin_edar
 */
class m230920_170937_penerimaan_barang_product_tanggal_produksi_no_izin_edar extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang_product', 'no_izin_edar', $this->char(200)->null());
        $this->addColumn('penerimaan_barang_product', 'tanggal_produksi', $this->date()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230920_170937_penerimaan_barang_product_tanggal_produksi_no_izin_edar cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230920_170937_penerimaan_barang_product_tanggal_produksi_no_izin_edar cannot be reverted.\n";

        return false;
    }
    */
}
