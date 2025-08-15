<?php

use yii\db\Migration;

/**
 * Class m231213_230051_product_nie
 */
class m231213_230051_product_nie extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'tanggal_terbit_izin_edar', $this->date()->null());
        $this->addColumn('product', 'tanggal_berlaku_izin_edar', $this->date()->null());
        $this->addColumn('product', 'pemilik_izin_edar', $this->string()->null());
        $this->addColumn('product', 'pabrik', $this->string()->null());
        $this->addColumn('product', 'cat', $this->string()->null());
        $this->addColumn('product', 'supplier', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231213_230051_product_nie cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231213_230051_product_nie cannot be reverted.\n";

        return false;
    }
    */
}
