<?php

use yii\db\Migration;

/**
 * Class m230719_032826_user_yii_mimin
 */
class m230719_032826_user_yii_mimin extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user', 'status', $this->integer()->null());
        $this->addColumn('user', 'created_at', $this->integer()->null());
        $this->addColumn('user', 'updated_at', $this->integer()->null());
        $this->addColumn('user', 'email', $this->char(200)->null());
        $this->addColumn('user', 'password_reset_token', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230719_032826_user_yii_mimin cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230719_032826_user_yii_mimin cannot be reverted.\n";

        return false;
    }
    */
}
