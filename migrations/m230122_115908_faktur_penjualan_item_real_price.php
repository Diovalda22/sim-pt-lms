<?php

use yii\db\Migration;

/**
 * Class m230122_115908_faktur_penjualan_item_real_price
 */
class m230122_115908_faktur_penjualan_item_real_price extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan_item', 'price_after_discount', $this->decimal(16,2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230122_115908_faktur_penjualan_item_real_price cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230122_115908_faktur_penjualan_item_real_price cannot be reverted.\n";

        return false;
    }
    */
}
