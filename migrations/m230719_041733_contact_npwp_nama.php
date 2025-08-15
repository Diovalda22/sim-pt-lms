<?php

use yii\db\Migration;

/**
 * Class m230719_041733_contact_npwp_nama
 */
class m230719_041733_contact_npwp_nama extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('contact', 'npwp_nama', $this->char(200)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230719_041733_contact_npwp_nama cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230719_041733_contact_npwp_nama cannot be reverted.\n";

        return false;
    }
    */
}
