<?php

use yii\db\Migration;

/**
 * Class m220507_161459_option
 */
class m220507_161459_option extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('option', [
            'id'=>$this->primaryKey(),
            'name'=>$this->char(200),
            'value'=>$this->text()
        ]);

        $this->batchInsert('option', [
            'name',
            'value'
        ], [
            ['method-cash-kas_id', null],
            ['method-transfer-kas_id', null],
            ['method-transfer_edc-kas_id', null],
            ['method-transfer_qris-kas_id', null],
            ['method-giro-kas_id', null],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220507_161459_option cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220507_161459_option cannot be reverted.\n";

        return false;
    }
    */
}
