<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {
    protected $_table = 'kategori';  // Specifies the table name 'kategori'
    protected $primary = 'id';  // Specifies the primary key column

    public function getAll()
    {
        return $this->db->get($this->_table)->result();  // Fetches all records from the 'kategori' table
    }
public function save(){
    $data = array(
        'name' => htmlspecialchars($this->input->post('name'), true)
    );
    return $this->db->insert($this->_table, $data);
}

}
