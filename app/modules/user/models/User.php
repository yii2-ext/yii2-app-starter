<?php

declare(strict_types=1);

namespace app\modules\user\models;

use SensitiveParameter;
use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * User model
 *
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property string|null $password_reset_token
 * @property string $email
 * @property string $auth_key
 * @property string $role
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property-write string $password
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;

    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';

    private const string DUMMY_HASH_ARGON2ID
        = '$argon2id$v=19$m=65536,t=4,p=1$U1lMSVBHRHh4S2RzM1J1VA$1dO5dzp5iTipp2oo8PseLV2FlPLZT31yymorBPINLNU';

    private const string DUMMY_HASH_BCRYPT = '$2y$12$hl6pmh5AbDjZCSKiVruTz.Kg8daYqzybfzblC.QQCF9c4YWTSt1Oq';

    public static function tableName(): string
    {
        return '{{%user}}';
    }

    /**
     * @return array<int, mixed>
     */
    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * @return array<int, mixed>
     */
    public function rules(): array
    {
        return [
            [['username', 'email'], 'trim'],
            [['username', 'email'], 'required'],
            [['username', 'email'], 'string', 'max' => 255],
            ['email', 'email'],
            [['username', 'email'], 'unique'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],
            ['role', 'default', 'value' => self::ROLE_USER],
            ['role', 'in', 'range' => [self::ROLE_USER, self::ROLE_ADMIN]],
        ];
    }

    public static function findIdentity($id): self|null
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findIdentityByAccessToken($token, $type = null): never
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    public static function findByUsername(string $username): self|null
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findByPasswordResetToken(string $token): self|null
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    public static function isPasswordResetTokenValid(string|null $token): bool
    {
        if ($token === null || $token === '') {
            return false;
        }

        $timestamp = (int) substr($token, (int) strrpos($token, '_') + 1);
        $expire = (int) Yii::$app->params['user.passwordResetTokenExpire'];

        return $timestamp + $expire >= time();
    }

    public function getId(): int|string
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey(): string
    {
        return (string) $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword(#[SensitiveParameter] string $password): bool
    {
        // Security::validatePassword() accepts bcrypt hashes only.
        return password_verify($password, (string) $this->password_hash);
    }

    public function setPassword(#[SensitiveParameter] string $password): void
    {
        $this->password_hash = password_hash($password, self::passwordAlgorithm());
    }

    /**
     * Checks a password for a username that has no account and always rejects it.
     *
     * Without it an unknown username is answered faster than a wrong password, because no hash is verified.
     * The response time then shows which usernames exist.
     */
    public static function verifyPasswordAgainstDummyHash(#[SensitiveParameter] string $password): bool
    {
        $hash = self::passwordAlgorithm() === PASSWORD_ARGON2ID
            ? self::DUMMY_HASH_ARGON2ID
            : self::DUMMY_HASH_BCRYPT;

        return password_verify($password, $hash);
    }

    private static function passwordAlgorithm(): string
    {
        return in_array('argon2id', password_algos(), true) ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT;
    }

    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function generatePasswordResetToken(): void
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function removePasswordResetToken(): void
    {
        $this->password_reset_token = null;
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}
