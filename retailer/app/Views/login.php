<!DOCTYPE html>
<html lang="en">
   <!--begin::Head-->
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Retailer | Log in</title>
      <!-- Google Font: Source Sans Pro -->
      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
      <!-- Font Awesome -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <!-- icheck bootstrap -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"  crossorigin="anonymous"/>
      <!-- Theme style -->
      <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.css');?>">
      <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css');?>">
      <link rel="shortcut icon" type="image/png" href="#">
      <style>
          .login-title {
    font-weight: 300;
    text-align: center;
    margin-bottom: 20px;
    font-size: 19px;
}
.login-title span{
   font-weight:500; 
}
      </style>
   </head>
   <!--end::Head-->
   <!--begin::Body-->
   <body class="login-page bg-body-secondary">
      <?php if (session()->getFlashdata('error')): ?>
      <p style="color:red;"><?= session()->getFlashdata('error') ?></p>
      <?php endif; ?>
      <?php if (isset($showpassfield) && $showpassfield == "yes"): ?>
        <p style="color:green;">Password updated successfully!</p>
      <?php endif; ?>
      <div class="login-box">
         <div class="login-logo">
            <img src="<?= base_url('assets/images/Ward-Wiz-Logo.png');?>" alt="d-none AdminLTE Logo" class="brand-image" style=" width: 50%; " />
         </div>
          <h4 class="login-title">Welcome to <span>WardWiz PayLock</span> Retailer Portal</h4>
         <!-- /.login-logo -->
         <div class="card">
            <div class="card-body login-card-body">
               <form class="my-4 py-4" method="post" action="<?= base_url('/login') ?>">
                  <?= csrf_field() ?>
                  <div class="input-group mb-3">
                     <input type="email" class="form-control" placeholder="Enter Your Email" name="email" value="<?= isset($email) ? $email : '' ?>" />
                     <div class="input-group-text">
                        <span class="fa fa-envelope"></span>
                     </div>
                  </div>
                  <?php if (isset($showpassfield)) : ?>
                      <div class="input-group mb-3">
                         <input type="password" class="form-control" placeholder="Enter Your Password" name="password" />
                         <div class="input-group-text">
                            <span class="fa fa-lock"></span>
                         </div>
                      </div>
                   <?php endif; ?>
                  <!--begin::Row-->
                  <div class="row">
                     <!-- /.col -->
                     <div class="col-4">
                        <div class="d-grid gap-2">
                           <button type="submit" class="btn btn-primary"><?= isset($showpassfield) ? 'Sign In' : 'Next' ?></button>
                        </div>
                     </div>
                     <!-- /.col -->
                  </div>
                  <!--end::Row-->
               </form>
               <!-- /.social-auth-links -->
               <!--<p class="mb-1 d-none">-->
               <!--   <a href="forgot-password.html">I forgot my password</a>-->
               <!--</p>-->
               <!--<p class="mb-0 d-none">-->
               <!--   <a href="/register" class="text-center">-->
               <!--   Register a new membership-->
               <!--   </a>-->
               <!--</p>-->
               <p class="mb-1"><b>Note: </b>User cannot update the login credentials. If you have forgotten your login credentials, please contact the administrator.</p>
            </div>
            <!-- /.login-card-body -->
         </div>
      </div>
      <!-- /.login-box -->
      <!--begin::Third Party Plugin(OverlayScrollbars)-->
      <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
      <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
      <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script> 
      <script src="<?= base_url('assets/js/adminlte.js');?>"></script>   
      <script src="<?= base_url('assets/js/adminlte.min.js');?>"></script>   
      <!--end::Script-->
   </body>
   <!--end::Body-->
</html>
