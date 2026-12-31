<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produk_model');
    }

    public function index()
    {
        $data = [
            'title'  => 'Katalog Produk Olahraga',
            'produk' => $this->Produk_model->get_all(),
        ];

        $this->load->view('layout/header', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('layout/footer');
    }
}