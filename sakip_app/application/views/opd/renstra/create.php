<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $page_title; ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('opd/renstra'); ?>">Renstra</a></li>
                        <li class="breadcrumb-item active">Tambah Baru</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Renstra Baru</h3>
                </div>
                
                <?= form_open($action, ['id' => 'formRenstra']); ?>
                <div class="card-body">
                    
                    <!-- Informasi Umum -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_tahun_anggaran">Tahun Anggaran <span class="text-danger">*</span></label>
                                <select name="id_tahun_anggaran" id="id_tahun_anggaran" class="form-control select2" required>
                                    <option value="">-- Pilih Tahun Anggaran --</option>
                                    <?php foreach ($tahun_anggaran as $ta): ?>
                                        <option value="<?= $ta->id; ?>" <?= $ta->status_active ? 'selected' : ''; ?>>
                                            <?= $ta->tahun; ?> <?= $ta->status_active ? '(Aktif)' : ''; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?= form_error('id_tahun_anggaran', '<small class="text-danger">', '</small>'); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_penetapan">Tanggal Penetapan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_penetapan" id="tanggal_penetapan" 
                                       class="form-control" value="<?= set_value('tanggal_penetapan'); ?>" required>
                                <?= form_error('tanggal_penetapan', '<small class="text-danger">', '</small>'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="periode_mulai">Periode Mulai <span class="text-danger">*</span></label>
                                <input type="number" name="periode_mulai" id="periode_mulai" 
                                       class="form-control" value="<?= set_value('periode_mulai', date('Y')); ?>" 
                                       min="2020" max="2100" required>
                                <?= form_error('periode_mulai', '<small class="text-danger">', '</small>'); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="periode_selesai">Periode Selesai <span class="text-danger">*</span></label>
                                <input type="number" name="periode_selesai" id="periode_selesai" 
                                       class="form-control" value="<?= set_value('periode_selesai', date('Y') + 5); ?>" 
                                       min="2020" max="2100" required>
                                <small class="text-muted">Biasanya periode Renstra adalah 5 tahun</small>
                                <?= form_error('periode_selesai', '<small class="text-danger">', '</small>'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Visi -->
                    <div class="form-group">
                        <label for="visi">Visi OPD <span class="text-danger">*</span></label>
                        <textarea name="visi" id="visi" class="form-control" rows="3" 
                                  placeholder="Masukkan visi OPD..." required><?= set_value('visi'); ?></textarea>
                        <small class="text-muted">Visi adalah gambaran masa depan yang ingin dicapai oleh OPD</small>
                        <?= form_error('visi', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <hr>
                    
                    <!-- Misi -->
                    <div class="form-group">
                        <label>Misi OPD</label>
                        <div id="misiContainer">
                            <div class="misi-item mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Misi 1</span>
                                    </div>
                                    <input type="text" name="misi_text[]" class="form-control" 
                                           placeholder="Masukkan misi ke-1">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-success btn-add-misi" title="Tambah Misi">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">Misi adalah langkah-langkah strategis untuk mencapai visi</small>
                    </div>
                    
                    <hr>
                    
                    <!-- Sasaran Strategis -->
                    <div class="form-group">
                        <label>Sasaran Strategis</label>
                        <div id="sasaranContainer">
                            <div class="sasaran-item mb-3 p-3 border rounded">
                                <div class="mb-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Sasaran 1</span>
                                        </div>
                                        <input type="text" name="sasaran_text[]" class="form-control sasaran-input" 
                                               placeholder="Masukkan sasaran strategis ke-1">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-success btn-add-sasaran" title="Tambah Sasaran">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Tujuan untuk Sasaran ini -->
                                <div class="tujuan-container ml-4">
                                    <label class="text-muted">Tujuan:</label>
                                    <div class="tujuan-list">
                                        <div class="tujuan-item mb-2">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Tujuan 1.1</span>
                                                </div>
                                                <input type="text" name="tujuan_0[]" class="form-control tujuan-input" 
                                                       placeholder="Masukkan tujuan ke-1">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-sm btn-info btn-add-tujuan" title="Tambah Tujuan">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">Sasaran strategus adalah target yang ingin dicapai dalam periode Renstra</small>
                    </div>
                    
                </div>
                
                <div class="card-footer">
                    <button type="submit" name="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?= $button; ?>
                    </button>
                    <a href="<?= site_url('opd/renstra'); ?>" class="btn btn-default">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
                <?= form_close(); ?>
            </div>

        </div>
    </section>
</div>

<!-- Template untuk Misi baru -->
<template id="misiTemplate">
    <div class="misi-item mb-2">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Misi X</span>
            </div>
            <input type="text" name="misi_text[]" class="form-control" placeholder="Masukkan misi ke-X">
            <div class="input-group-append">
                <button type="button" class="btn btn-danger btn-remove-misi" title="Hapus Misi">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<!-- Template untuk Sasaran baru -->
<template id="sasaranTemplate">
    <div class="sasaran-item mb-3 p-3 border rounded">
        <div class="mb-2">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Sasaran X</span>
                </div>
                <input type="text" name="sasaran_text[]" class="form-control sasaran-input" 
                       placeholder="Masukkan sasaran strategis ke-X">
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger btn-remove-sasaran" title="Hapus Sasaran">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Tujuan untuk Sasaran ini -->
        <div class="tujuan-container ml-4">
            <label class="text-muted">Tujuan:</label>
            <div class="tujuan-list">
                <div class="tujuan-item mb-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Tujuan X.X</span>
                        </div>
                        <input type="text" name="tujuan_X[]" class="form-control tujuan-input" 
                               placeholder="Masukkan tujuan ke-X">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-sm btn-info btn-add-tujuan" title="Tambah Tujuan">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger btn-remove-tujuan" title="Hapus Tujuan">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4'
    });
    
    // Counter untuk Misi
    let misiCounter = 1;
    
    // Add Misi
    $(document).on('click', '.btn-add-misi', function() {
        misiCounter++;
        const template = $('#misiTemplate').html();
        const newItem = template.replace(/X/g, misiCounter);
        $('#misiContainer').append(newItem);
        updateMisiLabels();
    });
    
    // Remove Misi
    $(document).on('click', '.btn-remove-misi', function() {
        $(this).closest('.misi-item').remove();
        updateMisiLabels();
    });
    
    function updateMisiLabels() {
        $('#misiContainer .misi-item').each(function(index) {
            $(this).find('.input-group-text').text('Misi ' + (index + 1));
        });
        misiCounter = $('#misiContainer .misi-item').length;
    }
    
    // Counter untuk Sasaran
    let sasaranCounter = 1;
    
    // Add Sasaran
    $(document).on('click', '.btn-add-sasaran', function() {
        sasaranCounter++;
        const template = $('#sasaranTemplate').html();
        const newItem = template.replace(/X/g, sasaranCounter);
        $('#sasaranContainer').append(newItem);
        updateSasaranLabels();
    });
    
    // Remove Sasaran
    $(document).on('click', '.btn-remove-sasaran', function() {
        $(this).closest('.sasaran-item').remove();
        updateSasaranLabels();
    });
    
    function updateSasaranLabels() {
        $('#sasaranContainer .sasaran-item').each(function(index) {
            $(this).find('.input-group-text:first').text('Sasaran ' + (index + 1));
        });
        sasaranCounter = $('#sasaranContainer .sasaran-item').length;
    }
    
    // Add Tujuan
    $(document).on('click', '.btn-add-tujuan', function() {
        const sasaranIndex = $(this).closest('.sasaran-item').index('#sasaranContainer .sasaran-item');
        const tujuanList = $(this).closest('.tujuan-list');
        const tujuanCounter = tujuanList.find('.tujuan-item').length + 1;
        
        const newTujuan = `
            <div class="tujuan-item mb-2">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Tujuan ${sasaranIndex + 1}.${tujuanCounter}</span>
                    </div>
                    <input type="text" name="tujuan_${sasaranIndex}[]" class="form-control tujuan-input" 
                           placeholder="Masukkan tujuan ke-${tujuanCounter}">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-sm btn-info btn-add-tujuan" title="Tambah Tujuan">
                            <i class="fas fa-plus"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger btn-remove-tujuan" title="Hapus Tujuan">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        tujuanList.append(newTujuan);
        updateTujuanLabels($(this).closest('.sasaran-item'));
    });
    
    // Remove Tujuan
    $(document).on('click', '.btn-remove-tujuan', function() {
        $(this).closest('.tujuan-item').remove();
        updateTujuanLabels($(this).closest('.sasaran-item'));
    });
    
    function updateTujuanLabels($sasaranItem) {
        const sasaranIndex = $sasaranItem.index('#sasaranContainer .sasaran-item');
        $sasaranItem.find('.tujuan-item').each(function(index) {
            $(this).find('.input-group-text').text('Tujuan ' + (sasaranIndex + 1) + '.' + (index + 1));
            $(this).find('input[name]').attr('name', 'tujuan_' + sasaranIndex + '[]');
        });
    }
    
    // Form validation
    $('#formRenstra').on('submit', function(e) {
        const visi = $('#visi').val().trim();
        if (!visi) {
            e.preventDefault();
            alert('Visi harus diisi!');
            $('#visi').focus();
            return false;
        }
        
        // Validasi minimal 1 misi
        const misiCount = $('input[name="misi_text[]"]').filter(function() {
            return $(this).val().trim() !== '';
        }).length;
        
        if (misiCount === 0) {
            e.preventDefault();
            alert('Minimal harus ada 1 misi!');
            return false;
        }
        
        // Validasi minimal 1 sasaran
        const sasaranCount = $('input[name="sasaran_text[]"]').filter(function() {
            return $(this).val().trim() !== '';
        }).length;
        
        if (sasaranCount === 0) {
            e.preventDefault();
            alert('Minimal harus ada 1 sasaran strategis!');
            return false;
        }
    });
});
</script>

<style>
.sasaran-item {
    background-color: #f8f9fa;
}
.tujuan-container {
    margin-top: 10px;
}
.input-group-text {
    min-width: 100px;
    font-size: 0.875rem;
}
</style>
