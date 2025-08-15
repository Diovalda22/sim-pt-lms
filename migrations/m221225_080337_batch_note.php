<?php

use yii\db\Migration;

/**
 * Class m221225_080337_batch_note
 */
class m221225_080337_batch_note extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('batch', 'note', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_080337_batch_note cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_080337_batch_note cannot be reverted.\n";

        return false;
    }
    */
}
