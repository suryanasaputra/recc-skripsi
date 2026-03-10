<footer class="footer sticky-footer bg-white">
    <div class="container ">
        <div class="copyright text-center ">
            <span> Assessment Wop <?= date("Y"); ?> &copy; PT Tirta Varia Intipratama</span>
        </div>
    </div>
</footer>
<!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Anda yakin ingin logout?.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="<?= base_url(); ?>login/logout">Logout</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap core JavaScript-->
<!-- <script src="<?= base_url(); ?>assets/vendor/jquery/jquery.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery_cdn.js"></script>
<!-- js untuk bootstrap4  -->
<script src="<?= base_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url(); ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
<!-- Custom scripts for all pages-->
<script src="<?= base_url(); ?>assets/js/sb-admin-2.min.js"></script>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.slim.js" integrity="sha256-HwWONEZrpuoh951cQD1ov2HUK5zA5DwJ1DNUXaM6FsY=" crossorigin="anonymous"></script> -->
<!-- <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"> -->
<!-- </script> -->
<!-- <script src="<?= base_url(); ?>assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url(); ?>assets/js/soal.js"></script> -->

<!-- Page level custom scripts -->
<script>
    $("#mulai-satu").click(function() {
        // alert("test");
        $("#loader").show();
    });

    $("#mulai-wuh").click(function() {
        // alert("test");
        $("#loader").show();
    });
    $("#mulai-wl").click(function() {
        // alert("test");
        $("#loader").show();
    });
    $("#mulai-checker").click(function() {
        // alert("test");
        $("#loader").show();
    });
    $("#mulai-checker-admin").click(function() {
        // alert("test");
        $("#loader").show();
    });
    $("#mulai-wo").click(function() {
        // alert("test");
        $("#loader").show();
    });
</script>
</body>

</html>