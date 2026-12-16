<?php declare(strict_types=1);

namespace app\controllers;

use app\helpers\OgImage;
use app\modules\admin\models\Page;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use ZakharovAndrew\pages\controllers\DefaultController;

/**
 * Front-end page CRUD. Extends the vendor pages controller but swaps the create and update
 * actions to the shared {@see Page} model so the Open Graph field is a FilePond upload,
 * consistent with the admin panel.
 */
class PagesDefaultController extends DefaultController
{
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
     * Loads the posted form and reads the Open Graph upload so validation sees an UploadedFile.
     */
    private function load(Page $model): bool
    {
        if (!$model->load(Yii::$app->request->post())) {
            return false;
        }

        $model->ogImageUpload = UploadedFile::getInstance($model, 'ogImageUpload');

        return true;
    }

    /**
     * Fills the url from the title when left empty, processes the Open Graph upload, then saves.
     */
    private function save(Page $model): bool
    {
        if (trim((string) $model->url) === '') {
            $model->url = Page::translite(trim((string) $model->title));
        }

        if (!$model->validate() || !OgImage::apply($model)) {
            return false;
        }

        return $model->save();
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