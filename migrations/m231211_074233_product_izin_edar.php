<?php

use yii\db\Migration;

/**
 * Class m231211_074233_product_izin_edar
 */
class m231211_074233_product_izin_edar extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'izin_edar', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231211_074233_product_izin_edar cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231211_074233_product_izin_edar cannot be reverted.\n";

        return false;
    }
    */
}
