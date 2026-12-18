<?php declare(strict_types=1);

namespace app\controllers;

use app\helpers\OgImage;
use app\modules\admin\models\Page;
use app\modules\media\MediaAsset;
use app\modules\media\MediaPicker;
use app\modules\media\MediaSync;
use app\modules\sections\Section;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use ZakharovAndrew\pages\controllers\DefaultController;

/**
 * Front-end page CRUD. Extends the vendor pages controller but swaps the create and update
 * actions to the shared {@see Page} model so the Open Graph field is a media picker,
 * consistent with the admin panel, and swaps delete to clean the media attachments before
 * the cascade takes the page's sections away.
 *
 * Viewing pages is public; the listing and the CRUD actions require the corresponding
 * RBAC permissions granted by the seeded roles.
 */
class PagesDefaultController extends DefaultController
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'actions' => ['view'], 'roles' => ['?', '@']],
                    ['allow' => true, 'actions' => ['index'], 'roles' => ['admin']],
                    ['allow' => true, 'actions' => ['create'], 'roles' => ['page.create']],
                    ['allow' => true, 'actions' => ['update'], 'roles' => ['page.update']],
                    ['allow' => true, 'actions' => ['delete'], 'roles' => ['page.delete']],
                ],
            ],
        ];
    }

    public function actionCreate(): string|Response
    {
        $model = new Page();

        if ($this->request->isPost && $this->load($model) && $this->save($model)) {
            return $this->redirect(['view', 'url' => $model->url]);
        }

        return $this->render('@app/views/pages/create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id): string|Response
    {
        $model = $this->findPage((int) $id);

        if ($this->request->isPost && $this->load($model) && $this->save($model)) {
            return $this->redirect(['view', 'url' => $model->url]);
        }

        return $this->render('@app/views/pages/update', [
            'model' => $model,
        ]);
    }

    /**
     * Renders the page with the application view, because the vendor view calls the
     * removed User::hasRole() method.
     */
    public function actionView($url): string
    {
        return $this->render('@app/views/pages/view', [
            'model' => $this->findModelbyUrl($url),
        ]);
    }

    /**
     * Cleans the page's and its sections' media attachments before the vendor delete,
     * because the section rows vanish with the page through the cascade; the files
     * stay in the library.
     */
    public function actionDelete($id): Response
    {
        $pageId = (int) $id;

        foreach (Section::findAll(['page_id' => $pageId]) as $section) {
            MediaSync::removeOwner(MediaAsset::OWNER_SECTION, (int) $section->id);
        }

        MediaSync::removeOwner(MediaAsset::OWNER_PAGE, $pageId);

        return parent::actionDelete($id);
    }

    /**
     * Loads the posted form, resolves the picker-managed Open Graph column
     * through the picker selection rules, and reads the Open Graph upload so
     * validation sees an UploadedFile.
     */
    private function load(Page $model): bool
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
     * Fills the url from the title when left empty, processes the Open Graph upload, then saves
     * the model and syncs its media attachment.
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

    private function findPage(int $id): Page
    {
        $model = Page::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        return $model;
    }
}