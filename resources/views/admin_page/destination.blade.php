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
                    <button wire:click="create" class="btn btn-outline-primary">Create</button>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Destination</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-header">
                    Destination
                </div>
                <div class="card-body">
                    <div class="dataTable-wrapper dataTable-loading no-footer sortable searchable fixed-columns">
                        <div class="dataTable-container">
                            <table class="table table-striped dataTable-table" id="table">
                                <thead>
                                    <tr>
                                        <th><a href="#" class="dataTable-sorter">No</a></th>
                                        <th><a href="#" class="dataTable-sorter">Name</a></th>
                                        <th><a href="#" class="dataTable-sorter">Categori</a></th>
                                        <th><a href="#" class="dataTable-sorter">Description</a></th>
                                        <th><a href="#" class="dataTable-sorter">Location</a></th>
                                        <th><a href="#" class="dataTable-sorter">Region</a></th>
                                        <th><a href="#" class="dataTable-sorter">Action</a></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($destinations as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->destination_name }}</td>
                                            <td>{{ $data->category->categori_name }}</td>
                                            <td>{{ $data->description }}</td>
                                            <td>{{ $data->location }}</td>
                                            <td>{{ $data->region }}</td>
                                            <td>
                                                <button wire:click="show({{ $data->id }})"
                                                    class="btn icon btn-primary">
                                                    <i class="fa-solid fa-eye"></i>
                                                </button>
                                                <button wire:click="edit({{ $data->id }})"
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
                                    wire:submit.prevent="{{ $mode == 'edit' ? 'update' : 'store' }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Destination Name</label>
                                                    <input type="text" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="destination_name"
                                                        value="{{ $mode == 'edit' ? $destination_name : '' }}"
                                                        @if ($mode == 'show') disabled @endif
                                                        placeholder="Destination Name">
                                                </div>

                                                <div class="form-group">
                                                    <label for="first-name-vertical">Description</label>
                                                    <textarea @if ($mode == 'show') disabled @endif class="form-control" wire:model.defer="description"
                                                        placeholder="Description">{{ $mode == 'edit' ? $description : '' }}</textarea>
                                                </div>

                                                <div class="form-group">
                                                    <label for="first-name-vertical">Location</label>
                                                    <input type="text" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="location"
                                                        value="{{ $mode == 'edit' ? $location : '' }}"
                                                        @if ($mode == 'show') disabled @endif
                                                        placeholder="Location">
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Region</label>
                                                    <input type="text" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="region"
                                                        value="{{ $mode == 'edit' ? $region : '' }}"
                                                        placeholder="Region"
                                                        @if ($mode == 'show') disabled @endif>
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Destination Photo</label>
                                                    <input type="file" id="first-name-vertical"
                                                        class="form-control" wire:model.defer="destination_photo"
                                                        @if ($mode == 'show') disabled @endif>
                                                    @if ($mode == 'show' or $mode == 'edit')
                                                        <img src="/storage/{{ $destination_photo }}" width="250"
                                                            class="my-2" alt="">
                                                    @endif
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Destination Categori</label>
                                                    <select class="form-control" wire:model.defer="category_id"
                                                        @if ($mode == 'show') disabled @endif>
                                                        <option value="">Pilih Categori</option>
                                                        @foreach ($category as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{ $mode = 'edit' ? ($category_id == $item->id ? 'selected' : '') : '' }}>
                                                                {{ $item->categori_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 d-flex justify-content-end">
                                                <button type="submit"
                                                    class="btn btn-primary me-1 mb-1">Submit</button>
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
