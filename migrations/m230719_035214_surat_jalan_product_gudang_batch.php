<?php

use yii\db\Migration;

/**
 * Class m230719_035214_surat_jalan_product_gudang_batch
 */
class m230719_035214_surat_jalan_product_gudang_batch extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('surat_jalan_product', 'gudang_id', $this->integer()->null());
        $this->addColumn('surat_jalan_product', 'batch_id', $this->integer()->null());


        $this->addForeignKey(
            'fk-surat_jalan_product-gudang_id',
            'surat_jalan_product',
            'gudang_id',
            'gudang',
            'id',
            'SET NULl',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-surat_jalan_product-batch_id',
            'surat_jalan_product',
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
        echo "m230719_035214_surat_jalan_product_gudang_batch cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230719_035214_surat_jalan_product_gudang_batch cannot be reverted.\n";

        return false;
    }
    */
}
