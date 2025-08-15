<?php

use yii\db\Migration;

/**
 * Class m231212_033756_surat_jalan_is_berpajak
 */
class m231212_033756_surat_jalan_is_berpajak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('surat_jalan', 'is_berpajak', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231212_033756_surat_jalan_is_berpajak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231212_033756_surat_jalan_is_berpajak cannot be reverted.\n";

        return false;
    }
    */
}
