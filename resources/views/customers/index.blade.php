@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Data Customers</h1>

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#customerModal" onclick="openAddModal()">+ Tambah Customer</button>

    <div class="mb-3">
        <input type="text" id="search" placeholder="Cari nama..." class="form-control">
        <input type="date" id="start_date" class="form-control mt-2">
        <input type="date" id="end_date" class="form-control mt-2">
        <button class="btn btn-primary mt-2" id="filter">Filter</button>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No Telepon</th>
                <th>Tanggal Registrasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="customer-table"></tbody>
    </table>
    <div id="pagination"></div>
</div>

<!-- Modal -->
<div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="customerModalLabel">Tambah Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="customerForm">
            <input type="hidden" id="customer_id">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" id="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea id="alamat" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label>No Telepon</label>
                <input type="text" id="no_telepon" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tanggal Registrasi</label>
                <input type="date" id="tanggal_registrasi" class="form-control" required>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" onclick="saveCustomer()">Simpan</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
loadData();

function loadData(page = 1) {
    $.get(`/customers/data?page=${page}&search=${$('#search').val()}&start_date=${$('#start_date').val()}&end_date=${$('#end_date').val()}`, function(res) {
        let rows = '';
        res.data.forEach(c => {
            rows += `<tr>
                <td>${c.nama}</td>
                <td>${c.alamat}</td>
                <td>${c.no_telepon}</td>
                <td>${c.tanggal_registrasi}</td>
                <td>
                    <button onclick="editCustomer(${c.id})" class="btn btn-warning btn-sm">Edit</button>
                    <button onclick="deleteCustomer(${c.id})" class="btn btn-danger btn-sm">Hapus</button>
                    <button onclick="detailCustomer(${c.id})" class="btn btn-info btn-sm">Detail</button>
                </td>
            </tr>`;
        });
        $('#customer-table').html(rows);

        let pagination = '';
        for (let i = 1; i <= res.last_page; i++) {
            pagination += `<button onclick="loadData(${i})" class="btn btn-sm ${res.current_page == i ? 'btn-primary' : 'btn-light'}">${i}</button>`;
        }
        $('#pagination').html(pagination);
    });
}

$('#filter').click(function(){
    loadData();
});

$('#search').keyup(function(){
    loadData();
});

function openAddModal() {
    $('#customerModalLabel').text('Tambah Customer');
    $('#customerForm')[0].reset();
    $('#customer_id').val('');
}

function saveCustomer() {
    let id = $('#customer_id').val();
    let url = id ? `/customers/${id}` : '/customers';
    let method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: {
            nama: $('#nama').val(),
            alamat: $('#alamat').val(),
            no_telepon: $('#no_telepon').val(),
            tanggal_registrasi: $('#tanggal_registrasi').val(),
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            $('#customerModal').modal('hide');
            loadData();
        }
    });
}

function editCustomer(id) {
    $.get(`/customers/${id}`, function(data) {
        $('#customerModalLabel').text('Edit Customer');
        $('#customer_id').val(data.id);
        $('#nama').val(data.nama);
        $('#alamat').val(data.alamat);
        $('#no_telepon').val(data.no_telepon);
        $('#tanggal_registrasi').val(data.tanggal_registrasi);
        $('#customerModal').modal('show');
    });
}

function deleteCustomer(id) {
    if(confirm('Yakin mau hapus?')) {
        $.ajax({
            url: `/customers/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                loadData();
            }
        });
    }
}

function detailCustomer(id) {
    $.get(`/customers/${id}`, function(data) {
        alert(`Nama: ${data.nama}\nAlamat: ${data.alamat}\nNo Telepon: ${data.no_telepon}\nTanggal Registrasi: ${data.tanggal_registrasi}`);
    });
}
</script>
@endsection
