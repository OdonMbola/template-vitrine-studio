<?php
class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];
    
    public function __construct() {
        $url = $this->parseUrl();
        
        // Routes explicites (slug => Controller)
        // Permet d'avoir des URLs "propres" qui ne correspondent pas 1:1 au nom de classe
        $routes = [
            '' => 'HomeController',
            'accueil' => 'HomeController',
            'a-propos' => 'AProposController',
            'services' => 'ServiceController',
            'galleries' => 'GallerieController',
            'contact' => 'ContactController',
        ];
        
        // Vérifier le contrôleur
        if (isset($url[0])) {
            $slug = strtolower($url[0]);
            
            // 1) Correspondance via table de routes
            if (isset($routes[$slug])) {
                $this->controller = $routes[$slug];
                unset($url[0]);
            } else {
                // 2) Fallback: convertir "a-propos" => "AProposController"
                $studly = str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $url[0])));
                $controllerName = $studly . 'Controller';
                
                if (file_exists('../controllers/' . $controllerName . '.php')) {
                    $this->controller = $controllerName;
                    unset($url[0]);
                }
            }
        }
        
        require_once '../controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;
        
        // Vérifier la méthode
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }
        
        // Récupérer les paramètres
        $this->params = $url ? array_values($url) : [];
        
        // Appeler la méthode avec les paramètres
        call_user_func_array([$this->controller, $this->method], $this->params);
    }
    
    protected function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
