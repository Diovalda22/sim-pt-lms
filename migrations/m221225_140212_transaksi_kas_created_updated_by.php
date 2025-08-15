<?php

use yii\db\Migration;

/**
 * Class m221225_140212_transaksi_kas_created_updated_by
 */
class m221225_140212_transaksi_kas_created_updated_by extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('transaksi_kas', 'created_by', $this->integer()->null());
        $this->alterColumn('transaksi_kas', 'updated_by', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_140212_transaksi_kas_created_updated_by cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_140212_transaksi_kas_created_updated_by cannot be reverted.\n";

        return false;
    }
    */
}
