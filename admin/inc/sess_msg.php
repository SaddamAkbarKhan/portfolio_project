<?php if(isset($_SESSION['success'])): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
            <?php unset($_SESSION['success']); ?>
        </div>
    </div>
<?php endif; ?>
<?php if(isset($_SESSION['error'])): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-success"><?php echo $_SESSION['error']; ?></div>
            <?php unset($_SESSION['error']); ?>
        </div>
    </div>
<?php endif; ?>