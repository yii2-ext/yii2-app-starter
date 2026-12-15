<?php declare(strict_types=1);

use app\modules\guestbook\models\Guestbook;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var Guestbook $model */

$this->title = 'Правка обращения №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Админка', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Обращения', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="guestbook-update">
    <h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>