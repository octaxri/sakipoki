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
                        <li class="breadcrumb-item active">Renstra</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            
            <!-- Flash messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <?= $this->session->flashdata('warning'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <?php 
                                $total = 0;
                                foreach($stats as $s) { $total += $s['jumlah']; }
                            ?>
                            <h3><?= $total; ?></h3>
                            <p>Total Renstra</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php 
                                $validated = 0;
                                foreach($stats as $s) { 
                                    if($s['status_validasi'] == 'validated') $validated = $s['jumlah'];
                                }
                                echo $validated; 
                            ?></h3>
                            <p>Divalidasi</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php 
                                $submitted = 0;
                                foreach($stats as $s) { 
                                    if($s['status_validasi'] == 'submitted') $submitted = $s['jumlah'];
                                }
                                echo $submitted; 
                            ?></h3>
                            <p>Menunggu Validasi</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3><?php 
                                $draft = 0;
                                foreach($stats as $s) { 
                                    if($s['status_validasi'] == 'draft') $draft = $s['jumlah'];
                                }
                                echo $draft; 
                            ?></h3>
                            <p>Draft</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Renstra List -->
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Daftar Rencana Strategis</h3>
                    <div class="card-tools">
                        <a href="<?= site_url('opd/renstra/create'); ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Tambah Renstra Baru
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-bordered table-striped">
                        <thead class="bg-primary">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 15%;">Nomor Renstra</th>
                                <th style="width: 10%;">Tahun</th>
                                <th style="width: 15%;">Periode</th>
                                <th style="width: 15%;">Tanggal Penetapan</th>
                                <th style="width: 15%;">Status</th>
                                <th style="width: 15%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($renstras)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                        Belum ada data renstra. Silakan tambah renstra baru.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = $offset + 1; ?>
                                <?php foreach ($renstras as $renstra): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= esc($renstra['nomor_renstra']); ?></strong></td>
                                        <td><?= esc($renstra['tahun']); ?></td>
                                        <td><?= esc($renstra['periode_mulai']); ?> - <?= esc($renstra['periode_selesai']); ?></td>
                                        <td><?= date('d/m/Y', strtotime($renstra['tanggal_penetapan'])); ?></td>
                                        <td>
                                            <?php 
                                                $badge_class = [
                                                    'draft' => 'secondary',
                                                    'submitted' => 'warning',
                                                    'validated' => 'success',
                                                    'rejected' => 'danger'
                                                ];
                                                $status_label = [
                                                    'draft' => 'Draft',
                                                    'submitted' => 'Menunggu Validasi',
                                                    'validated' => 'Divalidasi',
                                                    'rejected' => 'Ditolak'
                                                ];
                                            ?>
                                            <span class="badge badge-<?= $badge_class[$renstra['status_validasi']]; ?>">
                                                <?= $status_label[$renstra['status_validasi']]; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="<?= site_url('opd/renstra/detail/' . $renstra['id']); ?>" 
                                                   class="btn btn-sm btn-info" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($renstra['status_validasi'] != 'validated'): ?>
                                                    <a href="<?= site_url('opd/renstra/edit/' . $renstra['id']); ?>" 
                                                       class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="<?= site_url('opd/renstra/delete/' . $renstra['id']); ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Apakah Anda yakin ingin menghapus renstra ini?')"
                                                       title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($renstra['status_validasi'] == 'draft'): ?>
                                                    <a href="<?= site_url('opd/renstra/submit/' . $renstra['id']); ?>" 
                                                       class="btn btn-sm btn-success" 
                                                       onclick="return confirm('Apakah Anda yakin ingin mensubmit renstra ini untuk validasi?')"
                                                       title="Submit untuk Validasi">
                                                        <i class="fas fa-paper-plane"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                    <?= $pagination; ?>
                </div>
            </div>

        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Auto hide alert after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
});
</script>
