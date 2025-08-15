<?php

use yii\db\Migration;

/**
 * Class m230117_072701_supplier_retur_item_wh
 */
class m230117_072701_supplier_retur_item_wh extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('supplier_retur_item', 'gudang_id', $this->integer()->notNull());
        $this->addColumn('supplier_retur_item', 'batch_id', $this->integer()->notNull());
        $this->addColumn('supplier_retur_item', 'bagus_warehouse_transaction_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-supplier_retur_item-gudang_id',
            'supplier_retur_item',
            'gudang_id',
            'gudang',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-supplier_retur_item-batch_id',
            'supplier_retur_item',
            'batch_id',
            'batch',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-supplier_retur_item-bagus_warehouse_transaction_id',
            'supplier_retur_item',
            'bagus_warehouse_transaction_id',
            'warehouse_transaction',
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
        echo "m230117_072701_supplier_retur_item_wh cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230117_072701_supplier_retur_item_wh cannot be reverted.\n";

        return false;
    }
    */
}
