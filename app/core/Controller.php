
<?php

class Controller
{
    // Load Model
    protected function model($model)
    {
        $modelFile = APP_PATH .
                     '/models/' .
                     $model . '.php';

        if (!file_exists($modelFile)) {
            die("Không tìm thấy Model: " . $model);
        }

        require_once $modelFile;

        return new $model();
    }

    // Load View với Layout
    protected function view($view, $data = [])
    {
        $viewFile = APP_PATH .
                    '/views/' .
                    $view . '.php';

        if (!file_exists($viewFile)) {
            die("Không tìm thấy View: " . $view);
        }

        extract($data);

        ob_start();

        require $viewFile;

        $content = ob_get_clean();

        require APP_PATH . '/views/layouts/header.php';

        echo $content;

        require APP_PATH . '/views/layouts/footer.php';
    }

    // Chuyển hướng trang
    protected function redirect($url)
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }
}
