<?php

namespace app\models;

use yii\base\InvalidConfigException;
use yii\base\Model;

class GantiPasswordForm extends Model
{
    public $old_password;
    public $new_password;
    public $repeat_new_password;

    private User $_user;

    public function setUser(User $user)
    {
        $this->_user = $user;
    }

    public function rules()
    {
        return [
            [['old_password'], 'validateOldPassword'],
            [['old_password', 'new_password', 'repeat_new_password'], 'string', 'min' => 4],
            [['old_password', 'new_password', 'repeat_new_password'], 'required'],
            [['repeat_new_password'], 'compare', 'compareAttribute' => 'new_password']
        ];
    }

    public function attributeLabels()
    {
        return [
            'old_password'         => 'Password Lama',
            'new_password'         => 'Password Baru',
            'repeat_new_password' => 'Ulangi Password Baru',
        ];
    }

    public function attributeHints()
    {
        return [
            'old_password' => 'Masukan password lama Anda',
            'new_password' => 'Masukan password baru Anda. Minimal 4 karakter.',
            'repeat_new_password' => 'Konfirmasi password baru anda dengan memasukan ulang password baru anda.',
        ];
    }

    private function checkUser()
    {
        if (!$this->_user) {
            throw new InvalidConfigException('User wajid di isi. Gunakan $model->setUser($userModel); ');
        }
    }

    /**
     * @throws InvalidConfigException
     */
    public function validateOldPassword()
    {
        $this->checkUser();
        if (!$this->_user->validatePassword($this->old_password)) {
            $this->addError('old_password', 'Password lama tidak valid.');
        }
    }

    /**
     * @throws InvalidConfigException
     */
    public function save()
    {
        $this->checkUser();
        $this->_user->setPassword($this->new_password);
        return $this->_user->save();
    }

}