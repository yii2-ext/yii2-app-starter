<?php

declare(strict_types=1);

namespace app\modules\user\commands;

use app\modules\user\models\User;
use SensitiveParameter;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Creates a user account.
 *
 * php yii user/create <username> <email> <password> [--role=admin]
 */
class CreateController extends Controller
{
    /**
     * @var string The RBAC role assigned to the new user: `user` (default) or `admin`.
     */
    public $role = User::ROLE_USER;

    /**
     * @return array<int, string>
     */
    public function options($actionID): array
    {
        return array_merge(parent::options($actionID), ['role']);
    }

    public function actionIndex(string $username, string $email, #[SensitiveParameter] string $password): int
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($this->role);

        if ($role === null) {
            $this->stderr("Unknown role: {$this->role}" . PHP_EOL);

            return ExitCode::UNSPECIFIED_ERROR;
        }

        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->status = User::STATUS_ACTIVE;
        $user->generateAuthKey();
        $user->setPassword($password);

        if (!$user->save()) {
            foreach ($user->errors as $attribute => $errors) {
                foreach ($errors as $error) {
                    $this->stderr($attribute . ': ' . $error . PHP_EOL);
                }
            }

            return ExitCode::UNSPECIFIED_ERROR;
        }

        $auth->assign($role, (int) $user->id);

        $this->stdout("User created: {$user->username} (id={$user->id}, role={$this->role})" . PHP_EOL);

        return ExitCode::OK;
    }
}
