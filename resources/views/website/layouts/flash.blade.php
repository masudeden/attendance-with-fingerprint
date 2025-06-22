<?php
$ses_msg = Session::has('success');
if (!empty($ses_msg)) {
    ?>
    <div class="frontend alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-bell"></i> &nbsp; <?php echo Session::get('success'); ?>
        <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
}//
$ses_msg = Session::has('error');
if (!empty($ses_msg)) {
    ?>
    <div class="frontend alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-bell"></i> &nbsp; <?php echo Session::get('error'); ?>
        <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
    </div>
<?php
}// ?>
