<?php

use yii\db\Migration;

/**
 * Class m240528_025533_surat_jalan_type
 */
class m240528_025533_surat_jalan_type extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('surat_jalan', 'type', $this->string()->defaultValue('Jual')->after('status'));
        $this->createIndex('idx-surat_jalan-type', 'surat_jalan', 'type');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240528_025533_surat_jalan_type cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240528_025533_surat_jalan_type cannot be reverted.\n";

        return false;
    }
    */
}
