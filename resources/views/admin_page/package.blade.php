<div>
    {{-- <livewire:admin.modal-package-livewire @saved="$refresh"> --}}
    @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible show fade">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last mb-3">
                    <button wire:click="$dispatch('openModal',['create'])"
                        class="btn btn-outline-primary">Create</button>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Package</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-header">
                    Package
                </div>
                <div class="card-body">
                    <div class="dataTable-wrapper dataTable-loading no-footer sortable searchable fixed-columns">
                        <div class="dataTable-container">
                            <table class="table table-striped dataTable-table" id="table">
                                <thead>
                                    <tr>
                                        <th><a href="#" class="dataTable-sorter">No</a></th>
                                        <th><a href="#" class="dataTable-sorter">Title</a></th>
                                        <th><a href="#" class="dataTable-sorter">Description</a></th>
                                        <th><a href="#" class="dataTable-sorter">Min Person</a></th>
                                        <th><a href="#" class="dataTable-sorter">Days</a></th>
                                        <th><a href="#" class="dataTable-sorter">Price/Person</a></th>
                                        <th><a href="#" class="dataTable-sorter">Action</a></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($package as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->title }}</td>
                                            <td>{{ $data->description }}</td>
                                            <td>{{ $data->min_people }}</td>
                                            <td>{{ $data->days }}</td>
                                            <td>{{ $data->price_per_person }}</td>

                                            <td>
                                                <a href="{{ route('show-package', $data->id) }}"
                                                    class="btn icon btn-primary">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <button wire:click="$dispatch('openModal',['edit',{{ $data->id }}])"
                                                    class="btn icon btn-warning">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <button wire:click="delete({{ $data->id }})"
                                                    class="btn icon btn-danger">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </div>

    @livewire('admin.modal-package-livewire')

</div>

@push('js')
    <script>
        $(document).ready(function() {
            $('#table').DataTable();
        });


        document.addEventListener('livewire:init', () => {
            Livewire.on('getpackage', () => {
                // destroy datatable kalo udah di-init sebelumnya
                if ($.fn.DataTable.isDataTable('#table')) {
                    $('#table').DataTable().destroy();
                }

                // inisialisasi ulang setelah update DOM
                setTimeout(() => {
                    $('#table').DataTable();
                }, 100);
            });
        });

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 2000
            });
        @endif
    </script>
@endpush
