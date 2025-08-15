<?php

use yii\db\Migration;

/**
 * Class m221225_064832_contact_info
 */
class m221225_064832_contact_info extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('contact', 'npwp', $this->char(30));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_064832_contact_info cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_064832_contact_info cannot be reverted.\n";

        return false;
    }
    */
}
