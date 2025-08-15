<?php

use yii\db\Migration;

/**
 * Class m230115_085200_remove_trans_kas
 */
class m230115_085200_remove_trans_kas extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk-customer_retur_item-transaksi_kas_id', 'customer_retur_item');
        $this->dropColumn('customer_retur_item', 'transaksi_kas_id');

        $this->addColumn('customer_retur','transaksi_kas_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-customer_retur-transaksi_kas_id',
            'customer_retur',
            'transaksi_kas_id',
            'transaksi_kas',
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
        echo "m230115_085200_remove_trans_kas cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_085200_remove_trans_kas cannot be reverted.\n";

        return false;
    }
    */
}
