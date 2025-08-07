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
                    <button wire:click="openModal('create')" class="btn btn-outline-primary">Create</button>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Booking</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-header">
                    Booking
                </div>
                <div class="card-body">
                    <div class="dataTable-wrapper dataTable-loading no-footer sortable searchable fixed-columns">
                        <div class="dataTable-container">
                            <table class="table table-striped dataTable-table" id="table">
                                <thead>
                                    <tr>
                                        <th><a href="#" class="dataTable-sorter">No</a></th>
                                        <th><a href="#" class="dataTable-sorter">User</a></th>
                                        <th><a href="#" class="dataTable-sorter">Package</a></th>
                                        <th><a href="#" class="dataTable-sorter">People</a></th>
                                        <th><a href="#" class="dataTable-sorter">Price</a></th>
                                        <th><a href="#" class="dataTable-sorter">Status</a></th>
                                        <th><a href="#" class="dataTable-sorter">Action</a></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $data)
                                        <tr
                                            class="@if ($data->status == 'pending') table-light
                                        @elseif ($data->status == 'paid')
                                            table-success
                                        @elseif ($data->status == 'approved')
                                        table-info
                                        @elseif ($data->status == 'done')
                                        table-danger @endif">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->user->name }}</td>
                                            <td><a href="{{ route('show-package', $data->package->id) }}"
                                                    style="text-decoration: none;">{{ $data->package->title }}</a>
                                            </td>
                                            <td>{{ $data->total_people }}</td>
                                            <td>{{ $data->total_price }}</td>
                                            <td>{{ $data->status }}</td>
                                            <td>
                                                <a href="{{ route('show-booking', $data->id) }}"
                                                    class="btn icon btn-primary">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                @if ($data->status == 'pending')
                                                    <button wire:click="update('paid',{{ $data->id }})"
                                                        class="btn icon btn-secondary">
                                                        <i class="fa-solid fa-money-bill-wave"></i>
                                                    </button>
                                                @elseif ($data->status == 'paid')
                                                    <button wire:click="update('approved',{{ $data->id }})"
                                                        class="btn icon btn-success">
                                                        <i class="fa-solid fa-check-double"></i>
                                                    </button>
                                                    <button wire:click="update( 'rejected',{{ $data->id }})"
                                                        class="btn icon btn-danger">
                                                        <i class="fa-solid fa-x"></i>
                                                    </button>
                                                @endif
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
                                <form class="form form-vertical" wire:submit.prevent="store">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="first-name-vertical">User</label>
                                                    <select class="form-control" wire:model.defer="userId"
                                                        @if ($mode == 'show') disabled @endif>
                                                        <option value="">Pilih User</option>
                                                        @foreach ($users as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Package</label>
                                                    <select class="form-control" wire:model.defer="packageId"
                                                        id="package">
                                                        <option value="">Pilih Package</option>
                                                        @foreach ($packages as $item)
                                                            <option value="{{ $item->id }}"
                                                                data-price="{{ $item->price_per_person }}">
                                                                {{ $item->title }} - Rp.
                                                                {{ $item->price_per_person }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Total People</label>
                                                    <input type="text" wire:model.defer="total_people"
                                                        id="totalPeople" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Total Price</label>
                                                    <input type="text" id="totalPrice" class="form-control">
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
            Livewire.on('reinitDataTable', () => {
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

        Livewire.on('priceTotal', () => {
            setTimeout(() => {
                const packageSelect = document.getElementById('package');
                const totalPeople = document.getElementById('totalPeople');
                const totalPrice = document.getElementById('totalPrice');

                function calculateTotal() {
                    const selected = packageSelect.options[packageSelect.selectedIndex]
                    const price = selected.dataset.price


                    const people = totalPeople.value
                    const total = price * people

                    totalPrice.value = 'Rp. ' + total
                }
                packageSelect.addEventListener('change', calculateTotal)
                totalPeople.addEventListener('change', calculateTotal)
            }, 1000)

        })



        // @if (session('success'))
        //     Swal.fire({
        //         icon: 'success',
        //         title: '{{ session('success') }}',
        //         showConfirmButton: false,
        //         timer: 2000
        //     });
        // @endif

        // @if (session('error'))
        //     Swal.fire({
        //         icon: 'error',
        //         title: '{{ session('error') }}',
        //         showConfirmButton: false,
        //         timer: 2000
        //     });
        // @endif
    </script>
@endpush
