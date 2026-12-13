<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.DataTable === 'undefined') {
            return;
        }

        document.querySelectorAll('table[data-datatable]').forEach(function (table) {
            const responsiveWrapper = table.closest('.table-responsive');
            if (responsiveWrapper) {
                responsiveWrapper.classList.remove('table-responsive');
            }

            new DataTable(table, {
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                order: [],
                columnDefs: [
                    { targets: 'no-sort', orderable: false, searchable: false }
                ],
                language: {
                    search: '',
                    searchPlaceholder: 'Cari data...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada data yang cocok.',
                    emptyTable: table.dataset.emptyText || 'Belum ada data.',
                    paginate: {
                        first: '«',
                        last: '»',
                        next: '›',
                        previous: '‹'
                    }
                }
            });
        });
    });
</script>
