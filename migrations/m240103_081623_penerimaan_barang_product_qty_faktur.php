<?php

use yii\db\Migration;

/**
 * Class m240103_081623_penerimaan_barang_product_qty_faktur
 */
class m240103_081623_penerimaan_barang_product_qty_faktur extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang_product', 'qty_faktur', $this->decimal(16,2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240103_081623_penerimaan_barang_product_qty_faktur cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240103_081623_penerimaan_barang_product_qty_faktur cannot be reverted.\n";

        return false;
    }
    */
}
