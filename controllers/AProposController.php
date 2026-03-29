<?php
class AProposController extends Controller {
    
    public function index() {
        $data = [
            'title' => 'Accueil',
            'page' => 'home'
        ];
        
        $this->view('a-propos/index', $data);
    }
}