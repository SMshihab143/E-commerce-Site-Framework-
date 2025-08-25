
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Category Registration Form</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>
  
       <div class="brand-form-page">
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
              <h4 class="mb-0">Category Registration Form</h4>
              <div class="mb-3 text-right">
                <a href="<?php echo base_url('Categories/index'); ?>" class="btn btn-success"> Back </a>
              </div>
            </div>
        
       <div class="card-body">
          <form action="<?= base_url('Categories/store'); ?>" method="post">
              <h4 class="text-center mb-4">Add Product Category</h4>

              <div class="form-group">
                <label>Category Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="name" required>
              </div>

           <div class="form-group">
             <label>Category Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="code" required>
           </div>

            <div class="form-group">
               <label>Status <span class="text-danger">*</span></label><br>

                <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status" id="statusActive" value="Available" required>
                <label class="form-check-label" for="statusActive">Available</label>
                </div>

             <div class="form-check form-check-inline">
               <input class="form-check-input" type="radio" name="status" id="statusOffline" value="Unavailable" required>
               <label class="form-check-label" for="statusOffline">Unavailable</label>
              </div>
           </div>

                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
           </form>
         <div>
       </div>
     </div>
   </div>
    <?php $this->load->view('scripts'); ?>
</body>
</html>
