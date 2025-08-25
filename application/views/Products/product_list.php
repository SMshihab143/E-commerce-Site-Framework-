<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Products</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>
<section class="content">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Products</h2>
    <a href="<?php echo base_url('Products/create'); ?>" class="btn btn-success">
      + Add Product
    </a>
  </div>

  <!--  Search Filter -->
  <form method="get" action="<?php echo base_url('Products'); ?>" class="row g-2 mb-4">
    <div class="col-md-4">
      <select name="category_id" class="form-control">
        <option value="">-- Search by Category --</option>
        <?php foreach($categories as $cat): ?>
          <option value="<?php echo $cat->id; ?>" 
            <?php echo ($this->input->get('category_id') == $cat->id) ? 'selected' : ''; ?>>
            <?php echo $cat->name; ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-4">
      <select name="brand_id" class="form-control">
        <option value="">-- Search by Brand --</option>
        <?php foreach($brands as $brand): ?>
          <option value="<?php echo $brand->id; ?>" 
            <?php echo ($this->input->get('brand_id') == $brand->id) ? 'selected' : ''; ?>>
            <?php echo $brand->brand_name; ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-4">
      <button type="submit" class="btn btn-primary">Search</button>
      <a href="<?php echo base_url('Products'); ?>" class="btn btn-secondary">Reset</a>
    </div>
  </form>
  <!-- End Search Filter -->

  <?php if($this->session->flashdata('success')): ?>
       <div class="alert alert-success">
          <?php echo $this->session->flashdata('success'); ?>
       </div>
        <?php endif; ?>

  <div class="row">
    <?php if(!empty($products)): ?>
      <?php foreach($products as $product): ?>
        <div class="col-md-4 col-sm-6 mb-4">
          <div class="card card-solid">
            <div class="card-body text-center">
              <img src="<?php echo base_url('uploads/products/'.$product->product_image); ?>" 
                   class="product-image mb-3" 
                   alt="<?php echo $product->product_name; ?>" 
                   style="max-height:200px; object-fit:contain;">

              <h4 class="mt-2"><?php echo $product->product_name; ?> (<?php echo $product->product_code; ?>)</h4>
              <p>Brand: <?php echo $product->brand_name; ?></p>
              <p>Category: <?php echo $product->category_name; ?></p>
              <p><strong>Price:</strong> Tk <?php echo $product->price; ?></p>
              <p><strong>Size:</strong> <?php echo $product->sizes; ?></p>
              <p><strong>Colours:</strong> <?php echo $product->colors; ?></p>
              <p><strong>Status:</strong> 
                 <?php if ($product->status == 'Available'): ?>
                   <span class="badge badge-success">Available</span>
                   <?php elseif ($product->status == 'Out of Stock'): ?>
                     <span class="badge badge-danger">Out of Stock</span>
                   <?php else: ?>
                          <span class="badge badge-secondary"><?php echo $product->status; ?></span>
                   <?php endif; ?>
               </p>

              <!-- Action buttons -->
              <div class="d-flex justify-content-center gap-2">
                <a href="<?php echo base_url('Products/view/'.$product->id); ?>" 
                   class="btn btn-primary btn-sm">View </a>

                <a href="<?php echo base_url('Products/edit/'.$product->id); ?>" 
                   class="btn btn-warning btn-sm mx-1">Edit </a>

                <a href="<?php echo base_url('Products/delete/'.$product->id); ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this product?');">
                   Delete
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12">
        <p>No products found.</p>
      </div>
    <?php endif; ?>
  </div>

</section>
<?php $this->load->view('scripts'); ?>
</body>
</html>
