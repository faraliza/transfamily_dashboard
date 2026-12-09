<?php
/** Menampilkan file tampilan di app/views, dibungkus layout. */
class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        extract($data, EXTR_SKIP);

        ob_start();
        require BASE_PATH . '/app/views/' . $view . '.php';
        $content = ob_get_clean();

        if ($layout !== null) {
            require BASE_PATH . '/app/views/' . $layout . '.php';
        } else {
            echo $content;
        }
    }
}
