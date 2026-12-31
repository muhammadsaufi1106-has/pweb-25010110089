</div>
    </div>
</main>

<!-- Footer -->
<footer class="app-footer">
    <strong>Pemrograman Web</strong>
    &middot; CodeIgniter 3
</footer>

</div>

<!-- Pesan dari flashdata, dibaca JavaScript di bawah -->
<div
    id="flash"
    data-success="<?= html_escape($this->session->flashdata('success')) ?>" data-assets="<?= base_url('assets/') ?>"
    hidden>
</div>

<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
<script src="<?= base_url('assets/js/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.validate.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.validate.id.min.js') ?>"></script>
<script src="<?= base_url('assets/js/cropper.min.js') ?>"></script>
<script src="<?= base_url('assets/js/select2.min.js') ?>"></script>
<script src="<?= base_url('assets/js/select2.id.js') ?>"></script>
<script src="<?= base_url('assets/js/summernote-bs5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/summernote-id-ID.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>


</body>
</html>
