<?php

use yii\db\Migration;

/**
 * Class m230101_143026_faktur_penjualan_jenis_pajak_id
 */
class m230101_143026_faktur_penjualan_jenis_pajak_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan', 'jenis_pajak_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-faktur_penjualan-jenis_pajak_id',
            'faktur_penjualan',
            'jenis_pajak_id',
            'jenis_pajak',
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
        echo "m230101_143026_faktur_penjualan_jenis_pajak_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_143026_faktur_penjualan_jenis_pajak_id cannot be reverted.\n";

        return false;
    }
    */
}
