<?php

use yii\db\Migration;

/**
 * Class m230115_122820_customer_retur_item_catatan
 */
class m230115_122820_customer_retur_item_catatan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('customer_retur_item', 'catatan', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230115_122820_customer_retur_item_catatan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_122820_customer_retur_item_catatan cannot be reverted.\n";

        return false;
    }
    */
}
