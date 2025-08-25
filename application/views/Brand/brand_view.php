<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Brand Details</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>
  <div class="container mt-5">
    <div class="card shadow-lg">
      <div class="card-header bg-primary text-white">
        <h3>Brand Details</h3>
        <div class="mb-3 text-right">
          <a href="<?= base_url('Brands/show_brands'); ?>" class="btn btn-secondary">Back</a>
        </div>
      </div>
       
      <div class="card-body">
        <table class="table table-bordered">
          <tr>
            <th>Brand Code</th>
            <td><?= $brand->brand_code; ?></td>
          </tr>
          <tr>
            <th>Brand Name</th>
            <td><?= $brand->brand_name; ?></td>
          </tr>
          <tr>
            <th>Status</th>
            <td><?= ucfirst($brand->status); ?></td>
          </tr>
          <tr>
            <th>Address</th>
            <td><?= $brand->address; ?></td>
          </tr>
          <tr>
            <th>Established At</th>
            <td><?= $brand->established_at; ?></td>
          </tr>
          <tr>
            <th>Country Code</th>
            <td><?= $brand->country_code; ?></td>
          </tr>
          <tr>
            <th>Phone</th>
            <td><?= $brand->phone; ?></td>
          </tr>
          <tr>
            <th>Telephone</th>
            <td><?= $brand->telephone; ?></td>
          </tr>
          <tr>
            <th>Created At</th>
            <td><?= !empty($brand->created_at) ? date("d M Y h:i A", strtotime($brand->created_at)) : '-'; ?></td>
          </tr>
          <tr>
            <th>Updated At</th>
            <td><?= !empty($brand->updated_at) ? date("d M Y h:i A", strtotime($brand->updated_at)) : '-'; ?></td>
          </tr>
        </table>

        
      </div>
    </div>
  </div>
  <?php $this->load->view('scripts'); ?>
</body>
</html>
