<?php

use yii\db\Migration;

/**
 * Class m230115_092933_customer_retur_kas_id
 */
class m230115_092933_customer_retur_kas_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('customer_retur', 'kas_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-customer_retur-kas_id',
            'customer_retur',
            'kas_id',
            'kas',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230115_092933_customer_retur_kas_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_092933_customer_retur_kas_id cannot be reverted.\n";

        return false;
    }
    */
}
