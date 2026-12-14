<?php declare(strict_types=1);

namespace app\models\db;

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

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'guestbook';
    }

    /**
     * {@inheritdoc}
     */
    public function attributes()
    {
        return array_merge(parent::attributes(), ['fileUpload']);
    }

    /**
     * {@inheritdoc}
     */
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
                'message' => 'Укажите время в формате ЧЧ:ММ в пределах с 08:00 до 18:00.',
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

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => '№',
            'name' => 'Ваше имя',
            'email' => 'Email',
            'message' => 'Ваше сообщение',
            'time' => 'Удобное время',
            'file' => 'Файл',
            'fileUpload' => 'Файл',
            'created_at' => 'Создано',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function beforeValidate(): bool
    {
        // The time picker widget submits HH:MM:SS even with showSeconds: false; keep HH:mm only.
        if (is_string($this->time) && preg_match('/^(\d{2}:\d{2}):\d{2}$/', $this->time, $m) === 1) {
            $this->time = $m[1];
        }

        return parent::beforeValidate();
    }

    /**
     * {@inheritdoc}
     */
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
                $this->addError('fileUpload', 'Не удалось сохранить файл.');

                return false;
            }

            $this->file = $name;
        }

        return true;
    }
}
