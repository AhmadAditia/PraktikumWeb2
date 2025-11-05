<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('kategori_model');  // Loads the model 'kategori_model'
        $this->load->library('form_validation');  // Loads the form validation library
    }

    public function index()
    {
        $data = array(
            'title' => 'View Data Kategori',  // Title for the view
            'userlog' => infoLogin(),  // Retrieves login information, presumably a helper function
            'kategori' => $this->kategori_model->getAll(),  // Retrieves all categories from the model
            'content' => 'kategori/index'  // Specifies the view to load
        );
        
        $this->load->view('template/main', $data);  // Loads the main template with the passed data
    }

    public function add()
    {
    $data = array(
        'title' => 'Tambah Data Kategori',  // Title for the page
        'content' => 'kategori/add_form'  // View for the form to add a category
    );
    
    $this->load->view('template/main', $data);  // Load the view with the data
    }

    public function save()
    {
    $this->kategori_model->Save();
    if ($this->db->affected_rows() > 0) {
        $this->session->set_flashdata("success", "Data Kategori Berhasil Disimpan");
    }
    redirect('kategori');
    }


}
