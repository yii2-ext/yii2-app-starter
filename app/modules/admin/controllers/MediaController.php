<?php declare(strict_types=1);

namespace app\modules\admin\controllers;

use app\modules\admin\models\MediaSearch;
use app\modules\guestbook\models\Guestbook;
use app\modules\media\Media;
use app\modules\media\MediaAsset;
use app\modules\media\MediaStore;
use app\modules\media\PreviewService;
use app\modules\user\models\User;
use InvalidArgumentException;
use RuntimeException;
use Throwable;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * The media library screen: the grid with previews and filters, the multi-upload
 * form, the alt editing of attachments, the deletion guards, and the library
 * fragment the picker modal fetches.
 */
class MediaController extends AdminController
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'upload' => ['POST'],
                ],
            ],
            'permission' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'actions' => ['pick'], 'permissions' => ['media.manage', 'page.update', 'page.create']],
                    ['allow' => true, 'permissions' => ['media.manage']],
                ],
            ],
        ]);
    }

    public function actionIndex(): string
    {
        $searchModel = new MediaSearch();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $searchModel->search(Yii::$app->request->getQueryParams()),
        ]);
    }

    /**
     * Stores every posted upload through the media store, applying the crop
     * states the editor posted, and reports the result.
     */
    public function actionUpload(): Response
    {
        $identity = Yii::$app->user->identity;
        $createdBy = $identity instanceof User ? $identity->id : null;
        $cropPost = Yii::$app->request->post('media-file_crop');
        $cropJson = is_string($cropPost) ? $cropPost : null;

        try {
            $result = MediaStore::storeAll(UploadedFile::getInstancesByName('media-file'), $cropJson, $createdBy);
        } catch (InvalidArgumentException | RuntimeException $exception) {
            Yii::error($exception, __METHOD__);
            Yii::$app->session->setFlash('error', Yii::t('app', 'Failed to process or save the image.'));

            return $this->redirect(['index']);
        }

        if ($result['stored'] !== []) {
            Yii::$app->session->setFlash('success', Yii::t('app', 'File uploaded.'));
        }

        if ($result['failed'] > 0) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Failed to process or save the image.'));
        }

        return $this->redirect(['index']);
    }

    /**
     * Shows the file details and its attachments; a POST saves the posted alt
     * values back to the attachment rows.
     */
    public function actionUpdate(int $id): string|Response
    {
        $media = $this->findModel($id);
        $assets = MediaAsset::findAll(['media_id' => $media->id]);

        if (Yii::$app->request->isPost) {
            $posted = Yii::$app->request->post('MediaAsset', []);
            $posted = is_array($posted) ? $posted : [];

            foreach ($assets as $asset) {
                $entry = $posted[$asset->id] ?? null;
                $alt = is_array($entry) ? ($entry['alt'] ?? null) : null;

                if (!is_string($alt)) {
                    continue;
                }

                $asset->alt = $alt;

                if (!$asset->save(false)) {
                    throw new RuntimeException('The media attachment could not be saved.');
                }
            }

            Yii::$app->session->setFlash('success', Yii::t('app', 'File updated.'));

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'media' => $media,
            'assets' => $assets,
        ]);
    }

    /**
     * Deletes an unused file: the record first, then the file and its cached
     * preview. Files in use and files a guestbook application attaches are
     * refused with a flash.
     */
    public function actionDelete(int $id): Response
    {
        $media = $this->findModel($id);

        if ($media->use_count > 0) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'The file is still in use and cannot be deleted.'));

            return $this->redirect(['index']);
        }

        if (Guestbook::find()->where(['file' => basename($media->path)])->exists()) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'The file is attached to a guestbook application and cannot be deleted.'));

            return $this->redirect(['index']);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$media->delete()) {
                throw new RuntimeException('The media record could not be deleted.');
            }

            $transaction->commit();
        } catch (Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }

        // The record is gone; a file that cannot be unlinked no longer contradicts it.
        $original = Yii::getAlias($media->path);

        if (is_file($original) && !unlink($original)) {
            Yii::warning('The media file could not be deleted: ' . $original, __METHOD__);
        }

        $preview = PreviewService::previewPath($media);

        if ($preview !== null) {
            $previewFile = Yii::getAlias($preview);

            if (is_file($previewFile) && !unlink($previewFile)) {
                Yii::warning('The media preview could not be deleted: ' . $previewFile, __METHOD__);
            }
        }

        Yii::$app->session->setFlash('success', Yii::t('app', 'File deleted.'));

        return $this->redirect(['index']);
    }

    /**
     * The library fragment the picker modal fetches on first open.
     */
    public function actionPick(): string
    {
        return $this->renderAjax('@app/modules/media/views/picker/library', [
            'media' => Media::find()->orderBy(['id' => SORT_DESC])->all(),
        ]);
    }

    /**
     * @throws NotFoundHttpException when no media row has the id
     */
    private function findModel(int $id): Media
    {
        $media = Media::findOne($id);

        if ($media === null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        return $media;
    }
}
