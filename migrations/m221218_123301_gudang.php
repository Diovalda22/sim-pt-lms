<?php

use yii\db\Migration;

/**
 * Class m221218_123301_gudang
 */
class m221218_123301_gudang extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('gudang', [
            'id'=>$this->primaryKey(),
            'code'=>$this->char(200)->unique(),
            'name'=>$this->char(200)->notNull(),
            'description'=>$this->text(),
            'alamat'=>$this->text(),
            'penanggung_jawab'=>$this->text(),
            'no_hp'=>$this->char(30)
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221218_123301_gudang cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221218_123301_gudang cannot be reverted.\n";

        return false;
    }
    */
}
