<?php

use yii\db\Migration;

/**
 * Class m221225_145319_drop_purchase_payments
 */
class m221225_145319_drop_purchase_payments extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropTable('purchases_payment');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_145319_drop_purchase_payments cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_145319_drop_purchase_payments cannot be reverted.\n";

        return false;
    }
    */
}
