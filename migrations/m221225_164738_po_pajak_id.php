<?php

use yii\db\Migration;

/**
 * Class m221225_164738_po_pajak_id
 */
class m221225_164738_po_pajak_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('purchase_order', 'jenis_pajak_id', $this->integer()->null());
        $this->addForeignKey(
            'fk-purchase_order-jenis_pajak_id',
            'purchase_order',
            'jenis_pajak_id',
            'jenis_pajak',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->dropColumn('purchase_order','pajak_jenis');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_164738_po_pajak_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_164738_po_pajak_id cannot be reverted.\n";

        return false;
    }
    */
}
