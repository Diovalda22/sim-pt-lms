<?php

use yii\db\Migration;

/**
 * Class m221225_134934_transaksi_kas_no
 */
class m221225_134934_transaksi_kas_no extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('transaksi_kas', 'no', $this->char(30)->unique());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_134934_transaksi_kas_no cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_134934_transaksi_kas_no cannot be reverted.\n";

        return false;
    }
    */
}
