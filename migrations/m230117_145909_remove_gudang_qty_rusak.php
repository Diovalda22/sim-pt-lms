<?php

use yii\db\Migration;

/**
 * Class m230117_145909_remove_gudang_qty_rusak
 */
class m230117_145909_remove_gudang_qty_rusak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('gudang', 'qty_rusak');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230117_145909_remove_gudang_qty_rusak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230117_145909_remove_gudang_qty_rusak cannot be reverted.\n";

        return false;
    }
    */
}
