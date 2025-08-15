<?php

use yii\db\Migration;

/**
 * Class m231212_081430_faktur_pembelian_contact_id_nullable
 */
class m231212_081430_faktur_pembelian_contact_id_nullable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk-faktur_pembelian-contact_id', 'faktur_pembelian');
        $this->alterColumn('faktur_pembelian', 'contact_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-faktur_pembelian-contact_id',
            'faktur_pembelian',
            'contact_id',
            'contact',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231212_081430_faktur_pembelian_contact_id_nullable cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231212_081430_faktur_pembelian_contact_id_nullable cannot be reverted.\n";

        return false;
    }
    */
}
