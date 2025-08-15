<?php

use yii\db\Migration;

/**
 * Class m221225_142240_jenis_pajak
 */
class m221225_142240_jenis_pajak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('jenis_pajak', [
            'id'=>$this->primaryKey(),
            'name'=>$this->char(200)->notNull(),
            'tax'=>$this->decimal(16,2)->notNull(),
            'note'=>$this->text()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_142240_jenis_pajak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_142240_jenis_pajak cannot be reverted.\n";

        return false;
    }
    */
}
