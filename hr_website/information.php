<?php include('includes/header.php'); ?>

<div class="container my-5">
    <h2 class="text-center mb-4">Staff Information Overview</h2>
    
    <div class="row g-4">
        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Employees</h5>
                    <p class="card-text">View and manage staff records, roles, and personal information.</p>
                    <a href="employee/index.php" class="btn btn-outline-primary">View Employees</a>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Jobs</h5>
                    <p class="card-text">Access job listings, departments, and position details.</p>
                    <a href="job/index.php" class="btn btn-outline-success">View Jobs</a>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Offices</h5>
                    <p class="card-text">See office locations, head offices, and regional branches.</p>
                    <a href="office/index.php" class="btn btn-outline-warning">View Offices</a>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Insurance</h5>
                    <p class="card-text">Manage employee insurance policies and related records.</p>
                    <a href="insurance/index.php" class="btn btn-outline-danger">View Insurance</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
