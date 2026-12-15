<?php

declare(strict_types=1);

namespace app\modules\user\components;

use app\modules\user\models\User;
use Yii;

/**
 * Composes and sends the module's emails: the email confirmation and the password reset link.
 *
 * The sender address comes from `senderEmail` and `senderName` in the application params, the view root
 * from the `mailer` component configuration (`@app/mail`), and the layouts are `layouts/html` and
 * `layouts/text` there.
 */
final class UserMailer
{
    /**
     * Sends the letter with the email confirmation link.
     */
    public static function sendVerification(User $user, string $token): bool
    {
        return self::send(
            $user->email,
            Yii::t('app', 'Confirm your email address'),
            'verifyEmail',
            ['user' => $user, 'token' => $token],
        );
    }

    /**
     * Sends the letter with the password reset link.
     */
    public static function sendPasswordReset(User $user, string $token): bool
    {
        return self::send(
            $user->email,
            Yii::t('app', 'Reset your password'),
            'passwordResetToken',
            ['user' => $user, 'token' => $token],
        );
    }

    /**
     * @param array<string, mixed> $viewParams Parameters passed to the html and text views.
     */
    private static function send(string $to, string $subject, string $view, array $viewParams): bool
    {
        $params = Yii::$app->params;
        $from = [(string) $params['senderEmail'] => (string) $params['senderName']];

        return Yii::$app->mailer
            ->compose(['html' => "{$view}-html", 'text' => "{$view}-text"], $viewParams)
            ->setTo($to)
            ->setFrom($from)
            ->setSubject($subject)
            ->send();
    }
}
