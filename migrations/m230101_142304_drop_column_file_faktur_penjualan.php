<?php

use yii\db\Migration;

/**
 * Class m230101_142304_drop_column_file_faktur_penjualan
 */
class m230101_142304_drop_column_file_faktur_penjualan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('faktur_penjualan', 'file');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_142304_drop_column_file_faktur_penjualan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_142304_drop_column_file_faktur_penjualan cannot be reverted.\n";

        return false;
    }
    */
}
