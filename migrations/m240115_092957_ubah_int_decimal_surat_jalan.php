<?php

use yii\db\Migration;

/**
 * Class m240115_092957_ubah_int_decimal_surat_jalan
 */
class m240115_092957_ubah_int_decimal_surat_jalan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('surat_jalan_product', 'qty_faktur_penjualan', $this->decimal(16,2)->defaultValue(0));
        $this->alterColumn('surat_jalan_product', 'qty_diterima', $this->decimal(16,2)->defaultValue(0));
        $this->alterColumn('surat_jalan_product', 'qty_sisa', $this->decimal(16,2)->defaultValue(0));
        $this->alterColumn('surat_jalan_product', 'qty_dikirim', $this->decimal(16,2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240115_092957_ubah_int_decimal_surat_jalan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240115_092957_ubah_int_decimal_surat_jalan cannot be reverted.\n";

        return false;
    }
    */
}
