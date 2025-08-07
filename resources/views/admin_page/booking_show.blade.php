<div>
    <div class="page-heading">
        <div class="page-title" style="margin-bottom: 10px">
            <h3 style="font-size: 20px">User Detail</h3>
        </div>
        <section class="section">
            <div class="card">
                <div class="row p-4">
                    <div class="form-group">
                        <label for="basicInput">Name</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->user->name }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Email</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->user->email }}" disabled>
                    </div>
                    <div class="page-title" style="margin-bottom: 10px">
                        <h3 style="font-size: 20px">Profile User</h3>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">KTP</label>
                        <img src="/storage/{{ $bookings->user->user_profile->foto_ktp }}" alt="" width="500"
                            class="card">
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Nik</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->user->user_profile->nik }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Alamat</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->user->user_profile->alamat }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">No Hp</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->user->user_profile->no_hp }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Tanggal Lahir</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->user->user_profile->tanggal_lahir }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Jenis Kelamin</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->user->user_profile->jenis_kelamin == 'P' ? 'Perempuan' : 'Laki-Laki' }}"
                            disabled>
                    </div>
                </div>
            </div>
            <div class="page-title" style="margin-bottom: 10px">
                <h3 style="font-size: 20px">Package Detail</h3>
            </div>
            <div class="card">
                <div class="row p-4">
                    <div class="form-group">
                        <label for="basicInput">Foto Package</label>
                        <img src="/storage/{{ $bookings->package->package_photo }}" alt="" width="350"
                            class="card">
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Title</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->package->title }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Days</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->package->days }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Min People</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->package->min_people }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Price</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->package->price_per_person }}" disabled>
                    </div>

                    <div class="page-title" style="margin-bottom: 10px">
                        <h3 style="font-size: 20px">Destination</h3>
                    </div>
                    @foreach ($bookings->package->destinations as $data)
                        <div class="page-title" style="margin-bottom: 10px">
                            <h3 style="font-size: 20px">+ ( {{ $loop->iteration }} ) +</h3>
                        </div>
                        <div class="form-group">
                            <label for="basicInput">Foto Destination</label>
                            <img src="/storage/{{ $data->destination_photo }}" alt="" width="250"
                                class="card">
                        </div>
                        <div class="form-group">
                            <label for="basicInput">Name</label>
                            <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                                value="{{ $data->destination_name }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="basicInput">Location</label>
                            <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                                value="{{ $data->location }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="basicInput">Region</label>
                            <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                                value="{{ $data->region }}" disabled>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="page-title" style="margin-bottom: 10px">
                <h3 style="font-size: 20px">Booking Detail</h3>
            </div>
            <div class="card-body card">
                <div class="row p-4">
                    <div class="form-group">
                        <label for="basicInput">Total People</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->total_people }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Total Price</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->total_price }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Status</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->status }}" disabled>
                    </div>
                    <div class="page-title" style="margin-bottom: 10px">
                        <h3 style="font-size: 20px">Payment</h3>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Payment Proof</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->payment->payment_proof }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Status Payment</label>
                        <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                            value="{{ $bookings->payment->status }}" disabled>
                    </div>
                    <div class="">
                        <a href="{{ route('booking') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
