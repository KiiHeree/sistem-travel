<div>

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
                                                    <label for="first-name-vertical">Title</label>
                                                    <input type="text" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="title"
                                                        value="{{ $mode == 'edit' ? $title : '' }}"
                                                        @if ($mode == 'show') disabled @endif
                                                        placeholder="Title">
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Description</label>
                                                    <textarea @if ($mode == 'show') disabled @endif class="form-control" wire:model.defer="description"
                                                        placeholder="Description">{{ $mode == 'edit' ? $description : '' }}</textarea>
                                                </div>

                                                <div class="form-group">
                                                    <label for="first-name-vertical">Min Person</label>
                                                    <input type="text" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="min_people"
                                                        value="{{ $mode == 'edit' ? $min_people : '' }}"
                                                        @if ($mode == 'show') disabled @endif
                                                        placeholder="Min Person">
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Days</label>
                                                    <input type="text" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="days"
                                                        value="{{ $mode == 'edit' ? $days : '' }}" placeholder="Days"
                                                        @if ($mode == 'show') disabled @endif>
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Price/Person</label>
                                                    <input type="text" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="price_per_person"
                                                        value="{{ $mode == 'edit' ? $price_per_person : '' }}"
                                                        placeholder="Price/Person"
                                                        @if ($mode == 'show') disabled @endif>
                                                </div>
                                                <div class="form-group">
                                                    <label for="first-name-vertical">Package Photo</label>
                                                    <input type="file" id="first-name-vertical" class="form-control"
                                                        wire:model.defer="package_photo"
                                                        @if ($mode == 'show') disabled @endif>
                                                    @if ($mode == 'show' or $mode == 'edit')
                                                        <img src="/storage/{{ $package_photo }}" width="250"
                                                            class="my-2" alt="">
                                                    @endif
                                                </div>
                                                <div class="form-group" x-data>
                                                    <label for="first-name-vertical">Destination</label>
                                                    <select class="form-control" multiple id="destination_id"
                                                        x-on:change="$wire.set('destination_id', [...$el.selectedOptions].map(o => o.value))""
                                                        @if ($mode == 'show') disabled @endif>
                                                        <option value="">Choose Destination</option>
                                                        @foreach ($destination as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ $item->destination_name }}</option>
                                                        @endforeach
                                                        {{-- {{ $mode = 'edit' ? ($destination_id == $item->id ? 'selected' : '') : '' }} --}}
                                                    </select>
                                                </div>

                                            
                                                {{-- <pre>{{ var_export($destination_id, true) }}</pre> --}}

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
                        <button type="button" class="btn btn-light-secondary" wire:click="$set('showModal', false)"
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
