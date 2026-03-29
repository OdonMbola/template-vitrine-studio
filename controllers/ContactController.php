<?php
class ContactController extends Controller {
    
    public function index() {
        $data = [
            'title' => 'Accueil',
            'page' => 'contact'
        ];
        
        $this->view('contact/index', $data);
    }
}