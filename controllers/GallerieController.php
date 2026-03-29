<?php
class GallerieController extends Controller {
    
    public function index() {
        $data = [
            'title' => 'Accueil',
            'page' => 'home'
        ];
        
        $this->view('galleries/index', $data);
    }
}