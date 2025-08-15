<?php

use yii\db\Migration;

/**
 * Class m221225_144421_purchases_no
 */
class m221225_144421_purchases_no extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->renameTable('purchases', 'purchase_order');
        $this->renameTable('purchases_items', 'purchase_order_item');
        $this->dropForeignKey('fk-purchases_items-purchases_id', 'purchase_order_item');
        $this->renameColumn('purchase_order_item', 'purchases_id', 'purchase_order_id');
        $this->addForeignKey(
            'fk-purchase_order_item-purchase_order_id',
            'purchase_order_item',
            'purchase_order_id',
            'purchase_order',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->dropForeignKey('fk-purchases_item-warehouse_transaction_id', 'purchase_order_item');
        $this->dropColumn('purchase_order_item', 'warehouse_transaction_id');
        $this->dropColumn('purchase_order', 'payment_status');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_144421_purchases_no cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_144421_purchases_no cannot be reverted.\n";

        return false;
    }
    */
}
