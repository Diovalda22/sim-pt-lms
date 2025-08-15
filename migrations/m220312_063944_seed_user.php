<?php

use app\models\User;
use yii\db\Migration;

/**
 * Class m220312_063944_seed_user
 */
class m220312_063944_seed_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // $admin = new User();
        // $admin->username = 'admin';
        // $admin->setPassword('admin');
        // $admin->auth_key = '';
        // $admin->access_token = '';
        // $admin->role = User::ROLE_ADMIN;
        // $admin->save();

        $this->insert('user', [
            'username' => 'admin',
            'password_hash' => Yii::$app->security->generatePasswordHash('admin'),
            'auth_key' => '',
            'access_token' => '',
            'role' => User::ROLE_ADMIN,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220312_063944_seed_user cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220312_063944_seed_user cannot be reverted.\n";

        return false;
    }
    */
}
