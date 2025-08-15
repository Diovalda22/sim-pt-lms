<?php

use yii\db\Migration;

/**
 * Class m240110_134530_kas_is_bank
 */
class m240110_134530_kas_is_bank extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('kas', 'is_bank', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240110_134530_kas_is_bank cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240110_134530_kas_is_bank cannot be reverted.\n";

        return false;
    }
    */
}
