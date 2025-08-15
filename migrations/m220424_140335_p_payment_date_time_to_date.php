<?php

use yii\db\Migration;

/**
 * Class m220424_140335_p_payment_date_time_to_date
 */
class m220424_140335_p_payment_date_time_to_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('purchases_payment', 'date_time', $this->date());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220424_140335_p_payment_date_time_to_date cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220424_140335_p_payment_date_time_to_date cannot be reverted.\n";

        return false;
    }
    */
}
