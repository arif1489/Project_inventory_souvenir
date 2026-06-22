<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Edit Profile</h3>
    </div>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Informasi Akun</h5>
                    <p class="text-muted small mb-0">Perbarui username dan foto profil akun Anda.</p>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profile/update') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                <?php if(!empty($user['foto_profil'])): ?>
                                    <img src="<?= base_url('uploads/profile/' . $user['foto_profil']) ?>" id="preview-avatar" class="rounded-circle border" style="width: 120px; height: 120px; object-fit: cover;">
                                <?php else: ?>
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama_user']) ?>&background=6366f1&color=fff&size=120" id="preview-avatar" class="rounded-circle border" style="width: 120px; height: 120px; object-fit: cover;">
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" class="form-control border-start-0" id="username" name="username" value="<?= esc($user['nama_user']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="foto_profil" class="form-label fw-semibold">Foto Profil</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-image text-muted"></i></span>
                                <input type="file" class="form-control border-start-0" id="foto_profil" name="foto_profil" accept="image/*">
                            </div>
                            <small class="text-muted text-start d-block mt-1">Format: JPG, JPEG, atau PNG (Maks. 2MB)</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4" style="background: var(--primary); border: none;">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.getElementById('foto_profil').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-avatar').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
<?= $this->endSection() ?>
