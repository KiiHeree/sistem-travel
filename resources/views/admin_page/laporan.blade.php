<div>
    @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible show fade">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($isExporting)
        <div wire:poll.2s="checkExport" class="alert alert-success alert-dismissible show fade">
            <p>Menyiapkan file export...</p>
        </div>
    @endif
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <div class="col-12 col-md-6 order-md-1 order-last mb-3" style="row-gap: 10px">
                            <button wire:click="export" @if ($btnExport == false) disabled @endif
                                class="btn btn-outline-success">Export</button>
                        </div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Laporan</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-12 col-md-6 my-2">
                    <form wire:submit.prevent="getLaporan">
                        <div class="form-group">
                            <label for="first-name-vertical">Tanggal Awal</label>
                            <input type="date" id="first-name-vertical" class="form-control"
                                wire:model.defer="tanggal_awal">
                        </div>
                        <div class="form-group">
                            <label for="first-name-vertical">Tanggal Akhir</label>
                            <input type="date" id="first-name-vertical" class="form-control"
                                wire:model.defer="tanggal_akhir">
                        </div>
                        <div class="form-group">
                            <label for="first-name-vertical">Status</label>
                            <select wire:model.defer="status" id="" class="form-control">
                                <option value="">Choose Status</option>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="approved">Approved</option>
                                <option value="done">Rejected</option>
                            </select>
                        </div>
                        <div class="">
                            <button type="submit" class="btn btn-outline-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-header">
                    Laporan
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
                }, 1000);
            });

            Livewire.on('exportReady', (data) => {
                window.location.href = data.fileUrl
            })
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
    </script>
@endpush
