<?php declare(strict_types=1);

use yii\db\Migration;
use yii\rbac\ManagerInterface;
use yii\rbac\Permission;

/**
 * Seeds the `media.manage` permission and assigns it to the admin role, so the
 * media library screens are gated like the other panel permissions.
 */
class m261218_090100_seed_media_manage_permission extends Migration
{
    public function safeUp(): bool
    {
        $auth = Yii::$app->authManager;

        $permission = $auth->getPermission('media.manage') ?? $this->seedPermission($auth, 'media.manage', 'Manage the media library');

        $admin = $auth->getRole('admin');
        if ($admin !== null && !$auth->hasChild($admin, $permission)) {
            $auth->addChild($admin, $permission);
        }

        return true;
    }

    public function safeDown(): bool
    {
        $auth = Yii::$app->authManager;

        $permission = $auth->getPermission('media.manage');
        if ($permission !== null) {
            $admin = $auth->getRole('admin');
            if ($admin !== null && $auth->hasChild($admin, $permission)) {
                $auth->removeChild($admin, $permission);
            }
            $auth->remove($permission);
        }

        return true;
    }

    private function seedPermission(ManagerInterface $auth, string $name, string $description): Permission
    {
        $permission = $auth->createPermission($name);
        $permission->description = $description;
        $auth->add($permission);

        return $permission;
    }
}