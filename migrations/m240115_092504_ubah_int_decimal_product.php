<?php

use yii\db\Migration;

/**
 * Class m240115_092504_ubah_int_decimal_product
 */
class m240115_092504_ubah_int_decimal_product extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('penerimaan_barang_product', 'qty_purchase_order', $this->decimal(16,2)->defaultValue(0));
        $this->alterColumn('penerimaan_barang_product', 'qty_diterima', $this->decimal(16,2)->defaultValue(0));
        $this->alterColumn('penerimaan_barang_product', 'qty_sisa', $this->decimal(16,2)->defaultValue(0));

        $this->alterColumn('faktur_penjualan_item', 'qty', $this->decimal(16,2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240115_092504_ubah_int_decimal_product cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240115_092504_ubah_int_decimal_product cannot be reverted.\n";

        return false;
    }
    */
}
