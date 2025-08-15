<?php

use yii\db\Migration;

/**
 * Class m231212_034750_surat_jalan_is_show_izin_edar
 */
class m231212_034750_surat_jalan_is_show_izin_edar extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('surat_jalan_product', 'is_tampil_izin_edar', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231212_034750_surat_jalan_is_show_izin_edar cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231212_034750_surat_jalan_is_show_izin_edar cannot be reverted.\n";

        return false;
    }
    */
}
