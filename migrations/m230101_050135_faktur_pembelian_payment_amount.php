<?php

use yii\db\Migration;

/**
 * Class m230101_050135_faktur_pembelian_payment_amount
 */
class m230101_050135_faktur_pembelian_payment_amount extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_pembelian_payment', 'amount', $this->decimal(16,2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_050135_faktur_pembelian_payment_amount cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_050135_faktur_pembelian_payment_amount cannot be reverted.\n";

        return false;
    }
    */
}
