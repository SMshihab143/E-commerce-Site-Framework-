<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Brand</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>

<!-- Card Wrapper -->
    <div class="container mt-5 d-flex justify-content-center">
  <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; width: 100%;">

    <div class="card-header bg-gradient-primary text-white text-center py-3">
          <h4 class="mb-0">Edit Brand Information</h4>
          <div class="mb-3 text-right">
          <a href="<?php echo base_url('Brands/show_brands'); ?>" class="btn btn-success"> Back </a>
        </div>
        </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <div class="card-body p-4">
        <form class="brand-form" action="<?= base_url('Brands/update/'.$brand->id); ?>" method="post">
            

            <!-- Brand Name -->
            <div class="form-group">
                <label>Brand Name <span class="text-danger">*</span></label>
                <input type="text" name="brand_name" class="form-control" value="<?= set_value('brand_name', $brand->brand_name); ?>" required>
            </div>

            <!-- Brand Code -->
            <div class="form-group">
                <label>Brand Code <span class="text-danger">*</span></label>
                <input type="text" name="brand_code" class="form-control" value="<?= set_value('brand_code', $brand->brand_code); ?>" required>
            </div>

            <!-- Official Email -->
            <div class="form-group">
                <label>Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="<?= set_value('email', $brand->email); ?>" required>
            </div>

            <!-- Address -->
            <div class="form-group">
                <label>Address <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control" rows="2" required><?= set_value('address', $brand->address); ?></textarea>
            </div>

            <!-- Contact Info -->
            <label>Contact Info <span class="text-danger">*</span></label>
            <div class="form-group input-group mb-2">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-phone"></i></span>
                </div>
                <select class="form-control col-4" name="country_code" required>
                    <option value="+880" <?= ($brand->country_code == '+880') ? 'selected' : ''; ?>>(+880)</option>
                    <option value="+91" <?= ($brand->country_code == '+91') ? 'selected' : ''; ?>>(+91)</option>
                    <option value="+92" <?= ($brand->country_code == '+92') ? 'selected' : ''; ?>>(+92)</option>
                    <option value="+1" <?= ($brand->country_code == '+1') ? 'selected' : ''; ?>>(+1)</option>
                    <option value="+44" <?= ($brand->country_code == '+44') ? 'selected' : ''; ?>>(+44)</option>
                    <option value="+971" <?= ($brand->country_code == '+971') ? 'selected' : ''; ?>>(+971)</option>
                </select>
                <input type="text" class="form-control" placeholder="Phone" name="phone" value="<?= set_value('phone', $brand->phone); ?>">
            </div>

            <div class="form-group input-group mb-2">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-mobile-alt"></i></span>
                </div>
                <input type="text" class="form-control" placeholder="Telephone" name="telephone" value="<?= set_value('telephone', $brand->telephone); ?>">
            </div>

            <!-- Established At -->
            <div class="form-group">
                <label>Established At <span class="text-danger">*</span></label>
                <input type="number" name="established_at" class="form-control" min="1800" max="2099" step="1" value="<?= set_value('established_at', $brand->established_at); ?>" required>
            </div>

            <!-- Status -->
            <div class="form-group">
                <label>Status <span class="text-danger">*</span></label><br>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" value="active" <?= ($brand->status == 'active') ? 'checked' : ''; ?> required>
                    <label class="form-check-label">Active</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" value="offline" <?= ($brand->status == 'offline') ? 'checked' : ''; ?> required>
                    <label class="form-check-label">Offline</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Update</button>
        </form>
    </div>
    </div>
    </div>
</div>

<?php $this->load->view('scripts'); ?>
</body>
</html>
