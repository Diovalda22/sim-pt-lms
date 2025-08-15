<?php

use yii\db\Migration;

/**
 * Class m230107_151128_product_is_locked
 */
class m230107_151128_product_is_locked extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'is_locked', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230107_151128_product_is_locked cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230107_151128_product_is_locked cannot be reverted.\n";

        return false;
    }
    */
}
