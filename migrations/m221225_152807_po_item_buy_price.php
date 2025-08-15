<?php

use yii\db\Migration;

/**
 * Class m221225_152807_po_item_buy_price
 */
class m221225_152807_po_item_buy_price extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
            $this->renameColumn('purchase_order_item', 'buy_price', 'price');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_152807_po_item_buy_price cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_152807_po_item_buy_price cannot be reverted.\n";

        return false;
    }
    */
}
