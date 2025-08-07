<div>
    <div class="page-heading">
        <div class="page-title" style="margin-bottom: 10px">
            <h3 style="font-size: 20px">Profile User</h3>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h3 style="font-size: 15px; margin-bottom: 10px">Foto KTP</h3>
                    <img src="/storage/{{ $user_profile->foto_ktp }}" alt=""
                        style="width: 350px; border-radius: 5%" class="">
                </div>
            </div>

            <div class="card-body card">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="basicInput">Name</label>
                            <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                                value="{{ $user->name }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="basicInput">Email</label>
                            <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                                value="{{ $user->email }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="basicInput">NIK</label>
                            <input type="text" class="form-control" id="basicInput" placeholder="Enter email"
                                value="{{ $user_profile->nik }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="helpInputTop">Alamat</label>
                            <input type="text" class="form-control" id="helpInputTop"
                                value="{{ $user_profile->alamat }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="helperText">No Hp</label>
                            <input type="text" id="helperText" class="form-control" placeholder="Name"
                                value="{{ $user_profile->no_hp }}" disabled>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="disabledInput">Tanggal Lahir</label>
                            <input type="text" class="form-control" id="disabledInput"
                                value="{{ $user_profile->tanggal_lahir }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="disabledInput">Jenis Kelamin</label>
                            <input type="text" class="form-control" id="readonlyInput" readonly="readonly"
                                value="{{ $user_profile->jenis_kelamin == 'P' ? 'Perempuan' : 'Laki-Laki' }}" disabled>
                        </div>
                    </div>
                    <div class="">
                        <a href="{{route('user')}}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
