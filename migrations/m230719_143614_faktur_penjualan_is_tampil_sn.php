<?php

use yii\db\Migration;

/**
 * Class m230719_143614_faktur_penjualan_is_tampil_sn
 */
class m230719_143614_faktur_penjualan_is_tampil_sn extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan', 'is_tampil_sn', $this->integer()->defaultValue(1));
        $this->addColumn('surat_jalan', 'is_tampil_sn', $this->integer()->defaultValue(1));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230719_143614_faktur_penjualan_is_tampil_sn cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230719_143614_faktur_penjualan_is_tampil_sn cannot be reverted.\n";

        return false;
    }
    */
}
