<?php

use yii\db\Migration;

/**
 * Class m240723_050312_contact_npwp_100
 */
class m240723_050312_contact_npwp_100 extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('contact', 'npwp', $this->string(100)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240723_050312_contact_npwp_100 cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240723_050312_contact_npwp_100 cannot be reverted.\n";

        return false;
    }
    */
}
