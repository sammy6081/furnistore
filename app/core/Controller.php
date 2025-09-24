<?php
namespace App\Core;

class Controller {
    protected function view($template, $data = [], $layout = 'main') {
        extract($data);
        $viewFile = dirname(__DIR__) . "/views/{$template}.php";
        $layoutFile = dirname(__DIR__) . "/views/layouts/{$layout}.php";

        if (!file_exists($viewFile)) {
            throw new \Exception("View not found: {$template}");
        }

        ob_start();
        include $viewFile;
        $content = ob_get_clean();

        include $layoutFile;
    }
}
?>