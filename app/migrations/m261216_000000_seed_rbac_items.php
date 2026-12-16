<?php declare(strict_types=1);

use app\modules\user\models\User;
use yii\db\Migration;
use yii\db\Query;
use yii\rbac\ManagerInterface;
use yii\rbac\Permission;
use yii\rbac\Role;

/**
 * Seeds the RBAC items the application checks for: the user/admin roles, the
 * page, guestbook and rbac permissions, and assigns the admin role to the users
 * that carry the legacy `role` column value.
 */
class m261216_000000_seed_rbac_items extends Migration
{
    private const array PERMISSIONS = [
        'page.create' => 'Create pages',
        'page.update' => 'Edit pages',
        'page.delete' => 'Delete pages',
        'guestbook.moderate' => 'View and moderate guestbook entries',
        'rbac.manage' => 'Manage roles, permissions and assignments',
    ];

    public function safeUp(): bool
    {
        $auth = Yii::$app->authManager;

        $userRole = $this->seedRole($auth, 'user', 'Regular registered user');
        $admin = $this->seedRole($auth, 'admin', 'Administrator with full access');

        if (!$auth->hasChild($admin, $userRole)) {
            $auth->addChild($admin, $userRole);
        }

        foreach (self::PERMISSIONS as $name => $description) {
            $permission = $auth->getPermission($name) ?? $this->seedPermission($auth, $name, $description);
            if (!$auth->hasChild($admin, $permission)) {
                $auth->addChild($admin, $permission);
            }
        }

        foreach (User::findAll(['role' => User::ROLE_ADMIN]) as $userRecord) {
            $userId = (int) $userRecord->id;
            if ($auth->getAssignments($userId) === []) {
                $auth->assign($admin, $userId);
            }
        }

        return true;
    }

    public function safeDown(): bool
    {
        $auth = Yii::$app->authManager;

        foreach ((new Query())->from('{{%auth_assignment}}')->all() as $row) {
            $item = $auth->getRole($row['item_name']) ?? $auth->getPermission($row['item_name']);
            if ($item !== null) {
                $auth->revoke($item, (int) $row['user_id']);
            }
        }

        $admin = $auth->getRole('admin');
        if ($admin !== null) {
            foreach ($auth->getChildren($admin->name) as $child) {
                $auth->removeChild($admin, $child);
            }
        }

        foreach (array_keys(self::PERMISSIONS) as $name) {
            $permission = $auth->getPermission($name);
            if ($permission !== null) {
                $auth->remove($permission);
            }
        }

        foreach (['admin', 'user'] as $name) {
            $role = $auth->getRole($name);
            if ($role !== null) {
                $auth->remove($role);
            }
        }

        return true;
    }

    private function seedRole(ManagerInterface $auth, string $name, string $description): Role
    {
        $role = $auth->getRole($name);
        if ($role === null) {
            $role = $auth->createRole($name);
            $role->description = $description;
            $auth->add($role);
        }

        return $role;
    }

    private function seedPermission(ManagerInterface $auth, string $name, string $description): Permission
    {
        $permission = $auth->createPermission($name);
        $permission->description = $description;
        $auth->add($permission);

        return $permission;
    }
}
