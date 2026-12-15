<?php

declare(strict_types=1);

namespace app\modules\user\controllers;

use app\modules\user\components\RateLimiter;
use app\modules\user\components\UserMailer;
use app\modules\user\models\SignupForm;
use app\modules\user\models\User;
use app\modules\user\Module;
use LogicException;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Signup controller
 *
 * The visitor always sees the same "application accepted" answer, whether the account was created or the
 * username or email is already taken, so the form does not tell which addresses are registered.
 */
class SignupController extends Controller
{
    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        Yii::$app->response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');

        if ($action->id === 'index' && !$this->module()->enableRegistration) {
            throw new NotFoundHttpException('Registration is disabled.');
        }

        return true;
    }

    /**
     * Registers an account and sends the email confirmation link.
     */
    public function actionIndex(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new SignupForm();

        if ($model->load($this->request->post())) {
            if (!RateLimiter::attempt('signup:' . $this->request->userIP, 10, 3600)) {
                Yii::$app->session->setFlash('error', Yii::t('app', 'Too many signup attempts. Please try again later.'));

                return $this->redirect(['index']);
            }

            $user = $model->signup();

            if ($user === false) {
                return $this->render('index', ['model' => $model]);
            }

            if ($user instanceof User) {
                UserMailer::sendVerification($user, (string) $user->verification_token);
            }

            return $this->redirect(['sent']);
        }

        return $this->render('index', ['model' => $model]);
    }

    /**
     * Shows the same confirmation page for a new account and for a taken username or email.
     */
    public function actionSent(): string
    {
        return $this->render('sent');
    }

    /**
     * Activates the account that owns the email confirmation token.
     */
    public function actionConfirm(null|string $token = null): Response
    {
        $user = $token === null ? null : User::findByVerificationToken($token);

        if ($user === null) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'The confirmation link is invalid or has already been used.'));

            return $this->redirect(['/user/default/login']);
        }

        if ($user->status === User::STATUS_ACTIVE) {
            Yii::$app->session->setFlash('info', Yii::t('app', 'The email address is already confirmed, you can log in.'));
        } elseif ($user->activate()) {
            Yii::$app->session->setFlash('success', Yii::t('app', 'The email address is confirmed, you can log in.'));
        } else {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Could not confirm the email address, please try again.'));
        }

        return $this->redirect(['/user/default/login']);
    }

    private function module(): Module
    {
        $module = $this->module;

        if (!$module instanceof Module) {
            throw new LogicException('The signup controller must live in the user module.');
        }

        return $module;
    }
}
