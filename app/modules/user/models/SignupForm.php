<?php

declare(strict_types=1);

namespace app\modules\user\models;

use Throwable;
use Yii;
use yii\base\Model;
use yii\db\IntegrityException;

/**
 * Signup form
 *
 * The form does not report taken usernames or addresses: the visitor always sees the same "application
 * accepted" answer, and taken values are skipped silently. That keeps the form from answering which
 * accounts exist.
 */
class SignupForm extends Model
{
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $passwordConfirm = '';

    /**
     * @return array<int, mixed>
     */
    public function rules(): array
    {
        return [
            [['username', 'email'], 'trim'],
            [['username', 'email', 'password', 'passwordConfirm'], 'required'],
            [['username', 'email'], 'string', 'max' => 255],
            ['email', 'email'],
            ['password', 'string', 'min' => self::passwordMinLength()],
            [['passwordConfirm'], 'compare', 'compareAttribute' => 'password'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributeLabels(): array
    {
        return [
            'username' => Yii::t('app', 'Username'),
            'email' => Yii::t('app', 'Email'),
            'password' => Yii::t('app', 'Password'),
            'passwordConfirm' => Yii::t('app', 'Password confirmation'),
        ];
    }

    /**
     * Validates the form and creates the account.
     *
     * The account starts inactive and receives a confirmation token; the owner has to follow the link
     * from the letter before the account can log in.
     *
     * @return User|false|null The new user when it was created, `false` when the form has errors, and
     *                          `null` when the username or email is already taken. The caller reports
     *                          `null` exactly like a created account, so the form cannot be used to
     *                          enumerate registered addresses.
     */
    public function signup(): User|false|null
    {
        if (!$this->validate()) {
            return false;
        }

        if (User::findByUsername($this->username) !== null || User::findByAnyEmail($this->email) !== null) {
            return null;
        }

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->role = User::ROLE_USER;
        $user->status = User::STATUS_INACTIVE;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->generateVerificationToken();

        return $this->insertUser($user);
    }

    /**
     * Inserts the account in a transaction, so the insert and its unique constraints fail as a whole.
     *
     * A concurrent request may take the same username between the check above and this insert; the database
     * unique index then raises {@see IntegrityException}, which is treated like the silent duplicate case.
     *
     * @return User|false|null
     */
    private function insertUser(User $user): User|false|null
    {
        $transaction = User::getDb()->beginTransaction();

        try {
            $inserted = User::withoutQueryLogging(static fn (): bool => $user->insert(false) !== false);
            $transaction->commit();
        } catch (IntegrityException) {
            $transaction->rollBack();

            return null;
        } catch (Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }

        return $inserted ? $user : false;
    }

    private static function passwordMinLength(): int
    {
        return (int) Yii::$app->params['user.passwordMinLength'];
    }
}
