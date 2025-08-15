<?php

use yii\db\Migration;

/**
 * Class m230115_073956_batch_harga_beli
 */
class m230115_073956_batch_harga_beli extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('batch', 'harga_beli', $this->decimal(16,2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230115_073956_batch_harga_beli cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_073956_batch_harga_beli cannot be reverted.\n";

        return false;
    }
    */
}
