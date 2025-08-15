<?php

use yii\db\Migration;

/**
 * Class m230115_074205_penerimaan_barang_product_batch_id
 */
class m230115_074205_penerimaan_barang_product_batch_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang_product', 'batch_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-penerimaan_barang_product-batch_id',
            'penerimaan_barang_product',
            'batch_id',
            'batch',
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
        echo "m230115_074205_penerimaan_barang_product_batch_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_074205_penerimaan_barang_product_batch_id cannot be reverted.\n";

        return false;
    }
    */
}
