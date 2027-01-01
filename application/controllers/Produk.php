<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->library(['form_validation', 'session']);
    }

    public function index()
    {
        $data['title'] = 'Katalog Produk';
        $data['produk'] = $this->Produk_model->get_all();

        $this->load->view('layout/header', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        $this->_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Tambah Produk';
            $this->load->view('layout/header', $data);
            $this->load->view('produk/form', $data);
            $this->load->view('layout/footer');
            return;
        }

        $payload = [
            'kode_produk' => strtoupper(trim($this->input->post('kode_produk', TRUE))),
            'nama_produk' => trim($this->input->post('nama_produk', TRUE)),
            'kategori'    => trim($this->input->post('kategori', TRUE)),
            'harga'       => (float) $this->input->post('harga', TRUE),
            'stok'        => (int) $this->input->post('stok', TRUE),
            'deskripsi'   => trim((string) $this->input->post('deskripsi', TRUE)),
        ];

        $this->Produk_model->insert($payload);
        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
        redirect('produk');
    }

    public function edit($id = NULL)
    {
        $item = $this->Produk_model->get_by_id($id);
        if (!$item) {
            show_404();
        }

        $this->_rules($id);

        if ($this->form_validation->run() === FALSE) {
            $data['title']  = 'Edit Produk';
            $data['produk'] = $item;
            $this->load->view('layout/header', $data);
            $this->load->view('produk/form', $data);
            $this->load->view('layout/footer');
            return;
        }

        $payload = [
            'kode_produk' => strtoupper(trim($this->input->post('kode_produk', TRUE))),
            'nama_produk' => trim($this->input->post('nama_produk', TRUE)),
            'kategori'    => trim($this->input->post('kategori', TRUE)),
            'harga'       => (float) $this->input->post('harga', TRUE),
            'stok'        => (int) $this->input->post('stok', TRUE),
            'deskripsi'   => trim((string) $this->input->post('deskripsi', TRUE)),
        ];

        $this->Produk_model->update($id, $payload);
        $this->session->set_flashdata('success', 'Data produk berhasil diperbarui.');
        redirect('produk');
    }

    public function delete($id = NULL)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $item = $this->Produk_model->get_by_id($id);
        if (!$item) {
            show_404();
        }

        $this->Produk_model->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('produk');
    }

    private function _rules($id = NULL)
    {
        $unique_rule = '';
        if ($id === NULL) {
            $unique_rule = '|is_unique[produk.kode_produk]';
        } else {
            $current = $this->Produk_model->get_by_id($id);
            $posted  = strtoupper(trim((string) $this->input->post('kode_produk', TRUE)));
            if ($current && $current->kode_produk !== $posted) {
                $unique_rule = '|is_unique[produk.kode_produk]';
            }
        }

        $this->form_validation->set_rules('kode_produk', 'Kode Produk', 'required|trim|max_length[20]' . $unique_rule);
        $this->form_validation->set_rules('nama_produk', 'Nama Produk', 'required|trim|max_length[120]');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|trim|max_length[60]');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim');
    }
}