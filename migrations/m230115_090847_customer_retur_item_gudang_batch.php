<?php

use yii\db\Migration;

/**
 * Class m230115_090847_customer_retur_item_gudang_batch
 */
class m230115_090847_customer_retur_item_gudang_batch extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('customer_retur_item', 'ganti_gudang_id', $this->integer()->null());
        $this->addColumn('customer_retur_item', 'ganti_batch_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-customer_retur_item-ganti_gudang_id',
            'customer_retur_item',
            'ganti_gudang_id',
            'gudang',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-ganti_batch_id',
            'customer_retur_item',
            'ganti_batch_id',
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
        echo "m230115_090847_customer_retur_item_gudang_batch cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_090847_customer_retur_item_gudang_batch cannot be reverted.\n";

        return false;
    }
    */
}
