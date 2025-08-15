<?php

use yii\db\Migration;

/**
 * Class m230122_132442_penerimaan_barang_product_sn_exp
 */
class m230122_132442_penerimaan_barang_product_sn_exp extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang_product', 'serial_number', $this->char(50)->null());
        $this->addColumn('penerimaan_barang_product', 'expired_date', $this->date()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230122_132442_penerimaan_barang_product_sn_exp cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230122_132442_penerimaan_barang_product_sn_exp cannot be reverted.\n";

        return false;
    }
    */
}
