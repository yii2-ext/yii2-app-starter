<?php declare(strict_types=1);

namespace app\modules\admin\controllers;

use app\modules\admin\models\Page;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;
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

        if ($model->load(Yii::$app->request->post()) && $this->save($model)) {
            Yii::$app->session->setFlash('success', 'Страница создана.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $this->save($model)) {
            Yii::$app->session->setFlash('success', 'Страница обновлена.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Страница удалена.');

        return $this->redirect(['index']);
    }

    /**
     * Fills the url from the title when it is left empty, then saves the model.
     */
    private function save(Page $model): bool
    {
        if (trim((string) $model->url) === '') {
            $model->url = Page::translite(trim((string) $model->title));
        }

        return $model->save();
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