<?php

use yii\db\Migration;

/**
 * Class m230108_092723_sop_batch_archive
 */
class m230108_092723_sop_batch_archive extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('stock_opname_product', 'is_batch_archived', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230108_092723_sop_batch_archive cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230108_092723_sop_batch_archive cannot be reverted.\n";

        return false;
    }
    */
}
