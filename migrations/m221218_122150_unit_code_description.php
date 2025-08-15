<?php

use yii\db\Migration;

/**
 * Class m221218_122150_unit_code_description
 */
class m221218_122150_unit_code_description extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('unit', 'code', $this->char(200)->unique());
        $this->addColumn('unit', 'description', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221218_122150_unit_code_description cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221218_122150_unit_code_description cannot be reverted.\n";

        return false;
    }
    */
}
