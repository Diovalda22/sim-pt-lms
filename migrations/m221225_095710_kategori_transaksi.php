<?php

use yii\db\Migration;

/**
 * Class m221225_095710_kategori_transaksi
 */
class m221225_095710_kategori_transaksi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameTable('kategori_pengeluaran', 'kategori_transaksi');
        $this->addColumn('kategori_transaksi', 'type', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_095710_kategori_transaksi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_095710_kategori_transaksi cannot be reverted.\n";

        return false;
    }
    */
}
