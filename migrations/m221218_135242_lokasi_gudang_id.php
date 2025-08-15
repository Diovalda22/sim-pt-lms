<?php

use yii\db\Migration;

/**
 * Class m221218_135242_lokasi_gudang_id
 */
class m221218_135242_lokasi_gudang_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('lokasi', 'gudang_id', $this->integer()->notNull());
        $this->addForeignKey(
            'fk-lokasi-gudang_id',
            'lokasi',
            'gudang_id',
            'gudang',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addColumn('lokasi', 'description', $this->text());
        $this->addColumn('lokasi', 'code', $this->char(200)->unique()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221218_135242_lokasi_gudang_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221218_135242_lokasi_gudang_id cannot be reverted.\n";

        return false;
    }
    */
}
