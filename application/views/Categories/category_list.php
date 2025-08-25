<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product Categories List</title>
  <?php $this->load->view('styles'); ?>
</head>
<body>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Product Categories Table</h3>
            <a href="<?php echo base_url('Categories/create'); ?>" class="btn btn-primary float-right">Add New Category</a>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <table id="categoriesTable" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Category Code</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if(!empty($product_categories)): ?>
                    <?php $i = 1; foreach($product_categories as $category): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $category->name; ?></td>
                            <td><?php echo $category->code; ?></td>
                            <td><?php if($category->status == 'Available'): ?> <span class="badge badge-success">Available</span> 
                                   <?php else: ?>
                                    <span class="badge badge-secondary">Unavailable</span>
                                 <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo base_url('Categories/view/'.$category->id); ?>" class="btn btn-info btn-sm" title="View"> 
                                    <i class="fas fa-eye"></i> 
                                </a>
                                <a href="<?php echo base_url('Categories/edit/'.$category->id); ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i> 
                                </a>
                                <a href="<?php echo base_url('Categories/delete/'.$category->id); ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure want to delete this category?');">
                                    <i class="fas fa-trash"></i> 
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No Categories Found</td>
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
