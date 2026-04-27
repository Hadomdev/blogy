<?php
declare(strict_types=1);

namespace App\Core;

use Smarty;

abstract class Controller
{
    private static ?Smarty $smarty = null;

    protected function view(string $template, array $data = []): void
    {
        $smarty = self::smarty();
        foreach ($data as $key => $value) {
            $smarty->assign($key, $value);
        }
        $smarty->display($template);
    }

    protected function redirect(string $url, int $status = 302): void
    {
        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }

    protected function notFound(string $message = 'Страница не найдена'): void
    {
        http_response_code(404);
        $this->view('404.tpl', ['message' => $message]);
        exit;
    }

    private static function smarty(): Smarty
    {
        if (self::$smarty instanceof Smarty) {
            return self::$smarty;
        }

        $root = dirname(__DIR__, 2);

        $compileDir = $root . '/storage/smarty/compile';
        $cacheDir   = $root . '/storage/smarty/cache';
        $configDir  = $root . '/storage/smarty/configs';

        foreach ([$compileDir, $cacheDir, $configDir] as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
        }

        $smarty = new Smarty();
        $smarty->setTemplateDir($root . '/templates');
        $smarty->setCompileDir($compileDir);
        $smarty->setCacheDir($cacheDir);
        $smarty->setConfigDir($configDir);
        $smarty->caching = Smarty::CACHING_OFF;

        self::$smarty = $smarty;
        return $smarty;
    }
}
