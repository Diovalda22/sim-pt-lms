<?php

use yii\db\Migration;

/**
 * Class m230117_100223_supplier_retur_item_wh_trans_rusak
 */
class m230117_100223_supplier_retur_item_wh_trans_rusak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('supplier_retur_item', 'warehouse_transaction_rusak_id', $this->bigInteger()->null());
        $this->addForeignKey(
            'fk-supplier_retur_item-warehouse_transaction_rusak_id',
            'supplier_retur_item',
            'warehouse_transaction_rusak_id',
            'warehouse_transaction_rusak',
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
        echo "m230117_100223_supplier_retur_item_wh_trans_rusak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230117_100223_supplier_retur_item_wh_trans_rusak cannot be reverted.\n";

        return false;
    }
    */
}
