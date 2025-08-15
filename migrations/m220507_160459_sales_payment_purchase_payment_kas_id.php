<?php

use yii\db\Migration;

/**
 * Class m220507_160459_sales_payment_purchase_payment_kas_id
 */
class m220507_160459_sales_payment_purchase_payment_kas_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales_payment', 'kas_id', $this->integer()->null());
        $this->addColumn('purchases_payment', 'kas_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-sales_payment-kas_id',
            'sales_payment',
            'kas_id',
            'kas',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-purchases_payment-kas_id',
            'purchases_payment',
            'kas_id',
            'kas',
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
        echo "m220507_160459_sales_payment_purchase_payment_kas_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220507_160459_sales_payment_purchase_payment_kas_id cannot be reverted.\n";

        return false;
    }
    */
}
