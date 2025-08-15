<?php

use yii\db\Migration;

/**
 * Class m230101_103531_penerimaan_barang_status
 */
class m230101_103531_penerimaan_barang_status extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('penerimaan_barang', 'status', $this->integer()->notNull()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_103531_penerimaan_barang_status cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_103531_penerimaan_barang_status cannot be reverted.\n";

        return false;
    }
    */
}
