<?php

use yii\db\Migration;

/**
 * Class m240121_124942_faktur_pembelian_ongkir
 */
class m240121_124942_faktur_pembelian_ongkir extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_pembelian', 'ongkir', $this->decimal(19, 2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240121_124942_faktur_pembelian_ongkir cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240121_124942_faktur_pembelian_ongkir cannot be reverted.\n";

        return false;
    }
    */
}
