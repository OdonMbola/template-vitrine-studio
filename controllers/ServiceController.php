<?php
class ServiceController extends Controller {
    
    public function index() {
        $data = [
            'title' => 'services',
            'page' => 'services'
        ];
        
        $this->view('services/index', $data);
    }
}