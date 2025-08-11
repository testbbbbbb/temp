        <script>
             // Modal display helper
            function showFeedbackModal(type, message, action = 'NO',onClose = null) {
                const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
                const footer = $('#show_modal_footer');
                if (type === 'success') {
                    $('#feedbackModalHeader').removeClass('bg-danger').addClass('bg-success text-white');
                    $('#feedbackIcon').removeClass().addClass('bi bi-check-circle-fill text-success fs-1 me-3');
                } else {
                    $('#feedbackModalHeader').removeClass('bg-success').addClass('bg-danger text-white');
                    $('#feedbackIcon').removeClass().addClass('bi bi-x-circle-fill text-danger fs-1 me-3');
                }
                // Show/hide footer
                action === "NO" ? footer.hide() : footer.show();

                // Set message
                $('#feedbackMessage').text(message);

                // Show modal
                modal.show();
                // Optional: Trigger callback on modal close
                if (typeof onClose === 'function') {
                    $(modalEl).off('hidden.bs.modal').on('hidden.bs.modal', function () {
                        onClose();
                    });
                }
            }
        </script>

        <!--begin::Footer-->
        <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
            Copyright &copy; 2025&nbsp;
            <a href="#" class="text-decoration-none">Super</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
        </footer>
    </div>
    <!--end::Footer-->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script> 
    <script src="<?= base_url('assets/js/adminlte.js');?>"></script>   
    <script src="<?= base_url('assets/js/adminlte.min.js');?>"></script>   
    <!--end::Script-->

    <!-- OPTIONAL SCRIPTS -->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>


</body>
</html>