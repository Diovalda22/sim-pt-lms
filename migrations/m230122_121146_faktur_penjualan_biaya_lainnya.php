<?php

use yii\db\Migration;

/**
 * Class m230122_121146_faktur_penjualan_biaya_lainnya
 */
class m230122_121146_faktur_penjualan_biaya_lainnya extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan', 'total_item', $this->decimal(16,2)->defaultValue(0));
        $this->addColumn('faktur_penjualan', 'biaya_lainnya', $this->decimal(16,2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230122_121146_faktur_penjualan_biaya_lainnya cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230122_121146_faktur_penjualan_biaya_lainnya cannot be reverted.\n";

        return false;
    }
    */
}
