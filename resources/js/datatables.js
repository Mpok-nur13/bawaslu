// Import DataTables
import DataTable from 'datatables.net-dt';
import 'datatables.net-responsive-dt';

// Initialize DataTables on page load
document.addEventListener('DOMContentLoaded', function() {
    // Check if DataTable elements exist
    const tables = document.querySelectorAll('.datatable');
    
    tables.forEach(table => {
        new DataTable(table, {
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(difilter dari _MAX_ total data)",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                },
                zeroRecords: "Tidak ada data yang ditemukan",
                emptyTable: "Tidak ada data tersedia"
            },
            order: [[0, 'desc']], // Default sort by first column descending
            columnDefs: [
                {
                    targets: 'no-sort',
                    orderable: false
                }
            ]
        });
    });
});

// Export for use in other files
export default DataTable;
