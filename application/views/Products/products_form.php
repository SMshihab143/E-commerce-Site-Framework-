<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Product</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>

<!-- Card Wrapper -->
    <div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; width: 100%;">
    
    <!-- Card Header -->
            <div class="card-header bg-gradient-primary text-white text-center py-3">
              <h4 class="mb-0">Product Registration Form</h4>
              <div class="mb-3 text-right">
                <a href="<?php echo base_url('Products/index'); ?>" class="btn btn-success"> Back </a>
              </div>
            </div>

    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
          <?php echo $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>
    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

    <div class="card-body">
      
      <form action="<?php echo base_url('Products/store'); ?>" method="post" enctype="multipart/form-data">
        
        <!-- Product Name -->
        <div class="form-group">
          <label for="product_name">Product Name <span class="text-danger">*</span></label>
          <input type="text" name="product_name" id="product_name" class="form-control" required>
        </div>

        <!-- Product Model -->
        <div class="form-group">
          <label for="product_code">Product Model <span class="text-danger">*</span></label>
          <input type="text" name="product_code" id="product_code" class="form-control" required>
        </div>

        <!-- Brand Dropdown -->
        <div class="form-group">
                <label for="brand_id">Brand <span class="text-danger">*</span></label>
                   <select name="brand_id" id="brand_id" class="form-control" required>
                       <option value="">-- Select Brand --</option>
                             <?php foreach($brands as $brand): ?>
                              <?php if($brand->status == 'active'): ?>
                                <option value="<?php echo $brand->id; ?>">
                              <?php echo $brand->brand_name; ?>
                        </option>
                        <?php endif; ?>
                        <?php endforeach; ?>
                   </select>
         </div>


        <!-- Category Dropdown -->
        <div class="form-group">
            <label for="category_id">Category <span class="text-danger">*</span></label>
              <select name="category_id" id="category_id" class="form-control" required>
               <option value="">-- Select Category --</option>
                   <?php foreach($categories as $cat): ?>
                     <?php if($cat->status == 'Available'): ?>  
                      <option value="<?php echo $cat->id; ?>">
                         <?php echo $cat->name; ?>
                      </option>
                    <?php endif; ?>
                 <?php endforeach; ?>
             </select>
         </div>


        <!-- Description -->
        <div class="form-group">
          <label for="description">Description</label>
          <textarea name="description" id="description" class="form-control" rows="3"></textarea>
        </div>

        <!-- Price -->
        <div class="form-group">
          <label for="price">Price <span class="text-danger">*</span></label>
          <input type="number" name="price" id="price" class="form-control" required>
        </div>

        <!-- Available Sizes -->
        <div class="form-group">
          <label>Available Sizes <span class="text-danger">*</span></label><br>
          <label><input type="checkbox" name="sizes[]" value="S"> Small</label>
          <label><input type="checkbox" name="sizes[]" value="M"> Medium</label>
          <label><input type="checkbox" name="sizes[]" value="L"> Large</label>
          <label><input type="checkbox" name="sizes[]" value="XL"> Extra Large</label>
        </div>

        <!-- Available Colors -->
        <div class="form-group">
          <label>Available Colors <span class="text-danger">*</span></label><br>
          <label><input type="checkbox" name="colors[]" value="Red"> Red</label>
          <label><input type="checkbox" name="colors[]" value="Blue"> Blue</label>
          <label><input type="checkbox" name="colors[]" value="Green"> Green</label>
          <label><input type="checkbox" name="colors[]" value="Black"> Black</label>
        </div>

        <!-- Product Image -->
        <div class="form-group">
          <label for="product_image">Product Image</label>
          <input type="file" name="product_image" id="product_image" class="form-control-file" accept="image/*">
        </div>
          <!-- Product Status -->
        <div class="form-group">
        <label>Status <span class="text-danger">*</span></label><br>

         <div class="form-check form-check-inline">
           <input class="form-check-input" type="radio" name="status" id="statusActive" value="In_stock" required>
           <label class="form-check-label" for="statusActive">In Stock</label>
        </div>

       <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="status" id="statusOffline" value="Out_of_Stock" required>
          <label class="form-check-label" for="statusOffline">Out Of Stock</label>
        </div>
     </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-success">Add Product</button>
      
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('scripts'); ?>
</body>
</html>
