<?php declare(strict_types=1);

namespace app\modules\media;

use app\modules\media\assets\MediaPickerAsset;
use Yii;
use yii\base\InvalidConfigException;
use yii\bootstrap5\Html;
use yii\bootstrap5\Modal;
use yii\helpers\Url;
use yii\widgets\InputWidget;
use yii2\extensions\filepond\FilePond;

/**
 * The media field that replaces the scattered upload fields: the selected
 * files as chips with hidden id inputs, a Choose-from-library modal whose body
 * is fetched on first open, and the FilePond field for new uploads. The upload
 * attribute stays bound to the model, so controllers keep reading the uploads
 * through `UploadedFile` exactly as before.
 */
class MediaPicker extends InputWidget
{
    /**
     * @var string The name of the hidden inputs carrying the selected media ids; the `[]` suffix is appended when multiple.
     */
    public string $selectionName = '';

    /**
     * @var list<int|string> The selected media ids, seeding the chips and the hidden inputs on render;
     * values that are not media ids are skipped.
     */
    public array $selection = [];

    /**
     * @var bool Whether the field accepts several files: the gallery does, the single image and the OG image do not.
     */
    public bool $multiple = false;

    /**
     * @var string The field label, translated by the caller.
     */
    public string $label = '';

    /**
     * @var list<string> Accepted MIME types, passed through to the upload field.
     */
    public array $acceptedFileTypes = [];

    /**
     * @var int|string|null Maximum file size, passed through to the upload field.
     */
    public int|string|null $maxFileSize = null;

    /**
     * @var bool Whether the upload field opens the crop editor.
     */
    public bool $crop = false;

    /**
     * @var string|null The crop editor's initial aspect ratio.
     */
    public string|null $cropAspectRatio = null;

    /**
     * @var array<string, mixed> Crop editor options, passed through to the upload field.
     */
    public array $cropper = [];

    /**
     * @var string|null The name of the hidden crop input.
     */
    public string|null $cropInputName = null;

    /**
     * @throws InvalidConfigException when the selection name is missing
     */
    public function init(): void
    {
        parent::init();

        if ($this->selectionName === '') {
            throw new InvalidConfigException('The selection name must be set.');
        }
    }

    public function run(): string
    {
        MediaPickerAsset::register($this->view);

        $base = (string) $this->getId();
        $inputName = $this->selectionName . ($this->multiple ? '[]' : '');

        return Html::beginTag('div', [
            'class' => 'media-picker',
            'id' => $base,
            'data-pick-url' => Url::to(['/admin/media/pick']),
            'data-input-name' => $inputName,
            'data-multiple' => $this->multiple ? '1' : '0',
            'data-label-remove' => Yii::t('app', 'Remove'),
        ])
            . $this->renderLabel()
            . $this->renderSelection($inputName)
            . $this->renderChooseButton($base)
            . $this->renderModal($base)
            . $this->renderUploadField()
            . Html::endTag('div');
    }

    /**
     * Resolves one picker-managed value from what is stored and what the form
     * posted: a non-empty posted selection wins; an empty posted selection
     * clears stored media ids but keeps a legacy value the picker never
     * seeded; anything else reads as empty.
     */
    public static function resolveSelection(mixed $stored, mixed $posted): string
    {
        $postedValue = is_string($posted) ? $posted : '';

        if ($postedValue !== '') {
            return $postedValue;
        }

        return is_string($stored) && $stored !== '' && !Media::isMediaId($stored) ? $stored : '';
    }

    /**
     * Resolves a multi-value picker-managed handle: the stored legacy values
     * the picker never seeded come first, then the posted non-empty selection.
     *
     * @return list<string>
     */
    public static function resolveList(mixed $stored, mixed $posted): array
    {
        $result = [];

        foreach (is_array($stored) ? $stored : [] as $value) {
            if (is_string($value) && $value !== '' && !Media::isMediaId($value)) {
                $result[] = $value;
            }
        }

        foreach (is_array($posted) ? $posted : [] as $value) {
            if (is_string($value) && $value !== '') {
                $result[] = $value;
            }
        }

        return $result;
    }

    private function renderLabel(): string
    {
        if ($this->label === '') {
            return '';
        }

        return Html::tag('span', $this->label, ['class' => 'form-label d-block mb-1']);
    }

    private function renderSelection(string $inputName): string
    {
        $content = '';

        foreach ($this->selection as $id) {
            $value = (string) $id;

            if (!ctype_digit($value)) {
                continue;
            }

            $media = Media::findOne((int) $value);

            if ($media === null) {
                continue;
            }

            $content .= $this->renderChip($media) . Html::hiddenInput($inputName, $value);
        }

        return Html::tag('div', $content, ['class' => 'media-picker-chips d-flex gap-2 flex-wrap mb-2']);
    }

    private function renderChip(Media $media): string
    {
        $preview = PreviewService::url($media);

        $thumbnail = $preview === ''
            ? Html::tag('i', '', ['class' => 'bi bi-file-earmark media-picker-chip-icon'])
            : Html::img($preview, ['alt' => $media->name, 'class' => 'media-picker-chip-thumb']);

        $remove = Html::button(Html::tag('i', '', ['class' => 'bi bi-x-lg']), [
            'type' => 'button',
            'class' => 'media-picker-chip-remove',
            'aria-label' => Yii::t('app', 'Remove'),
            'data-media-id' => $media->id,
        ]);

        return Html::tag(
            'span',
            $thumbnail . Html::tag('span', Html::encode($media->name), ['class' => 'media-picker-chip-name']) . $remove,
            ['class' => 'media-picker-chip', 'data-media-id' => $media->id],
        );
    }

    private function renderChooseButton(string $base): string
    {
        return Html::button(Yii::t('app', 'Choose from library'), [
            'type' => 'button',
            'class' => 'btn btn-outline-secondary mb-2',
            'data-bs-toggle' => 'modal',
            'data-bs-target' => '#' . $base . '-modal',
        ]);
    }

    private function renderModal(string $base): string
    {
        ob_start();

        Modal::begin([
            'id' => $base . '-modal',
            'title' => Yii::t('app', 'Media library'),
            'size' => 'lg',
        ]);

        echo Html::beginTag('div', ['class' => 'media-picker-library']) . Html::endTag('div');

        Modal::end();

        return (string) ob_get_clean();
    }

    private function renderUploadField(): string
    {
        return FilePond::widget([
            'model' => $this->model,
            'attribute' => $this->attribute,
            'acceptedFileTypes' => $this->acceptedFileTypes,
            'maxFileSize' => $this->maxFileSize,
            'multiple' => $this->multiple,
            'crop' => $this->crop,
            'cropAspectRatio' => $this->cropAspectRatio,
            'cropper' => $this->cropper,
            'cropInputName' => $this->cropInputName,
        ]);
    }
}