<?php

use yii\db\Migration;

/**
 * Class m230122_080650_faktur_penjualan_item_diskon
 */
class m230122_080650_faktur_penjualan_item_diskon extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan_item', 'discount_percent', $this->decimal(5,2)->defaultValue(0));
        $this->addColumn('faktur_penjualan_item', 'discount_total', $this->decimal(16,2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230122_080650_faktur_penjualan_item_diskon cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230122_080650_faktur_penjualan_item_diskon cannot be reverted.\n";

        return false;
    }
    */
}
