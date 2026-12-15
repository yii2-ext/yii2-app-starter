<?php declare(strict_types=1);
/**
 * Пример расширения ActiveRecord
 * прописываем для всех моделей вставку аттрибутов
 * created_at, updated_at через behavior TimestampBehavior
 */

namespace app\components;


use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;


class AbstractActiveRecord extends ActiveRecord
{
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class
            ]
        ];
    }

}