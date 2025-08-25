<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?php echo $product->product_name; ?> - Details</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>
<section class="content">

  <div class="container">
    <h2><?php echo $product->product_name; ?> (<?php echo $product->product_code; ?>)</h2>
    <div class="row">
      
      <!-- Image -->
      <div class="col-md-6 text-center">
        <img src="<?php echo base_url('uploads/products/'.$product->product_image); ?>" 
             alt="<?php echo $product->product_name; ?>" 
             style="max-height:300px; object-fit:contain;" class="img-fluid mb-3">
      </div>

      <!-- Details -->
      <div class="col-md-6">
        <p><strong>Brand:</strong> <?php echo $product->brand_name; ?></p>
        <p><strong>Category:</strong> <?php echo $product->category_name; ?></p>
        <p><strong>Model:</strong> <?php echo $product->product_code; ?></p>
        <p><strong>Price:</strong> $<?php echo $product->price; ?></p>
        <p><strong>Description:</strong> <?php echo $product->description; ?></p>

        <!-- Sizes -->
        <?php if(!empty($product->sizes)): ?>
          <p><strong>Available Sizes:</strong>
            <?php echo implode(", ", json_decode($product->sizes)); ?>
          </p>
        <?php endif; ?>

        <!-- Colors -->
        <?php if(!empty($product->colors)): ?>
          <p><strong>Available Colors:</strong>
            <?php echo implode(", ", json_decode($product->colors)); ?>
          </p>
        <?php endif; ?>

        <a href="<?php echo base_url('Products'); ?>" class="btn btn-secondary mt-3">Back to Products</a>
      </div>
    </div>
  </div>

</section>
<?php $this->load->view('scripts'); ?>
</body>
</html>
