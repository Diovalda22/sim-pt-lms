<?php

use yii\db\Migration;

/**
 * Class m230107_141321_transaksi_kas_contact_id
 */
class m230107_141321_transaksi_kas_contact_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('transaksi_kas', 'contact_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-transaksi_kas-contact_id',
            'transaksi_kas',
            'contact_id',
            'contact',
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
        echo "m230107_141321_transaksi_kas_contact_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230107_141321_transaksi_kas_contact_id cannot be reverted.\n";

        return false;
    }
    */
}
