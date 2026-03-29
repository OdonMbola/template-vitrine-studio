<?php
class Controller {
    
    protected function view($view, $data = []) {
        extract($data);
        
        require_once '../views/components/header.php';
        require_once '../views/' . $view . '.php';
        require_once '../views/components/footer.php';
    }
    
    protected function redirect($url) {
        header('Location: ' . BASE_URL . $url);
        exit();
    }
}
