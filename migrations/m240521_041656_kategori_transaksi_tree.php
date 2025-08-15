<?php

use yii\db\Migration;

/**
 * Class m240521_041656_kategori_transaksi_tree
 */
class m240521_041656_kategori_transaksi_tree extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('kategori_transaksi', 'parent_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-kategori_transaksi-parent_id',
            'kategori_transaksi',
            'parent_id',
            'kategori_transaksi',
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
        echo "m240521_041656_kategori_transaksi_tree cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240521_041656_kategori_transaksi_tree cannot be reverted.\n";

        return false;
    }
    */
}
