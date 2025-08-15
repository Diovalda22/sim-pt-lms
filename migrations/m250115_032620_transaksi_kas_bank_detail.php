<?php

use yii\db\Migration;

/**
 * Class m250115_032620_transaksi_kas_bank_detail
 */
class m250115_032620_transaksi_kas_bank_detail extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('transaksi_kas', 'bank_nama', $this->string()->null());
        $this->addColumn('transaksi_kas', 'bank_no_rekening', $this->string()->null());
        $this->addColumn('transaksi_kas', 'bank_nama_pemilik', $this->string()->null());
        $this->addColumn('transaksi_kas', 'bank_referensi', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250115_032620_transaksi_kas_bank_detail cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250115_032620_transaksi_kas_bank_detail cannot be reverted.\n";

        return false;
    }
    */
}
