<?php

declare(strict_types=1);

namespace app\modules\user\controllers;

use app\modules\user\components\RateLimiter;
use app\modules\user\components\UserMailer;
use app\modules\user\models\PasswordResetForm;
use app\modules\user\models\PasswordResetRequestForm;
use app\modules\user\models\User;
use Yii;
use yii\web\Controller;
use yii\web\Response;

/**
 * Password reset controller
 *
 * The request action answers existing and unknown addresses the same way, so it cannot be used to learn
 * which addresses are registered.
 */
class PasswordResetController extends Controller
{
    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        Yii::$app->response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');

        return true;
    }

    /**
     * Asks for the email address and sends the password reset link when the account exists.
     */
    public function actionRequest(): string|Response
    {
        $model = new PasswordResetRequestForm();

        if ($model->load($this->request->post()) && $model->validate()) {
            $allowed = RateLimiter::attempt('reset-ip:' . $this->request->userIP, 10, 3600)
                && RateLimiter::attempt('reset-mail:' . strtolower($model->email), 3, 3600);

            if ($allowed) {
                $this->sendResetLink($model->email);
            }

            Yii::$app->session->setFlash(
                'success',
                Yii::t('app', 'If the address is registered, we have sent a password reset link.'),
            );

            return $this->redirect(['request']);
        }

        return $this->render('request', [
            'model' => $model,
        ]);
    }

    /**
     * Sets a new password for the account that owns a valid password reset token.
     */
    public function actionReset(null|string $token = null): string|Response
    {
        $user = $token === null ? null : User::findByPasswordResetToken($token);

        if ($user === null) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'The password reset link is invalid or has expired.'));

            return $this->redirect(['request']);
        }

        $model = new PasswordResetForm();

        if ($model->load($this->request->post()) && $model->validate()) {
            $user->setPassword($model->password);
            // The old cookie must stop working, because the password they were issued for is gone.
            $user->generateAuthKey();
            $user->removePasswordResetToken();

            if (User::withoutQueryLogging(static fn (): bool => $user->save(false))) {
                Yii::$app->session->setFlash('success', Yii::t('app', 'The password is changed, you can log in.'));

                return $this->redirect(['/user/default/login']);
            }

            Yii::$app->session->setFlash('error', Yii::t('app', 'Could not save the new password, please try again.'));
        }

        return $this->render('reset', [
            'model' => $model,
        ]);
    }

    /**
     * Generates the token and sends the letter; unknown addresses are skipped without a trace.
     */
    private function sendResetLink(string $email): void
    {
        $user = User::findByEmail($email);

        if ($user === null) {
            return;
        }

        $user->generatePasswordResetToken();

        if (User::withoutQueryLogging(static fn (): bool => $user->save(false))) {
            UserMailer::sendPasswordReset($user, (string) $user->password_reset_token);
        }
    }
}
