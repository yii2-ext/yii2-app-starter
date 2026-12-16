<?php declare(strict_types=1);

use app\modules\user\models\User;
use yii\db\Migration;
use yii\db\Query;

/**
 * Drops the legacy `user.role` column. RBAC assignments are the single source of truth:
 * users that still carry `role = admin` without an RBAC assignment receive the admin
 * role first, so no access is lost by the removal.
 */
class m261216_120000_drop_legacy_role_column extends Migration
{
    public function safeUp(): bool
    {
        $auth = Yii::$app->authManager;
        $admin = $auth->getRole(User::ROLE_ADMIN);

        if ($admin !== null) {
            $ids = (new Query())
                ->select(['id'])
                ->from('{{%user}}')
                ->where(['role' => User::ROLE_ADMIN])
                ->column();

            foreach ($ids as $id) {
                if ($auth->getAssignments((int) $id) === []) {
                    $auth->assign($admin, (int) $id);
                }
            }
        }

        $this->execute(sprintf(
            'ALTER TABLE %s DROP COLUMN %s',
            $this->db->quoteTableName('{{%user}}'),
            $this->db->quoteColumnName('role'),
        ));

        return true;
    }

    public function safeDown(): bool
    {
        $this->addColumn(
            '{{%user}}',
            'role',
            $this->string(64)->notNull()->defaultValue(User::ROLE_USER),
        );

        $adminIds = (new Query())
            ->select(['user_id'])
            ->from('{{%auth_assignment}}')
            ->where(['item_name' => User::ROLE_ADMIN])
            ->column();

        if ($adminIds !== []) {
            $this->update('{{%user}}', ['role' => User::ROLE_ADMIN], ['id' => $adminIds]);
        }

        return true;
    }
}
