<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>

<!-- Card Wrapper -->
    <div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; width: 100%;">
    
    <!-- Card Header -->
            <div class="card-header bg-gradient-primary text-white text-center py-3">
              <h4 class="mb-0">Product Edit Form</h4>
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
      
      <form action="<?php echo base_url('Products/update/'.$product->id); ?>" method="post" enctype="multipart/form-data">
        
        <!-- Product Name -->
        <div class="form-group">
          <label for="product_name">Product Name</label>
          <input type="text" name="product_name" id="product_name" class="form-control" 
                 value="<?php echo set_value('product_name', $product->product_name); ?>" required>
        </div>

        <!-- Product Model -->
        <div class="form-group">
          <label for="product_code">Product Model</label>
          <input type="text" name="product_code" id="product_code" class="form-control" 
                 value="<?php echo set_value('product_code', $product->product_code); ?>" required>
        </div>

        <!-- Brand Dropdown -->
        <div class="form-group">
          <label for="brand_id">Brand</label>
          <select name="brand_id" id="brand_id" class="form-control" required>
            <option value="">-- Select Brand --</option>
            <?php foreach($brands as $brand): ?>
              <option value="<?php echo $brand->id; ?>" 
                <?php echo ($brand->id == $product->brand_id) ? 'selected' : ''; ?>>
                <?php echo $brand->brand_name; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Category Dropdown -->
        <div class="form-group">
          <label for="category_id">Category</label>
          <select name="category_id" id="category_id" class="form-control" required>
            <option value="">-- Select Category --</option>
            <?php foreach($categories as $cat): ?>
              <option value="<?php echo $cat->id; ?>" 
                <?php echo ($cat->id == $product->category_id) ? 'selected' : ''; ?>>
                <?php echo $cat->name; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Description -->
        <div class="form-group">
          <label for="description">Description</label>
          <textarea name="description" id="description" class="form-control" rows="3"><?php echo set_value('description', $product->description); ?></textarea>
        </div>

        <!-- Price -->
        <div class="form-group">
          <label for="price">Price</label>
          <input type="number" name="price" id="price" class="form-control" 
                 value="<?php echo set_value('price', $product->price); ?>" required>
        </div>

        <!-- Available Sizes -->
        <div class="form-group">
          <label>Available Sizes</label><br>
          <?php $selected_sizes = json_decode($product->sizes, true); ?>
          <label><input type="checkbox" name="sizes[]" value="S" <?php echo (in_array('S', $selected_sizes)) ? 'checked' : ''; ?>> Small</label>
          <label><input type="checkbox" name="sizes[]" value="M" <?php echo (in_array('M', $selected_sizes)) ? 'checked' : ''; ?>> Medium</label>
          <label><input type="checkbox" name="sizes[]" value="L" <?php echo (in_array('L', $selected_sizes)) ? 'checked' : ''; ?>> Large</label>
          <label><input type="checkbox" name="sizes[]" value="XL" <?php echo (in_array('XL', $selected_sizes)) ? 'checked' : ''; ?>> Extra Large</label>
        </div>

        <!-- Available Colors -->
        <div class="form-group">
          <label>Available Colors</label><br>
          <?php $selected_colors = json_decode($product->colors, true); ?>
          <label><input type="checkbox" name="colors[]" value="Red" <?php echo (in_array('Red', $selected_colors)) ? 'checked' : ''; ?>> Red</label>
          <label><input type="checkbox" name="colors[]" value="Blue" <?php echo (in_array('Blue', $selected_colors)) ? 'checked' : ''; ?>> Blue</label>
          <label><input type="checkbox" name="colors[]" value="Green" <?php echo (in_array('Green', $selected_colors)) ? 'checked' : ''; ?>> Green</label>
          <label><input type="checkbox" name="colors[]" value="Black" <?php echo (in_array('Black', $selected_colors)) ? 'checked' : ''; ?>> Black</label>
        </div>

        <!-- Current Product Image -->
        <div class="form-group">
          <label>Current Product Image</label><br>
          <?php if(!empty($product->product_image)): ?>
            <img src="<?php echo base_url('uploads/products/'.$product->product_image); ?>" 
                 alt="Product Image" style="max-height: 150px; display:block; margin-bottom:10px;">
          <?php else: ?>
            <p>No image uploaded.</p>
          <?php endif; ?>
          
          <label for="product_image">Change Image</label>
          <input type="file" name="product_image" id="product_image" class="form-control-file" accept="image/*">
        </div>

        <!-- Product Status -->
        <div class="form-group">
        <label>Status <span class="text-danger">*</span></label><br>

         <div class="form-check form-check-inline">
           <input class="form-check-input" type="radio" name="status" id="statusActive" value="In_Stock" required>
           <label class="form-check-label" for="statusActive">In Stock</label>
        </div>

       <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="status" id="statusOffline" value="Out_of_Stock" required>
          <label class="form-check-label" for="statusOffline">Out Of Stock</label>
        </div>
     </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">Update Product</button>
      
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('scripts'); ?>
</body>
</html>
