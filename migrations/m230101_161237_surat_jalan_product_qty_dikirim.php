<?php

use yii\db\Migration;

/**
 * Class m230101_161237_surat_jalan_product_qty_dikirim
 */
class m230101_161237_surat_jalan_product_qty_dikirim extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('surat_jalan_product', 'qty_dikirim', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_161237_surat_jalan_product_qty_dikirim cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_161237_surat_jalan_product_qty_dikirim cannot be reverted.\n";

        return false;
    }
    */
}
