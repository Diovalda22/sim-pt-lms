<?php

use yii\db\Migration;

/**
 * Class m240304_111454_contact_note
 */
class m240304_111454_contact_note extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('contact', 'note', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240304_111454_contact_note cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240304_111454_contact_note cannot be reverted.\n";

        return false;
    }
    */
}
