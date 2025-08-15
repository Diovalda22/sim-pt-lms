<?php

use yii\db\Migration;

/**
 * Class m230101_050318_faktur_pembelian_payment_attr
 */
class m230101_050318_faktur_pembelian_payment_attr extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_pembelian_payment', 'created_at', $this->dateTime()->null());
        $this->addColumn('faktur_pembelian_payment', 'updated_at', $this->dateTime()->null());
        $this->addColumn('faktur_pembelian_payment', 'created_by', $this->integer()->null());
        $this->addColumn('faktur_pembelian_payment', 'updated_by', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_050318_faktur_pembelian_payment_attr cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_050318_faktur_pembelian_payment_attr cannot be reverted.\n";

        return false;
    }
    */
}
