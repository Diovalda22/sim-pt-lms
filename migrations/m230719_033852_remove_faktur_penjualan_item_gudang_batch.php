<?php

use yii\db\Migration;

/**
 * Class m230719_033852_remove_faktur_penjualan_item_gudang_batch
 */
class m230719_033852_remove_faktur_penjualan_item_gudang_batch extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk-faktur_penjualan_item-gudang_id', 'faktur_penjualan_item');
        $this->dropForeignKey('fk-faktur_penjualan_item-batch_id', 'faktur_penjualan_item');

        $this->dropColumn('faktur_penjualan_item', 'gudang_id');
        $this->dropColumn('faktur_penjualan_item', 'batch_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230719_033852_remove_faktur_penjualan_item_gudang_batch cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230719_033852_remove_faktur_penjualan_item_gudang_batch cannot be reverted.\n";

        return false;
    }
    */
}
