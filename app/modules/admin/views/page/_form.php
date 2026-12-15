<?php declare(strict_types=1);

use app\modules\admin\models\Page;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var Page $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="page-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'url')->textInput(['maxlength' => true, 'placeholder' => 'оставьте пустым для авто из заголовка']) ?>
    <?= $form->field($model, 'content')->textarea(['rows' => 12]) ?>

    <button class="btn btn-link px-0" type="button" data-bs-toggle="collapse" data-bs-target="#page-seo"
            aria-expanded="false" aria-controls="page-seo">
        <?= Html::tag('i', '', ['class' => 'bi bi-sliders2 me-1']) ?>Meta / OG поля
    </button>
    <div class="collapse" id="page-seo">
        <div class="card card-body mb-3">
            <?= $form->field($model, 'meta_title')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'meta_description')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'meta_keywords')->textInput(['maxlength' => 255]) ?>
            <?= $form->field($model, 'og_title')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'og_description')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'og_image')->textInput(['maxlength' => 255]) ?>
        </div>
    </div>

    <div class="mt-3">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>