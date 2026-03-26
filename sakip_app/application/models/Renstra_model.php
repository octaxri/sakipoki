<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Renstra Model
 * 
 * Model untuk mengelola Rencana Strategis (Renstra) OPD
 * Sesuai PermenPANRB Nomor 88 Tahun 2021
 * 
 * @package SAKIP
 * @subpackage Models
 * @category Perencanaan Kinerja
 */
class Renstra_model extends CI_Model {
    
    /**
     * Nama tabel
     */
    private $table = 'renstra';
    private $table_sasaran = 'renstra_sasaran';
    private $table_tujuan = 'renstra_tujuan';
    private $table_misi = 'renstra_misi';
    
    /**
     * Primary key
     */
    private $pk = 'id';
    
    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Get semua renstra dengan relasi OPD dan Tahun Anggaran
     * 
     * @param array $where Kondisi WHERE
     * @param int $limit Limit hasil
     * @param int $offset Offset hasil
     * @param string $order_by Urutan
     * @return array Hasil query
     */
    public function get_all($where = array(), $limit = 0, $offset = 0, $order_by = 'r.created_at DESC') {
        $this->db->select('r.*, o.nama_opd, o.kode_opd, ta.tahun');
        $this->db->from($this->table . ' r');
        $this->db->join('opd o', 'r.id_opd = o.id');
        $this->db->join('tahun_anggaran ta', 'r.id_tahun_anggaran = ta.id');
        
        if (!empty($where)) {
            $this->db->where($where);
        }
        
        $this->db->order_by($order_by);
        
        if ($limit > 0) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }
    
