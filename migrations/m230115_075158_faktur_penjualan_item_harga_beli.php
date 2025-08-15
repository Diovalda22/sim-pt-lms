<?php

use yii\db\Migration;

/**
 * Class m230115_075158_faktur_penjualan_item_harga_beli
 */
class m230115_075158_faktur_penjualan_item_harga_beli extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_penjualan_item', 'harga_beli', $this->decimal(16,2)->defaultValue(0));
        $this->addColumn('faktur_penjualan_item', 'hpp', $this->decimal(16,2)->defaultValue(0));
        $this->addColumn('faktur_penjualan_item', 'laba_kotor', $this->decimal(16,2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230115_075158_faktur_penjualan_item_harga_beli cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_075158_faktur_penjualan_item_harga_beli cannot be reverted.\n";

        return false;
    }
    */
}
