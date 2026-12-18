<?php declare(strict_types=1);

namespace app\modules\admin\controllers;

use app\modules\admin\models\Page;
use app\modules\media\MediaAsset;
use app\modules\media\MediaPicker;
use app\modules\media\MediaSync;
use app\modules\sections\Section;
use app\modules\sections\SectionAttribute;
use app\modules\sections\SectionImages;
use app\modules\sections\SectionTypes;
use RuntimeException;
use Throwable;
use Yii;
use yii\data\ArrayDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * CRUD for the typed content sections of pages inside the admin panel, guarded
 * by the admin role and the `page.update` permission.
 */
class PageSectionController extends AdminController
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'duplicate' => ['POST'],
                    'move-up' => ['POST'],
                    'move-down' => ['POST'],
                    'toggle-status' => ['POST'],
                ],
            ],
            'permission' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'permissions' => ['page.update']],
                ],
            ],
        ]);
    }

    public function actionIndex(int $page_id): string
    {
        $page = $this->findPage($page_id);
        $sections = $this->findSections($page_id);

        return $this->render('index', [
            'page' => $page,
            'sections' => $sections,
            'dataProvider' => new ArrayDataProvider(['allModels' => $sections, 'modelClass' => Section::class, 'pagination' => false]),
        ]);
    }

    public function actionCreate(int $page_id): string|Response
    {
        $page = $this->findPage($page_id);
        $model = new Section();
        $model->status = Section::STATUS_PUBLISHED;
        $isPost = Yii::$app->request->getIsPost();

        if ($isPost) {
            if ($this->loadPost($model)) {
                // The page and the position come from the route and the stack, never from the post.
                $model->page_id = $page->id;
                $model->position = $this->nextPosition($page_id);

                if ($model->validate() && SectionImages::apply($model) && $model->save()) {
                    MediaSync::syncSection($model);
                    Yii::$app->session->setFlash('success', Yii::t('app', 'Section created.'));

                    return $this->redirect(['index', 'page_id' => $page->id]);
                }
            }
        } else {
            $type = (int) Yii::$app->request->get('type', 0);
            if (SectionTypes::exists($type)) {
                $model->type = $type;
            }
        }

        return $this->render('create', ['model' => $model, 'page' => $page, 'chooseType' => !$isPost && $model->type === null]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);
        $pageId = (int) $model->page_id;
        $type = (int) $model->type;
        $position = (int) $model->position;

        if ($this->loadPost($model)) {
            // The type, the page and the position are immutable after creation.
            $model->type = $type;
            $model->page_id = $pageId;
            $model->position = $position;

            if ($model->validate() && SectionImages::apply($model) && $model->save()) {
                MediaSync::syncSection($model);
                Yii::$app->session->setFlash('success', Yii::t('app', 'Section updated.'));

                return $this->redirect(['index', 'page_id' => $pageId]);
            }
        }

        return $this->render('update', ['model' => $model, 'page' => $this->findPage($pageId)]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $pageId = (int) $model->page_id;

        MediaSync::removeOwner(MediaAsset::OWNER_SECTION, $id);
        $model->delete();

        Yii::$app->session->setFlash('success', Yii::t('app', 'Section deleted.'));

        return $this->redirect(['index', 'page_id' => $pageId]);
    }

    public function actionMoveUp(int $id): Response
    {
        return $this->move($id, true);
    }

    public function actionMoveDown(int $id): Response
    {
        return $this->move($id, false);
    }

    /**
     * Copies the section right after it, shifting the rest of the stack down. The copy
     * holds the same media ids, so both sections attach to the same files.
     */
    public function actionDuplicate(int $id): Response
    {
        $model = $this->findModel($id);
        $pageId = (int) $model->page_id;

        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Highest position first: the unique (page_id, position) index must never see a collision.
            foreach (array_reverse($this->findSections($pageId)) as $section) {
                if ((int) $section->position > (int) $model->position) {
                    $section->position = (int) $section->position + 1;
                    $section->save(false);
                }
            }

            $copy = new Section();
            $copy->page_id = $pageId;
            $copy->type = $model->type;
            $copy->status = $model->status;
            $copy->name = $model->name;
            $copy->content = $model->content;
            $copy->slug = $this->uniqueSlug($model, $pageId);
            $copy->position = (int) $model->position + 1;
            $copy->attributeValues = $model->attributeValues;

            if ($copy->save() === false) {
                throw new RuntimeException('The section copy could not be saved.');
            }

            MediaSync::syncSection($copy);

            $transaction->commit();
        } catch (Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }

        Yii::$app->session->setFlash('success', Yii::t('app', 'Section duplicated.'));

        return $this->redirect(['index', 'page_id' => $pageId]);
    }

    public function actionToggleStatus(int $id): Response
    {
        $model = $this->findModel($id);
        $pageId = (int) $model->page_id;

        $model->status = (int) $model->status === Section::STATUS_PUBLISHED ? Section::STATUS_DRAFT : Section::STATUS_PUBLISHED;
        $model->save(false);

        return $this->redirect(['index', 'page_id' => $pageId]);
    }

    /**
     * Loads the posted form, keeps the stored values the form does not post,
     * and resolves the picker-managed image handles through the picker
     * selection rules, so validation sees UploadedFile instances for uploads.
     */
    private function loadPost(Section $model): bool
    {
        $stored = $model->attributeValues;

        if (!$model->load(Yii::$app->request->post())) {
            return false;
        }

        $model->attributeValues = $this->resolvePickerSelections($stored, $model->attributeValues, (int) $model->type);

        $model->imageUpload = UploadedFile::getInstance($model, 'imageUpload');
        $model->imagesUpload = UploadedFile::getInstances($model, 'imagesUpload');

        return true;
    }

    /**
     * Resolves the image handles the post carries through the picker selection
     * rules; handles the post does not carry keep their stored value.
     *
     * @param array<array-key, mixed> $stored The values stored before the post.
     * @param array<array-key, mixed> $posted The values the post loaded into the model.
     * @return array<array-key, mixed>
     */
    private function resolvePickerSelections(array $stored, array $posted, int $type): array
    {
        $merged = array_merge($stored, $posted);
        $sectionType = SectionTypes::get($type);

        if ($sectionType === null) {
            return $merged;
        }

        foreach ($sectionType->attributes as $attribute) {
            $handle = $attribute->handle;

            if (!array_key_exists($handle, $posted)) {
                continue;
            }

            if ($attribute->kind === SectionAttribute::KIND_IMAGE) {
                $merged[$handle] = MediaPicker::resolveSelection($stored[$handle] ?? null, $posted[$handle]);
            } elseif ($attribute->kind === SectionAttribute::KIND_IMAGES) {
                $merged[$handle] = MediaPicker::resolveList($stored[$handle] ?? null, $posted[$handle]);
            }
        }

        return $merged;
    }

    /**
     * Swaps the section with its neighbour in display order through a sentinel
     * position, because SQLite unique indexes are not deferrable.
     */
    private function move(int $id, bool $up): Response
    {
        $model = $this->findModel($id);
        $pageId = (int) $model->page_id;
        $sections = $this->findSections($pageId);

        $index = null;
        foreach ($sections as $i => $section) {
            if ((int) $section->id === $id) {
                $index = $i;
                break;
            }
        }

        $neighbour = $index === null ? null : ($up ? $sections[$index - 1] ?? null : $sections[$index + 1] ?? null);
        if ($neighbour === null) {
            return $this->redirect(['index', 'page_id' => $pageId]);
        }

        $sentinel = 0;
        foreach ($sections as $section) {
            $sentinel = max($sentinel, (int) $section->position);
        }
        $modelPosition = (int) $model->position;
        $neighbourPosition = (int) $neighbour->position;

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $model->position = $sentinel + 1;
            $model->save(false);

            $neighbour->position = $modelPosition;
            $neighbour->save(false);

            $model->position = $neighbourPosition;
            $model->save(false);

            $transaction->commit();
        } catch (Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }

        return $this->redirect(['index', 'page_id' => $pageId]);
    }

    /**
     * @return list<Section>
     */
    private function findSections(int $pageId): array
    {
        return Section::find()->where(['page_id' => $pageId])->orderBy(['position' => SORT_ASC])->all();
    }

    /**
     * Builds a slug unique within the page for a duplicate of the source: `-copy`,
     * or `-copy-2`, `-copy-3` and so on while taken.
     */
    private function uniqueSlug(Section $source, int $pageId): string
    {
        $slug = $source->slug;
        if ($slug === '') {
            return '';
        }

        $candidate = $slug . '-copy';
        $suffix = 2;
        while (Section::find()->where(['page_id' => $pageId, 'slug' => $candidate])->exists()) {
            $candidate = $slug . '-copy-' . $suffix;
            $suffix++;
        }

        return $candidate;
    }

    private function nextPosition(int $pageId): int
    {
        $max = Section::find()->where(['page_id' => $pageId])->max('position');

        return $max === null ? 1 : (int) $max + 1;
    }

    private function findModel(int $id): Section
    {
        $model = Section::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        return $model;
    }

    private function findPage(int $id): Page
    {
        $model = Page::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        return $model;
    }
}
