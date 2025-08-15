<?php

use yii\db\Migration;

/**
 * Class m221225_101829_transaksi_klas_kategori_pengeluaran_kategori_transaksi
 */
class m221225_101829_transaksi_klas_kategori_pengeluaran_kategori_transaksi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk-transaksi_kas-kategori_pengeluaran_id', 'transaksi_kas');
        $this->renameColumn('transaksi_kas', 'kategori_pengeluaran_id', 'kategori_transaksi_id');
        $this->addForeignKey(
            'fk-transaksi_kas-kategori_transaksi_id',
            'transaksi_kas',
            'kategori_transaksi_id',
            'kategori_transaksi',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->dropColumn('transaksi_kas', 'is_pengeluaran');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_101829_transaksi_klas_kategori_pengeluaran_kategori_transaksi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_101829_transaksi_klas_kategori_pengeluaran_kategori_transaksi cannot be reverted.\n";

        return false;
    }
    */
}
