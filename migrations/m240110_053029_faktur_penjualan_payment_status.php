<?php

use yii\db\Migration;

/**
 * Class m240110_053029_faktur_penjualan_payment_status
 */
class m240110_053029_faktur_penjualan_payment_status extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan_payment', 'status', $this->integer()->defaultValue(0));
        $this->addColumn('faktur_pembelian_payment', 'status', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240110_053029_faktur_penjualan_payment_status cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240110_053029_faktur_penjualan_payment_status cannot be reverted.\n";

        return false;
    }
    */
}
