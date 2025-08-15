<?php

use yii\db\Migration;

/**
 * Class m220312_155152_product_service
 */
class m220312_155152_product_service extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('sales_items', 'type');
        $this->addColumn('product', 'type', $this->integer()->defaultValue(0));

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220312_155152_product_service cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220312_155152_product_service cannot be reverted.\n";

        return false;
    }
    */
}
