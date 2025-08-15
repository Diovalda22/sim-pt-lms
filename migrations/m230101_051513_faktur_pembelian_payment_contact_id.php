<?php

use yii\db\Migration;

/**
 * Class m230101_051513_faktur_pembelian_payment_contact_id
 */
class m230101_051513_faktur_pembelian_payment_contact_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_pembelian_payment', 'contact_id', $this->integer()->notNull());
        $this->addForeignKey(
            'fk-faktur_pembelian_payment-contact_id',
            'faktur_pembelian_payment',
            'contact_id',
            'contact',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_051513_faktur_pembelian_payment_contact_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_051513_faktur_pembelian_payment_contact_id cannot be reverted.\n";

        return false;
    }
    */
}
