<!DOCTYPE html>
<html>
    <head>
        <title>User List</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    </head>
    <body>
        <div class="constent">
            <?php if ($this->session->flashdata('success')) { ?>
                <div class="alert alert-success text-center">
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php } ?>
            
            <?php if ($this->session->flashdata('error')) { ?>
                <div class="alert alert-danger text-center">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php } ?>
        </div>
        <div class='content'>
            <h2 class="text-center btn-primary">User List</h2>
            <div class="cl-md-4">
                <a href="<?=  site_url('userCreate'); ?>" class="btn btn-primary">Add User</a>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            foreach($user_data as $data){ ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $data->name; ?></td>
                                    <td><?= $data->email; ?></td>
                                    <td>
                                        <a href="#" class="btn btn-info">View</a>
                                        <a href="<?= site_url('userDataEdit/'.$data->user_id); ?>" class="btn btn-primary">Edit</a>
                                        <form action="<?=  site_url('userDataDestroy/'.$data->user_id); ?>" method="POST" style="display:inline-block;"
                                            onsubmit="return confirm('Are you sure you want to delete this user.');">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>
