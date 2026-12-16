<?php declare(strict_types=1);

namespace app\modules\guestbook\models;

use app\components\AbstractActiveRecord;
use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "guestbook".
 *
 * @property int $id
 * @property string|null $name
 * @property string $email
 * @property string $message
 * @property string|null $time
 * @property string|null $file
 * @property int $created_at
 * @property int $updated_at
 * @property UploadedFile|null $fileUpload
 */
class Guestbook extends AbstractActiveRecord
{
    /**
     * @var UploadedFile|null
     */
    public $fileUpload;

    public static function tableName()
    {
        return 'guestbook';
    }

    public function attributes()
    {
        return array_merge(parent::attributes(), ['fileUpload']);
    }

    public function rules()
    {
        return [
            [['email', 'message', ], 'required'],
            [['message'], 'string'],
            [['email'], 'email'],
            [['name', 'email'], 'string', 'max' => 255],
            [['time'], 'string', 'max' => 8],
            [
                ['time'],
                'match',
                // The time picker widget submits HH:MM:SS even with showSeconds: false, so seconds are optional here.
                'pattern' => '/^(0[89]|1[0-7]):[0-5]\d(:\d{2})?$|^18:00(:\d{2})?$/',
                'message' => Yii::t('app', 'Enter the time in HH:MM format between 08:00 and 18:00.'),
                'skipOnEmpty' => true,
            ],
            [
                ['fileUpload'],
                'file',
                'skipOnEmpty' => true,
                'maxSize' => 5 * 1024 * 1024,
                'extensions' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'txt', 'zip'],
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => '№',
            'name' => Yii::t('app', 'Your name'),
            'email' => Yii::t('app', 'Email'),
            'message' => Yii::t('app', 'Your message'),
            'time' => Yii::t('app', 'Preferred time'),
            'file' => Yii::t('app', 'File'),
            'fileUpload' => Yii::t('app', 'File'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    public function beforeValidate(): bool
    {
        // The time picker widget submits HH:MM:SS even with showSeconds: false; keep HH:mm only.
        if (is_string($this->time) && preg_match('/^(\d{2}:\d{2}):\d{2}$/', $this->time, $m) === 1) {
            $this->time = $m[1];
        }

        return parent::beforeValidate();
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->fileUpload instanceof UploadedFile) {
            $dir = Yii::getAlias('@app/storage/uploads');
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }

            $name = Yii::$app->security->generateRandomString() . '.' . $this->fileUpload->extension;

            if (!$this->fileUpload->saveAs($dir . '/' . $name)) {
                $this->addError('fileUpload', Yii::t('app', 'Failed to save the file.'));

                return false;
            }

            $this->file = $name;
        }

        return true;
    }
}
