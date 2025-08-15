<?php

use yii\db\Migration;

/**
 * Class m230108_080130_sowh_remove_column
 */
class m230108_080130_sowh_remove_column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('stock_opname_wh_transaction', 'is_lost');
        $this->dropColumn('stock_opname_wh_transaction', 'is_damaged');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230108_080130_sowh_remove_column cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230108_080130_sowh_remove_column cannot be reverted.\n";

        return false;
    }
    */
}
