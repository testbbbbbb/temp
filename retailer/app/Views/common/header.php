<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Retailer Portal</title>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"  crossorigin="anonymous"/>
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('/assets/css/adminlte.css');?>">
    <link rel="stylesheet" href="<?= base_url('/assets/css/adminlte.min.css');?>">
    <link rel="shortcut icon" type="image/png" href="#">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- jsvectormap -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css" integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous"/>
    <style>
        .portal-title {
    margin-top: 6px;
}
.mob-show{
    display:none;
}
.mob-hide{
    display:block;
}
.bg-body-secondary {
    --bs-bg-opacity: 1;
    background: linear-gradient(179deg, rgba(42, 123, 155, 1) 0%, rgba(0, 0, 0, 1) 100%, rgba(42, 123, 155, 1) 73%) !important;
}
@media screen and (max-width: 690px) {
  .mob-show{
    display:block;
}
.mob-hide{
    display:none;
}
}
    </style>
</head>
<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">
        <!-- Feedback Modal -->
        <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header" id="feedbackModalHeader">
                <h5 class="modal-title" id="feedbackModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex flex-column align-items-center">
                    <div class="text-center w-100">
                        <i id="feedbackIcon" class="bi fs-1 me-3"></i>
                    </div>
                    <div class="text-center w-100">
                        <p id="feedbackMessage" class="mb-0 fs-5"></p>
                    </div>
                </div>
                <div class="modal-footer" id="show_modal_footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmOkBtn" class="btn btn-danger">Yes</button>
                </div>
            </div>
            </div>
        </div>