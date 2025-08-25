<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product Category</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>



    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

     <!-- Card Wrapper -->
    <div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; width: 100%;">
    
    <!-- Card Header -->
            <div class="card-header bg-gradient-primary text-white text-center py-3">
              <h4 class="mb-0">Edit Product Category</h4>
              <div class="mb-3 text-right">
                <a href="<?php echo base_url('Categories/index'); ?>" class="btn btn-success"> Back </a>
              </div>
            </div>

   <div class="card-body">
        <form class="brand-form" action="<?= base_url('Categories/update/'.$product_categories->id); ?>" method="post">
            <h4 class="text-center mb-4">Edit Category Information</h4>

            <!-- Category Name -->
            <div class="form-group">
                <label>Category Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" 
                       value="<?= set_value('name', $product_categories->name); ?>" required>
                <?= form_error('name'); ?>
            </div>

            <!-- Category Code -->
            <div class="form-group">
                <label>Category Code <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control" 
                       value="<?= set_value('code', $product_categories->code); ?>" required>
                <?= form_error('code'); ?>
            </div>

            <!-- Status -->
            <div class="form-group">
                <label>Status <span class="text-danger">*</span></label><br>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" value="Available" <?= ($product_categories->status == 'Available') ? 'checked' : ''; ?> required>
                    <label class="form-check-label">Available</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" value="Unavailable" <?= ($product_categories->status == 'Unavailable') ? 'checked' : ''; ?> required>
                    <label class="form-check-label">Unavailable</label>
                </div>
            </div>



            <button type="submit" class="btn btn-primary btn-block">Update</button>
        </form>
    </div>
    </div>
</div>

<?php $this->load->view('scripts'); ?>
</body>
</html>
