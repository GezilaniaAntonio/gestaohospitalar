</main>
@if (session('create'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Cadastrado com sucesso!',
            showConfirmButton: true
        })
    </script>

@elseif(session('destroy'))
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Eliminado com sucesso!',
            showConfirmButton: true
        })
    </script>

@elseif(session('update'))
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Atulização realizada com sucesso!',
            showConfirmButton: true
        })
    </script>
@elseif(session('edit'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Alterações foram salvas com sucesso!',
            showConfirmButton: true
        })
    </script>
@elseif(session('create_image'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Imagens foram salvas com sucesso!',
            showConfirmButton: true
        })
    </script>
@elseif(session('NoAuth'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Não tem autorização para visualizar esta página!',
            showConfirmButton: false,
            timer: 2500
        })
    </script>
@endif
<script>
    $('#dataTable-1').DataTable({
        autoWidth: true,
        "lengthMenu": [
            [8, 16, 32, -1],
            [8, 16, 32, "All"]
        ],
        "order": [
            [0, 'desc']
        ]
    });
</script>
<script src="/js/sweetalert2.all.min.js"></script>


<script>
    // Replace the <textarea id="editor1"> with a CKEditor 4
    // instance, using default configuration.
    CKEDITOR.replace('editor1');
</script>


{{-- Modais Essenciais --}}
@include('extra.modals.index')

<!-- SCRIPTS -->
<!-- Global Required Scripts Start -->
<script src="/dashboard/js/jquery-3.3.1.min.js"></script>
<script src="/dashboard/js/popper.min.js"></script>
<script src="/dashboard/js/bootstrap.min.js"></script>
<script src="/dashboard/js/perfect-scrollbar.js"> </script>
<script src="/dashboard/js/jquery-ui.min.js"> </script>

<!-- Global Required Scripts End -->
<script src="/dashboard/js/d3.v3.min.js"> </script>
<script src="/dashboard/js/topojson.v1.min.js"> </script>
<script src="/dashboard/js/datamaps.all.min.js"> </script>


<!-- Page Specific Scripts Start -->
<script src="/dashboard/js/slick.min.js"> </script>
<script src="/dashboard/js/moment.js"> </script>
<script src="/dashboard/js/jquery.webticker.min.js"> </script>
<script src="/dashboard/js/Chart.bundle.min.js"> </script>
<script src="/dashboard/js/index-chart.js"> </script>

<!-- Page Specific Scripts Finish -->
<script src="/dashboard/js/calendar.js"></script>
<!-- medboard core JavaScript -->
<script src="/dashboard/js/framework.js"></script>
<!-- Settings -->
<script src="/dashboard/js/settings.js"></script>
</body>

</html>
