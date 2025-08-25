<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Brand Registration Form</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>


    <!-- Flash Success Message -->
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <?php echo $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>

    <!-- Card Wrapper -->
    <div class="container mt-5 d-flex justify-content-center">
  <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; width: 100%;">
    
    <!-- Card Header -->
    <div class="card-header bg-gradient-primary text-white text-center py-3">
      <h4 class="mb-0">Brand Registration Form</h4>
      <div class="mb-3 text-right">
      <a href="<?php echo base_url('Brands/show_brands'); ?>" class="btn btn-success"> Brand List </a>
    </div>
    </div>

    <!-- Card Body -->
    <div class="card-body p-4">
      <form action="<?php echo base_url('Brands/store'); ?>" method="post">
        
        <!-- Brand Name -->
        <div class="form-group mb-3">
          <label for="brandName">Brand Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="brandName" name="brand_name" required placeholder="Enter brand name">
        </div>

        <!-- Brand Code -->
        <div class="form-group mb-3">
          <label for="brandCode">Brand Code <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="brandCode" name="brand_code" required placeholder="Unique code">
        </div>

        <!-- Official Email -->
        <div class="form-group mb-3">
          <label for="email">Official Email Address <span class="text-danger">*</span></label>
          <input type="email" class="form-control" id="email" name="email" required placeholder="example@brand.com">
        </div>

        <!-- Address -->
        <div class="form-group mb-3">
          <label for="address">Address <span class="text-danger">*</span></label>
          <textarea class="form-control" id="address" name="address" rows="2" required placeholder="Enter address"></textarea>
        </div>

        <!-- Contact Info -->
        <label class="mb-1">Contact Info <span class="text-danger">*</span></label>
        <div class="form-group input-group mb-3">
          <div class="input-group-prepend">
            <span class="input-group-text"><i class="fa fa-phone"></i></span>
          </div>
          <select class="form-control col-4" id="country_code" name="country_code" required>
            <option value="+880">(+880)</option>
            <option value="+91">(+91)</option>
            <option value="+92">(+92)</option>
            <option value="+1">(+1)</option>
            <option value="+44">(+44)</option>
            <option value="+971">(+971)</option>
          </select>
          <input type="text" class="form-control" placeholder="Phone" name="phone">
        </div>

        <div class="form-group input-group mb-3">
          <div class="input-group-prepend">
            <span class="input-group-text"><i class="fa fa-mobile-alt"></i></span>
          </div>
          <input type="text" class="form-control" placeholder="Telephone" name="telephone">
        </div>

        <!-- Established At -->
        <div class="form-group mb-3">
          <label for="established_at">Established At <span class="text-danger">*</span></label>
          <input type="number" class="form-control" id="established_at" name="established_at" min="1800" max="2025" step="1" required placeholder="YYYY">
        </div>

        <!-- Status -->
        <div class="form-group mb-3">
          <label>Status <span class="text-danger">*</span></label><br>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status" id="statusActive" value="active" required>
            <label class="form-check-label" for="statusActive">Active</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status" id="statusOffline" value="offline" required>
            <label class="form-check-label" for="statusOffline">Offline</label>
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary w-100">Submit</button>
      </form>
    </div>
  </div>
</div>


  <?php $this->load->view('scripts'); ?>
</body>
</html>
