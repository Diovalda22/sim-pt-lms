<?php

use yii\db\Migration;

/**
 * Class m221225_082339_warehouse_transaction_ref_gudang
 */
class m221225_082339_warehouse_transaction_ref_gudang extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('warehouse_transaction', 'ref_gudang_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-warehouse_transaction',
            'warehouse_transaction',
            'ref_gudang_id',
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
        echo "m221225_082339_warehouse_transaction_ref_gudang cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_082339_warehouse_transaction_ref_gudang cannot be reverted.\n";

        return false;
    }
    */
}
