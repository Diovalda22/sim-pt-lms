<?php

use yii\db\Migration;

/**
 * Class m240521_042408_kategori_transaksi_code
 */
class m240521_042408_kategori_transaksi_code extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('kategori_transaksi', 'code', $this->string()->null());
        $this->createIndex('idx-kategori_transaksi-code', 'kategori_transaksi', 'code', true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240521_042408_kategori_transaksi_code cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240521_042408_kategori_transaksi_code cannot be reverted.\n";

        return false;
    }
    */
}
