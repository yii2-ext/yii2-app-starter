<?php declare(strict_types=1);

namespace app\modules\admin\controllers;

use app\helpers\OgImage;
use app\modules\admin\models\Page;
use app\modules\media\MediaAsset;
use app\modules\media\MediaPicker;
use app\modules\media\MediaSync;
use app\modules\sections\Section;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use ZakharovAndrew\pages\models\PagesSearch;

/**
 * CRUD for the existing CMS pages inside the admin panel.
 */
class PageController extends AdminController
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ]);
    }

    public function actionIndex(): string
    {
        $searchModel = new PagesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Page();

        if ($this->loadPost($model) && $this->save($model)) {
            Yii::$app->session->setFlash('success', Yii::t('app', 'Page created.'));

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($this->loadPost($model) && $this->save($model)) {
            Yii::$app->session->setFlash('success', Yii::t('app', 'Page updated.'));

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->removeMediaReferences($id);
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', Yii::t('app', 'Page deleted.'));

        return $this->redirect(['index']);
    }

    /**
     * Loads the posted form, resolves the picker-managed Open Graph column
     * through the picker selection rules, and replaces the kept-entry string
     * of the Open Graph field with the actual upload, so validation sees an
     * UploadedFile or null.
     */
    private function loadPost(Page $model): bool
    {
        $storedOgImage = $model->og_image;

        if (!$model->load(Yii::$app->request->post())) {
            return false;
        }

        $model->og_image = MediaPicker::resolveSelection($storedOgImage, $model->og_image);

        $model->ogImageUpload = UploadedFile::getInstance($model, 'ogImageUpload');

        return true;
    }

    /**
     * Fills the url from the title when it is left empty, processes the Open Graph
     * upload, then saves the model and syncs its media attachment.
     */
    private function save(Page $model): bool
    {
        if (trim((string) $model->url) === '') {
            $model->url = Page::translite(trim((string) $model->title));
        }

        if (!$model->validate() || !OgImage::apply($model) || !$model->save()) {
            return false;
        }

        MediaSync::syncPage($model);

        return true;
    }

    /**
     * Removes the page's and its sections' media attachment rows before the cascade
     * delete takes the section rows away; the files stay in the library.
     */
    private function removeMediaReferences(int $pageId): void
    {
        foreach (Section::findAll(['page_id' => $pageId]) as $section) {
            MediaSync::removeOwner(MediaAsset::OWNER_SECTION, (int) $section->id);
        }

        MediaSync::removeOwner(MediaAsset::OWNER_PAGE, $pageId);
    }

    private function findModel(int $id): Page
    {
        $model = Page::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        return $model;
    }
}