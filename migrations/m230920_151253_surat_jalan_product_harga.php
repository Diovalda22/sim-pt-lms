<?php

use yii\db\Migration;

/**
 * Class m230920_151253_surat_jalan_product_harga
 */
class m230920_151253_surat_jalan_product_harga extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('surat_jalan_product', 'harga_beli', $this->decimal(16,2));
        $this->addColumn('surat_jalan_product', 'price', $this->decimal(16,2));
        $this->addColumn('surat_jalan_product', 'discount_percent', $this->decimal(16,2));
        $this->addColumn('surat_jalan_product', 'discount_total', $this->decimal(16,2));
        $this->addColumn('surat_jalan_product', 'price_after_discount', $this->decimal(16,2));
        $this->addColumn('surat_jalan_product', 'amount', $this->decimal(16,2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230920_151253_surat_jalan_product_harga cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230920_151253_surat_jalan_product_harga cannot be reverted.\n";

        return false;
    }
    */
}
