<div>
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
                    <button wire:click="create"
                        class="btn btn-outline-primary">Create</button>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Categories</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-header">
                    Categories
                </div>
                <div class="card-body">
                    <div class="dataTable-wrapper dataTable-loading no-footer sortable searchable fixed-columns">
                        <div class="dataTable-container">
                            <table class="table table-striped dataTable-table" id="table">
                                <thead>
                                    <tr>
                                        <th><a href="#" class="dataTable-sorter">No</a></th>
                                        <th><a href="#" class="dataTable-sorter">Name</a></th>
                                        <th><a href="#" class="dataTable-sorter">Action</a></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->categori_name }}</td>
                                            <td><button wire:click="edit({{ $data->id }})"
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

    <!-- Modal -->
    @if ($showModal)
        <div class="modal fade text-left show" id="primary" tabindex="-1" aria-labelledby="myModalLabel160"
            style="display: block; padding-right: 17px;" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title white uppercase" id="myModalLabel160">
                            {{ $mode }}
                        </h5>
                    </div>
                    <div class="modal-body">
                        <div class="card-content">
                            <div class="card-body">
                                <form class="form form-vertical"
                                    wire:submit.prevent="{{ $mode == 'edit' ? 'update' : 'store' }}">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Categori Name</label>
                                                    <input type="text" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="categori_name"
                                                        value="{{ $mode == 'edit' ? $categori_name : '' }}"
                                                        @if ($mode == 'show') disabled @endif
                                                        placeholder="Categori Name">
                                                </div>
                                            </div>
                                            <div class="col-12 d-flex justify-content-end">
                                                <button type="submit" class="btn btn-primary me-1 mb-1">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" wire:click="closeModal"
                            data-bs-dismiss="modal">
                            <i class="bx bx-x d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Close</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- @livewire('admin.modal-categories-livewire') --}}
</div>

@push('js')
    <script>
        $(document).ready(function() {
            $('#table').DataTable();
        });

        document.addEventListener('livewire:init', () => {
            Livewire.on('reinitDatatable', () => {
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
