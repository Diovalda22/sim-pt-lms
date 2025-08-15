<?php

use yii\db\Migration;

/**
 * Class m230101_054346_faktur_pembelian_status_payment
 */
class m230101_054346_faktur_pembelian_status_payment extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_pembelian', 'status_payment', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_054346_faktur_pembelian_status_payment cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_054346_faktur_pembelian_status_payment cannot be reverted.\n";

        return false;
    }
    */
}
