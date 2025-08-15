<?php

use yii\db\Migration;

/**
 * Class m230101_105847_penerimaan_barang_gudang_id
 */
class m230101_105847_penerimaan_barang_gudang_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang', 'gudang_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-penerimaan_barang-gudang_id',
            'penerimaan_barang',
            'gudang_id',
            'gudang',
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
        echo "m230101_105847_penerimaan_barang_gudang_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_105847_penerimaan_barang_gudang_id cannot be reverted.\n";

        return false;
    }
    */
}
