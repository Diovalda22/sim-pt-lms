<?php

use yii\db\Migration;

/**
 * Class m230101_114325_penerimaan_barang_penerima
 */
class m230101_114325_penerimaan_barang_penerima extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang', 'nama_penerima', $this->char(200));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_114325_penerimaan_barang_penerima cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_114325_penerimaan_barang_penerima cannot be reverted.\n";

        return false;
    }
    */
}
