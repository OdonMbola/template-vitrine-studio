<?php
class HomeController extends Controller {
    
    public function index() {
        $data = [
            'title' => 'Accueil',
            'page' => 'home'
        ];
        
        $this->view('home/index', $data);
    }
}