<?php declare(strict_types=1);

namespace app\modules\admin\controllers;

use app\modules\admin\models\Page;
use app\modules\sections\Section;
use app\modules\sections\SectionImages;
use app\modules\sections\SectionTypes;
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
                    'move-up' => ['POST'],
                    'move-down' => ['POST'],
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
        $isPost = Yii::$app->request->getIsPost();

        if ($isPost) {
            if ($this->loadPost($model)) {
                // The page and the position come from the route and the stack, never from the post.
                $model->page_id = $page->id;
                $model->position = $this->nextPosition($page_id);

                if ($model->validate() && SectionImages::apply($model) && $model->save()) {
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

        SectionImages::deleteFiles($model);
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
     * Loads the posted form, keeps the stored image URLs the form does not post,
     * and reads the uploads so validation sees UploadedFile instances.
     */
    private function loadPost(Section $model): bool
    {
        $stored = $model->attributeValues;

        if (!$model->load(Yii::$app->request->post())) {
            return false;
        }

        $model->attributeValues = array_merge($stored, $model->attributeValues);

        $model->imageUpload = UploadedFile::getInstance($model, 'imageUpload');
        $model->imagesUpload = UploadedFile::getInstances($model, 'imagesUpload');

        return true;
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
