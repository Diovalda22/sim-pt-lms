<?php

use yii\db\Migration;

/**
 * Class m230719_044304_surat_jalan_faktur_penjualan_nullable
 */
class m230719_044304_surat_jalan_faktur_penjualan_nullable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk-surat_jalan-faktur_penjualan_id', 'surat_jalan');
        $this->alterColumn('surat_jalan', 'faktur_penjualan_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-surat_jalan-faktur_penjualan_id',
            'surat_jalan',
            'faktur_penjualan_id',
            'faktur_penjualan',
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
        echo "m230719_044304_surat_jalan_faktur_penjualan_nullable cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230719_044304_surat_jalan_faktur_penjualan_nullable cannot be reverted.\n";

        return false;
    }
    */
}
