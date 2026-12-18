<?php declare(strict_types=1);

namespace app\commands;

use app\modules\media\MediaImporter;
use Throwable;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Media library maintenance commands.
 */
class MediaController extends Controller
{
    /**
     * @var bool Whether to roll the import back instead of committing it.
     */
    public bool $dryRun = false;

    /**
     * Registers the files already on disk in the media library and rewrites the
     * section and page image URLs that point at them to media ids.
     *
     * @return int Exit code
     */
    public function actionImport(): int
    {
        try {
            $summary = (new MediaImporter())->import($this->dryRun);
        } catch (Throwable $exception) {
            Yii::error($exception, __METHOD__);
            $this->stderr('Import failed: ' . $exception->getMessage() . "\n");

            return ExitCode::UNSPECIFIED_ERROR;
        }

        $this->stdout(sprintf(
            "Pass 1: scanned %d file(s), created %d media row(s).\n",
            $summary['files']['scanned'],
            $summary['files']['created'],
        ));
        $this->stdout(sprintf(
            "Pass 2: created %d attachment(s), rewrote %d value(s).\n",
            $summary['sections']['assets'],
            $summary['sections']['rewritten'],
        ));
        $this->stdout(sprintf(
            "Pass 3: created %d attachment(s), rewrote %d value(s).\n",
            $summary['pages']['assets'],
            $summary['pages']['rewritten'],
        ));

        $missing = array_merge($summary['sections']['missing'], $summary['pages']['missing']);

        if ($missing === []) {
            $this->stdout("Missing references: none.\n");
        } else {
            $this->stdout("Missing references, left as URLs:\n");

            foreach ($missing as $value) {
                $this->stdout("  $value\n");
            }
        }

        $this->stdout($this->dryRun
            ? "Dry run: all changes rolled back.\n"
            : "Done: all changes committed.\n");

        return ExitCode::OK;
    }

    public function options($actionID): array
    {
        return $actionID === 'import'
            ? array_merge(parent::options($actionID), ['dryRun'])
            : parent::options($actionID);
    }
}