    /**
     * Get renstra berdasarkan ID
     * 
     * @param int $id ID Renstra
     * @return array|null Data renstra atau null jika tidak ditemukan
     */
    public function get_by_id($id) {
        $this->db->select('r.*, o.nama_opd, o.kode_opd, ta.tahun, 
                          p.username as validated_by_username, 
                          p.nama_lengkap as validated_by_name');
        $this->db->from($this->table . ' r');
        $this->db->join('opd o', 'r.id_opd = o.id');
        $this->db->join('tahun_anggaran ta', 'r.id_tahun_anggaran = ta.id');
        $this->db->join('pengguna p', 'r.validated_by = p.id', 'left');
        $this->db->where('r.id', $id);
        
        $result = $this->db->get()->row_array();
        return $result ? $result : null;
    }
    
    /**
     * Get renstra by OPD dan tahun
     * 
     * @param int $id_opd ID OPD
     * @param int $id_tahun_anggaran ID Tahun Anggaran
     * @return array|null Data renstra atau null
     */
    public function get_by_opd_and_tahun($id_opd, $id_tahun_anggaran) {
        return $this->get_by_id_where([
            'id_opd' => $id_opd,
            'id_tahun_anggaran' => $id_tahun_anggaran
        ]);
    }
    
    /**
     * Get renstra by ID WHERE
     * 
     * @param array $where Kondisi WHERE
     * @return array|null Data renstra atau null
     */
    public function get_by_id_where($where) {
        $this->db->select('r.*, o.nama_opd, o.kode_opd, ta.tahun');
        $this->db->from($this->table . ' r');
        $this->db->join('opd o', 'r.id_opd = o.id');
        $this->db->join('tahun_anggaran ta', 'r.id_tahun_anggaran = ta.id');
        $this->db->where($where);
        
        $result = $this->db->get()->row_array();
        return $result ? $result : null;
    }
    
    /**
     * Insert renstra baru
     * 
     * @param array $data Data renstra
     * @return int ID renstra yang diinsert
     */
    public function insert($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update renstra
     * 
     * @param int $id ID Renstra
     * @param array $data Data yang akan diupdate
     * @return bool True jika berhasil, false jika gagal
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where($this->pk, $id);
        return $this->db->update($this->table, $data);
    }
    
    /**
     * Delete renstra
     * 
     * @param int $id ID Renstra
     * @return bool True jika berhasil, false jika gagal
     */
    public function delete($id) {
        $this->db->where($this->pk, $id);
        return $this->db->delete($this->table);
    }
    
    /**
     * Update status validasi
     * 
     * @param int $id ID Renstra
     * @param string $status Status validasi
     * @param int $validated_by ID user yang memvalidasi
     * @param string|null $notes Catatan validasi
     * @return bool True jika berhasil
     */
    public function update_status_validasi($id, $status, $validated_by = null, $notes = null) {
        $data = [
            'status_validasi' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($validated_by) {
            $data['validated_by'] = $validated_by;
        }
        
        if ($status === 'validated') {
            $data['validated_at'] = date('Y-m-d H:i:s');
        }
        
        if ($notes !== null) {
            $data['notes_validation'] = $notes;
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Get jumlah renstra berdasarkan status
     * 
     * @param int $id_opd ID OPD (opsional)
     * @return array Jumlah per status
     */
    public function count_by_status($id_opd = null) {
        $this->db->select('status_validasi, COUNT(*) as jumlah');
        $this->db->from($this->table);
        
        if ($id_opd) {
            $this->db->where('id_opd', $id_opd);
        }
        
        $this->db->group_by('status_validasi');
        return $this->db->get()->result_array();
    }
    
    /**
     * Get total renstra
     * 
     * @param array $where Kondisi WHERE
     * @return int Total renstra
     */
    public function count_all($where = array()) {
        if (!empty($where)) {
            $this->db->where($where);
        }
        return $this->db->count_all_results($this->table);
    }
    
    // ============================================
    // METODE UNTUK SASARAN STRATEGIS
    // ============================================
    
    /**
     * Get sasaran strategis by renstra
     * 
     * @param int $id_renstra ID Renstra
     * @return array List sasaran
     */
    public function get_sasaran_by_renstra($id_renstra) {
        $this->db->where('id_renstra', $id_renstra);
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get($this->table_sasaran)->result_array();
    }
    
    /**
     * Insert sasaran strategis
     * 
     * @param array $data Data sasaran
     * @return int ID sasaran
     */
    public function insert_sasaran($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->insert($this->table_sasaran, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update sasaran strategis
     * 
     * @param int $id ID Sasaran
     * @param array $data Data update
     * @return bool True jika berhasil
     */
    public function update_sasaran($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table_sasaran, $data);
    }
    
    /**
     * Delete sasaran strategis
     * 
     * @param int $id ID Sasaran
     * @return bool True jika berhasil
     */
    public function delete_sasaran($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table_sasaran);
    }
    
    /**
     * Delete semua sasaran by renstra
     * 
     * @param int $id_renstra ID Renstra
     * @return bool True jika berhasil
     */
    public function delete_sasaran_by_renstra($id_renstra) {
        $this->db->where('id_renstra', $id_renstra);
        return $this->db->delete($this->table_sasaran);
    }
    
    // ============================================
    // METODE UNTUK TUJUAN
    // ============================================
    
    /**
     * Get tujuan by sasaran
     * 
     * @param int $id_sasaran ID Sasaran
     * @return array List tujuan
     */
    public function get_tujuan_by_sasaran($id_sasaran) {
        $this->db->where('id_sasaran', $id_sasaran);
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get($this->table_tujuan)->result_array();
    }
    
    /**
     * Insert tujuan
     * 
     * @param array $data Data tujuan
     * @return int ID tujuan
     */
    public function insert_tujuan($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->insert($this->table_tujuan, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update tujuan
     * 
     * @param int $id ID Tujuan
     * @param array $data Data update
     * @return bool True jika berhasil
     */
    public function update_tujuan($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table_tujuan, $data);
    }
    
    /**
     * Delete tujuan
     * 
     * @param int $id ID Tujuan
     * @return bool True jika berhasil
     */
    public function delete_tujuan($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table_tujuan);
    }
    
    // ============================================
    // METODE UNTUK MISI
    // ============================================
    
    /**
     * Get misi by renstra
     * 
     * @param int $id_renstra ID Renstra
     * @return array List misi
     */
    public function get_misi_by_renstra($id_renstra) {
        $this->db->where('id_renstra', $id_renstra);
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get($this->table_misi)->result_array();
    }
    
    /**
     * Insert misi
     * 
     * @param array $data Data misi
     * @return int ID misi
     */
    public function insert_misi($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->insert($this->table_misi, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update misi
     * 
     * @param int $id ID Misi
     * @param array $data Data update
     * @return bool True jika berhasil
     */
    public function update_misi($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table_misi, $data);
    }
    
    /**
     * Delete misi
     * 
     * @param int $id ID Misi
     * @return bool True jika berhasil
     */
    public function delete_misi($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table_misi);
    }
    
    /**
     * Delete semua misi by renstra
     * 
     * @param int $id_renstra ID Renstra
     * @return bool True jika berhasil
     */
    public function delete_misi_by_renstra($id_renstra) {
        $this->db->where('id_renstra', $id_renstra);
        return $this->db->delete($this->table_misi);
    }
    
    /**
     * Generate kode renstra otomatis
     * 
     * @param string $kode_opd Kode OPD
     * @param int $tahun Tahun
     * @return string Kode renstra
     */
    public function generate_kode_renstra($kode_opd, $tahun) {
        $prefix = 'RENSTRA-' . $kode_opd . '/' . $tahun;
        
        $this->db->select_max('nomor_renstra');
        $this->db->like('nomor_renstra', $prefix, 'after');
        $result = $this->db->get($this->table)->row_array();
        
        if ($result && $result['nomor_renstra']) {
            $last_number = intval(substr($result['nomor_renstra'], -3));
            $new_number = str_pad($last_number + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $new_number = '001';
        }
        
        return $prefix . '-' . $new_number;
    }
    
    /**
     * Check apakah renstra sudah ada untuk OPD dan tahun tertentu
     * 
     * @param int $id_opd ID OPD
     * @param int $id_tahun_anggaran ID Tahun Anggaran
     * @param int|null $exclude_id ID yang dikecualikan (untuk edit)
     * @return bool True jika sudah ada
     */
    public function exists($id_opd, $id_tahun_anggaran, $exclude_id = null) {
        $this->db->where('id_opd', $id_opd);
        $this->db->where('id_tahun_anggaran', $id_tahun_anggaran);
        
        if ($exclude_id) {
            $this->db->where($this->pk . ' !=', $exclude_id);
        }
        
        return $this->db->count_all_results($this->table) > 0;
    }
}
