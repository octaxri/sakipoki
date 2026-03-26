<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Renstra Controller
 * 
 * Controller untuk mengelola Rencana Strategis (Renstra) OPD
 * Sesuai PermenPANRB Nomor 88 Tahun 2021
 * 
 * @package SAKIP
 * @subpackage Controllers
 * @category Perencanaan Kinerja
 * @author System Developer
 */
class Renstra extends CI_Controller {
    
    /**
     * Folder view untuk modul ini
     */
    private $view_folder = 'opd/renstra/';
    
    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct();
        
        // Cek autentikasi
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Load model dan helper
        $this->load->model('Renstra_model');
        $this->load->helper(['form', 'url', 'sakip']);
        $this->load->library(['form_validation', 'pagination']);
        
        // Set data user dari session
        $this->data['user'] = $this->session->userdata();
        $this->data['page_title'] = 'Rencana Strategis (Renstra)';
    }
    
    /**
     * Index - Menampilkan daftar renstra
     * 
     * @return void
     */
    public function index() {
        // Hanya Admin OPD yang bisa akses
        if ($this->data['user']['kode_role'] !== 'admin_opd') {
            show_error('Anda tidak memiliki akses ke halaman ini', 403);
        }
        
        $id_opd = $this->data['user']['id_opd'];
        
        // Konfigurasi pagination
        $config['base_url'] = site_url('opd/renstra/index');
        $config['total_rows'] = $this->Renstra_model->count_all(['r.id_opd' => $id_opd]);
        $config['per_page'] = 10;
        $config['uri_segment'] = 4;
        $config['full_tag_open'] = '<ul class="pagination pagination-sm m-0 float-right">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close'] = '</span></li>';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close'] = '</span></li>';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close'] = '</span></li>';
        
        $this->pagination->initialize($config);
        
        $offset = $this->uri->segment(4) ? $this->uri->segment(4) : 0;
        
        // Get data renstra
        $where = ['r.id_opd' => $id_opd];
        $this->data['renstras'] = $this->Renstra_model->get_all($where, $config['per_page'], $offset);
        $this->data['pagination'] = $this->pagination->create_links();
        
        // Get statistik
        $this->data['stats'] = $this->Renstra_model->count_by_status($id_opd);
        
        $this->data['content'] = $this->view_folder . 'index';
        $this->load->view('layouts/main', $this->data);
    }
    
    /**
     * Create - Form tambah renstra baru
     * 
     * @return void
     */
    public function create() {
        // Hanya Admin OPD yang bisa akses
        if ($this->data['user']['kode_role'] !== 'admin_opd') {
            show_error('Anda tidak memiliki akses ke halaman ini', 403);
        }
        
        $id_opd = $this->data['user']['id_opd'];
        
        // Cek apakah sudah ada renstra untuk tahun aktif
        $tahun_active = $this->db->get_where('tahun_anggaran', ['status_active' => 1])->row();
        
        if ($tahun_active && $this->Renstra_model->exists($id_opd, $tahun_active->id)) {
            $this->session->set_flashdata('warning', 'Renstra untuk tahun anggaran aktif sudah ada. Silakan edit renstra yang sudah ada.');
            redirect('opd/renstra');
        }
        
        $this->data['page_title'] = 'Tambah Renstra Baru';
        $this->data['action'] = site_url('opd/renstra/store');
        $this->data['button'] = 'Simpan';
        $this->data['renstra'] = (object) [
            'id' => '',
            'nomor_renstra' => '',
            'tanggal_penetapan' => '',
            'periode_mulai' => date('Y'),
            'periode_selesai' => date('Y') + 5,
            'visi' => '',
            'misi' => ''
        ];
        
        // Get list tahun anggaran
        $this->data['tahun_anggaran'] = $this->db->get_where('tahun_anggaran', ['status_active' => 1])->result();
        
        // Get data OPD
        $this->data['opd'] = $this->db->get_where('opd', ['id' => $id_opd])->row();
        
        $this->data['content'] = $this->view_folder . 'create';
        $this->load->view('layouts/main', $this->data);
    }
    
    /**
     * Store - Simpan renstra baru
     * 
     * @return void
     */
    public function store() {
        // Hanya Admin OPD yang bisa akses
        if ($this->data['user']['kode_role'] !== 'admin_opd') {
            show_error('Anda tidak memiliki akses ke halaman ini', 403);
        }
        
        // Validasi form
        $this->form_validation->set_rules('id_tahun_anggaran', 'Tahun Anggaran', 'required|integer');
        $this->form_validation->set_rules('tanggal_penetapan', 'Tanggal Penetapan', 'required|valid_date');
        $this->form_validation->set_rules('periode_mulai', 'Periode Mulai', 'required|integer|exact_length[4]');
        $this->form_validation->set_rules('periode_selesai', 'Periode Selesai', 'required|integer|exact_length[4]|greater_than_equal_to[periode_mulai]');
        $this->form_validation->set_rules('visi', 'Visi', 'required|trim|max_length[1000]');
        
        if ($this->form_validation->run() === FALSE) {
            $this->create();
            return;
        }
        
        $id_opd = $this->data['user']['id_opd'];
        $id_tahun_anggaran = $this->input->post('id_tahun_anggaran');
        
        // Cek duplikasi
        if ($this->Renstra_model->exists($id_opd, $id_tahun_anggaran)) {
            $this->session->set_flashdata('error', 'Renstra untuk tahun anggaran ini sudah ada.');
            redirect('opd/renstra/create');
        }
        
        // Generate nomor renstra otomatis
        $opd = $this->db->get_where('opd', ['id' => $id_opd])->row();
        $tahun = $this->db->get_where('tahun_anggaran', ['id' => $id_tahun_anggaran'])->row();
        
        $nomor_renstra = $this->Renstra_model->generate_kode_renstra($opd->kode_opd, $tahun->tahun);
        
        // Prepare data
        $data = [
            'id_opd' => $id_opd,
            'id_tahun_anggaran' => $id_tahun_anggaran,
            'nomor_renstra' => $nomor_renstra,
            'tanggal_penetapan' => $this->input->post('tanggal_penetapan'),
            'periode_mulai' => $this->input->post('periode_mulai'),
            'periode_selesai' => $this->input->post('periode_selesai'),
            'visi' => $this->input->post('visi'),
            'status_validasi' => 'draft'
        ];
        
        // Insert renstra
        $id_renstra = $this->Renstra_model->insert($data);
        
        if ($id_renstra) {
            // Insert misi jika ada
            $misi_array = $this->input->post('misi_text');
            if (!empty($misi_array)) {
                foreach ($misi_array as $urutan => $misi_text) {
                    if (!empty(trim($misi_text))) {
                        $this->Renstra_model->insert_misi([
                            'id_renstra' => $id_renstra,
                            'urutan' => $urutan + 1,
                            'kode_misi' => 'M' . str_pad($urutan + 1, 2, '0', STR_PAD_LEFT),
                            'misi' => trim($misi_text)
                        ]);
                    }
                }
            }
            
            // Insert sasaran strategis jika ada
            $sasaran_array = $this->input->post('sasaran_text');
            if (!empty($sasaran_array)) {
                foreach ($sasaran_array as $urutan => $sasaran_text) {
                    if (!empty(trim($sasaran_text))) {
                        $id_sasaran = $this->Renstra_model->insert_sasaran([
                            'id_renstra' => $id_renstra,
                            'urutan' => $urutan + 1,
                            'kode_sasaran' => 'SS' . str_pad($urutan + 1, 2, '0', STR_PAD_LEFT),
                            'sasaran' => trim($sasaran_text)
                        ]);
                        
                        // Insert tujuan untuk setiap sasaran
                        $tujuan_key = 'tujuan_' . $urutan;
                        $tujuan_array = $this->input->post($tujuan_key);
                        if (!empty($tujuan_array)) {
                            foreach ($tujuan_array as $t_urutan => $tujuan_text) {
                                if (!empty(trim($tujuan_text))) {
                                    $this->Renstra_model->insert_tujuan([
                                        'id_sasaran' => $id_sasaran,
                                        'urutan' => $t_urutan + 1,
                                        'kode_tujuan' => 'T' . str_pad($urutan + 1, 2, '0', STR_PAD_LEFT) . '.' . str_pad($t_urutan + 1, 2, '0', STR_PAD_LEFT),
                                        'tujuan' => trim($tujuan_text)
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
            
            $this->session->set_flashdata('success', 'Renstra berhasil ditambahkan. Nomor: ' . $nomor_renstra);
            redirect('opd/renstra');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan renstra.');
            redirect('opd/renstra/create');
        }
    }
    
    /**
     * Edit - Form edit renstra
     * 
     * @param int $id ID Renstra
     * @return void
     */
    public function edit($id) {
        // Hanya Admin OPD yang bisa akses
        if ($this->data['user']['kode_role'] !== 'admin_opd') {
            show_error('Anda tidak memiliki akses ke halaman ini', 403);
        }
        
        $id_opd = $this->data['user']['id_opd'];
        
        // Get renstra
        $renstra = $this->Renstra_model->get_by_id($id);
        
        if (!$renstra) {
            show_error('Data renstra tidak ditemukan', 404);
        }
        
        // Cek kepemilikan
        if ($renstra['id_opd'] != $id_opd) {
            show_error('Anda tidak memiliki akses ke data ini', 403);
        }
        
        // Cek status validasi
        if ($renstra['status_validasi'] === 'validated') {
            $this->session->set_flashdata('warning', 'Renstra sudah divalidasi dan tidak dapat diedit.');
            redirect('opd/renstra/detail/' . $id);
        }
        
        $this->data['page_title'] = 'Edit Renstra';
        $this->data['action'] = site_url('opd/renstra/update/' . $id);
        $this->data['button'] = 'Update';
        $this->data['renstra'] = (object) $renstra;
        
        // Get misi dan sasaran
        $this->data['misi'] = $this->Renstra_model->get_misi_by_renstra($id);
        $this->data['sasaran'] = $this->Renstra_model->get_sasaran_by_renstra($id);
        
        // Get tujuan untuk setiap sasaran
        $this->data['tujuan'] = [];
        foreach ($this->data['sasaran'] as $s) {
            $this->data['tujuan'][$s['id']] = $this->Renstra_model->get_tujuan_by_sasaran($s['id']);
        }
        
        // Get list tahun anggaran
        $this->data['tahun_anggaran'] = $this->db->get('tahun_anggaran')->result();
        
        // Get data OPD
        $this->data['opd'] = $this->db->get_where('opd', ['id' => $id_opd])->row();
        
        $this->data['content'] = $this->view_folder . 'edit';
        $this->load->view('layouts/main', $this->data);
    }
    
    /**
     * Update - Update renstra
     * 
     * @param int $id ID Renstra
     * @return void
     */
    public function update($id) {
        // Hanya Admin OPD yang bisa akses
        if ($this->data['user']['kode_role'] !== 'admin_opd') {
            show_error('Anda tidak memiliki akses ke halaman ini', 403);
        }
        
        $id_opd = $this->data['user']['id_opd'];
        
        // Get renstra
        $renstra = $this->Renstra_model->get_by_id($id);
        
        if (!$renstra || $renstra['id_opd'] != $id_opd) {
            show_error('Data renstra tidak ditemukan', 404);
        }
        
        // Validasi form
        $this->form_validation->set_rules('tanggal_penetapan', 'Tanggal Penetapan', 'required|valid_date');
        $this->form_validation->set_rules('periode_mulai', 'Periode Mulai', 'required|integer|exact_length[4]');
        $this->form_validation->set_rules('periode_selesai', 'Periode Selesai', 'required|integer|exact_length[4]|greater_than_equal_to[periode_mulai]');
        $this->form_validation->set_rules('visi', 'Visi', 'required|trim|max_length[1000]');
        
        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }
        
        // Prepare data
        $data = [
            'tanggal_penetapan' => $this->input->post('tanggal_penetapan'),
            'periode_mulai' => $this->input->post('periode_mulai'),
            'periode_selesai' => $this->input->post('periode_selesai'),
            'visi' => $this->input->post('visi')
        ];
        
        // Update renstra
        $update = $this->Renstra_model->update($id, $data);
        
        if ($update) {
            // Delete misi dan sasaran lama
            $this->Renstra_model->delete_misi_by_renstra($id);
            $this->Renstra_model->delete_sasaran_by_renstra($id);
            
            // Insert misi baru
            $misi_array = $this->input->post('misi_text');
            if (!empty($misi_array)) {
                foreach ($misi_array as $urutan => $misi_text) {
                    if (!empty(trim($misi_text))) {
                        $this->Renstra_model->insert_misi([
                            'id_renstra' => $id,
                            'urutan' => $urutan + 1,
                            'kode_misi' => 'M' . str_pad($urutan + 1, 2, '0', STR_PAD_LEFT),
                            'misi' => trim($misi_text)
                        ]);
                    }
                }
            }
            
            // Insert sasaran baru
            $sasaran_array = $this->input->post('sasaran_text');
            if (!empty($sasaran_array)) {
                foreach ($sasaran_array as $urutan => $sasaran_text) {
                    if (!empty(trim($sasaran_text))) {
                        $id_sasaran = $this->Renstra_model->insert_sasaran([
                            'id_renstra' => $id,
                            'urutan' => $urutan + 1,
                            'kode_sasaran' => 'SS' . str_pad($urutan + 1, 2, '0', STR_PAD_LEFT),
                            'sasaran' => trim($sasaran_text)
                        ]);
                        
                        // Insert tujuan
                        $tujuan_key = 'tujuan_' . $urutan;
                        $tujuan_array = $this->input->post($tujuan_key);
                        if (!empty($tujuan_array)) {
                            foreach ($tujuan_array as $t_urutan => $tujuan_text) {
                                if (!empty(trim($tujuan_text))) {
                                    $this->Renstra_model->insert_tujuan([
                                        'id_sasaran' => $id_sasaran,
                                        'urutan' => $t_urutan + 1,
                                        'kode_tujuan' => 'T' . str_pad($urutan + 1, 2, '0', STR_PAD_LEFT) . '.' . str_pad($t_urutan + 1, 2, '0', STR_PAD_LEFT),
                                        'tujuan' => trim($tujuan_text)
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
            
            $this->session->set_flashdata('success', 'Renstra berhasil diupdate.');
            redirect('opd/renstra/detail/' . $id);
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate renstra.');
            redirect('opd/renstra/edit/' . $id);
        }
    }
    
    /**
     * Detail - Menampilkan detail renstra
     * 
     * @param int $id ID Renstra
     * @return void
     */
    public function detail($id) {
        $id_opd = $this->data['user']['id_opd'];
        $role = $this->data['user']['kode_role'];
        
        // Evaluator dan Admin OPD bisa lihat detail
        if (!in_array($role, ['admin_opd', 'evaluator', 'admin_kab'])) {
            show_error('Anda tidak memiliki akses ke halaman ini', 403);
        }
        
        // Get renstra
        $renstra = $this->Renstra_model->get_by_id($id);
        
        if (!$renstra) {
            show_error('Data renstra tidak ditemukan', 404);
        }
        
        // Admin OPD hanya bisa lihat milik sendiri
        if ($role === 'admin_opd' && $renstra['id_opd'] != $id_opd) {
            show_error('Anda tidak memiliki akses ke data ini', 403);
        }
        
        $this->data['page_title'] = 'Detail Renstra';
        $this->data['renstra'] = (object) $renstra;
        
        // Get misi dan sasaran
        $this->data['misi'] = $this->Renstra_model->get_misi_by_renstra($id);
        $this->data['sasaran'] = $this->Renstra_model->get_sasaran_by_renstra($id);
        
        // Get tujuan untuk setiap sasaran
        $this->data['tujuan'] = [];
        foreach ($this->data['sasaran'] as $s) {
            $this->data['tujuan'][$s['id']] = $this->Renstra_model->get_tujuan_by_sasaran($s['id']);
        }
        
        $this->data['content'] = $this->view_folder . 'detail';
        $this->load->view('layouts/main', $this->data);
    }
    
    /**
     * Delete - Hapus renstra
     * 
     * @param int $id ID Renstra
     * @return void
     */
    public function delete($id) {
        // Hanya Admin OPD yang bisa akses
        if ($this->data['user']['kode_role'] !== 'admin_opd') {
            show_error('Anda tidak memiliki akses ke halaman ini', 403);
        }
        
        $id_opd = $this->data['user']['id_opd'];
        
        // Get renstra
        $renstra = $this->Renstra_model->get_by_id($id);
        
        if (!$renstra || $renstra['id_opd'] != $id_opd) {
            show_error('Data renstra tidak ditemukan', 404);
        }
        
        // Cek status validasi
        if ($renstra['status_validasi'] === 'validated') {
            $this->session->set_flashdata('error', 'Renstra yang sudah divalidasi tidak dapat dihapus.');
            redirect('opd/renstra');
        }
        
        // Delete renstra (cascade akan menghapus misi, sasaran, tujuan)
        $delete = $this->Renstra_model->delete($id);
        
        if ($delete) {
            $this->session->set_flashdata('success', 'Renstra berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus renstra.');
        }
        
        redirect('opd/renstra');
    }
    
    /**
     * Submit - Submit renstra untuk validasi
     * 
     * @param int $id ID Renstra
     * @return void
     */
    public function submit($id) {
        // Hanya Admin OPD yang bisa akses
        if ($this->data['user']['kode_role'] !== 'admin_opd') {
            show_error('Anda tidak memiliki akses ke halaman ini', 403);
        }
        
        $id_opd = $this->data['user']['id_opd'];
        
        // Get renstra
        $renstra = $this->Renstra_model->get_by_id($id);
        
        if (!$renstra || $renstra['id_opd'] != $id_opd) {
            show_error('Data renstra tidak ditemukan', 404);
        }
        
        // Cek status
        if ($renstra['status_validasi'] !== 'draft') {
            $this->session->set_flashdata('warning', 'Renstra sudah disubmit sebelumnya.');
            redirect('opd/renstra/detail/' . $id);
        }
        
        // Update status
        $update = $this->Renstra_model->update_status_validasi($id, 'submitted');
        
        if ($update) {
            $this->session->set_flashdata('success', 'Renstra berhasil disubmit untuk validasi.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mensubmit renstra.');
        }
        
        redirect('opd/renstra/detail/' . $id);
    }
}
