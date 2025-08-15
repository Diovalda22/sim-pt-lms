<?php

use yii\db\Migration;

/**
 * Class m221229_141252_purchase_order_note
 */
class m221229_141252_purchase_order_note extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('purchase_order', 'note', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221229_141252_purchase_order_note cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221229_141252_purchase_order_note cannot be reverted.\n";

        return false;
    }
    */
}
