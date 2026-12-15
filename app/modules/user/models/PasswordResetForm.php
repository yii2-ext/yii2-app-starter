<?php

declare(strict_types=1);

namespace app\modules\user\models;

use Yii;
use yii\base\Model;

/**
 * Password reset form
 */
class PasswordResetForm extends Model
{
    public string $password = '';
    public string $passwordConfirm = '';

    /**
     * @return array<int, mixed>
     */
    public function rules(): array
    {
        return [
            [['password', 'passwordConfirm'], 'required'],
            ['password', 'string', 'min' => (int) Yii::$app->params['user.passwordMinLength']],
            [['passwordConfirm'], 'compare', 'compareAttribute' => 'password'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributeLabels(): array
    {
        return [
            'password' => Yii::t('app', 'New password'),
            'passwordConfirm' => Yii::t('app', 'Password confirmation'),
        ];
    }
}
