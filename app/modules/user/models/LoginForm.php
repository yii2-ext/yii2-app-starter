<?php

declare(strict_types=1);

namespace app\modules\user\models;

use Yii;
use yii\base\Model;

/**
 * Login form
 */
class LoginForm extends Model
{
    public string $username = '';
    public string $password = '';
    public bool $rememberMe = true;

    private User|null $_user = null;

    /**
     * @return array<int, mixed>
     */
    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    /**
     * @param array<string, mixed>|null $params
     */
    public function validatePassword(string $attribute, array|null $params = null): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            $passwordIsValid = $user === null
                ? User::verifyPasswordAgainstDummyHash($this->password)
                : $user->validatePassword($this->password);

            if (!$passwordIsValid) {
                $this->addError($attribute, Yii::t('app', 'Incorrect username or password.'));
            }
        }
    }

    public function login(): bool
    {
        if ($this->validate()) {
            $user = $this->getUser();
            if ($user === null) {
                return false;
            }

            if ($user->needsPasswordRehash()) {
                // The password is already verified, only the stored hash is upgraded to the current algorithm.
                $user->setPassword($this->password);
                User::withoutQueryLogging(static fn (): bool => $user->save(false));
            }

            return Yii::$app->user->login($user, $this->rememberMe ? 3600 * 24 * 30 : 0);
        }

        return false;
    }

    /**
     * @return array<string, string>
     */
    public function attributeLabels(): array
    {
        return [
            'username' => Yii::t('app', 'Username'),
            'password' => Yii::t('app', 'Password'),
            'rememberMe' => Yii::t('app', 'Remember Me'),
        ];
    }

    protected function getUser(): User|null
    {
        if ($this->_user === null) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }
}
