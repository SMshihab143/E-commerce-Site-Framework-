<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Brands List</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Brands Table</h3>
            <a href="<?php echo base_url('Brands/create'); ?>" class="btn btn-primary float-right">Add New Brand</a>
        </div>

        <?php if($this->session->flashdata('success')): ?>
       <div class="alert alert-success">
          <?php echo $this->session->flashdata('success'); ?>
       </div>
        <?php endif; ?>
        <!-- /.card-header -->
        <div class="card-body">
            <table id="brandsTable" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Brand Name</th>
                    <th>Brand Code</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if(!empty($brands)): ?>
                    <?php $i = 1; foreach($brands as $brand): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $brand->brand_name; ?></td>
                            <td><?php echo $brand->brand_code; ?></td>
                            <td><?php echo $brand->email; ?></td>
                            <td><?php if($brand->status == 'active'): ?> <span class="badge badge-success">Active</span> 
                                   <?php else: ?>
                                    <span class="badge badge-secondary">Offline</span>
                                 <?php endif; ?>
                            </td>
                            
                            <td> <a href="<?php echo base_url('Brands/view/'.$brand->id); ?>" class="btn btn-info btn-sm" title="View"> <i class="fas fa-eye"></i> </a>
                            <a href="<?php echo base_url('Brands/edit/'.$brand->id); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i> </a>
                            <a href="<?php echo base_url('Brands/delete/'.$brand->id); ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure want to delete this brand?');"><i class="fas fa-trash"></i> </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
            
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center">No Brands Found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>



<?php $this->load->view('scripts'); ?>



</body>
</html>
