<?php

use yii\db\Migration;

/**
 * Class m221225_134417_transaksi_kas_is_deposit
 */
class m221225_134417_transaksi_kas_is_deposit extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('transaksi_kas', 'is_deposit', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_134417_transaksi_kas_is_deposit cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_134417_transaksi_kas_is_deposit cannot be reverted.\n";

        return false;
    }
    */
}
