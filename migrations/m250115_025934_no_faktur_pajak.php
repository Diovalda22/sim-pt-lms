<?php

use yii\db\Migration;

/**
 * Class m250115_025934_no_faktur_pajak
 */
class m250115_025934_no_faktur_pajak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('faktur_pembelian', 'no_faktur_pajak', $this->string()->null()->after('no'));
        $this->addColumn('faktur_penjualan', 'no_faktur_pajak', $this->string()->null()->after('no'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250115_025934_no_faktur_pajak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250115_025934_no_faktur_pajak cannot be reverted.\n";

        return false;
    }
    */
}
