<?php

use yii\db\Migration;

/**
 * Class m230101_054152_faktur_pembelian_amount_paid
 */
class m230101_054152_faktur_pembelian_amount_paid extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_pembelian', 'amount_paid', $this->decimal(16,2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_054152_faktur_pembelian_amount_paid cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_054152_faktur_pembelian_amount_paid cannot be reverted.\n";

        return false;
    }
    */
}
