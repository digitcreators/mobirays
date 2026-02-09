<div class="form-group">
    <label class="control-label">{{ __('Value') }}</label>

    <div id="attribute-values-wrapper">
        @forelse($values as $value)
            <div class="row more-values mb-3">
                <div class="mb-3 ">
                    <input type="text" name="values[]" class="form-control" value="{{ $value['value'] }}"
                        placeholder="{{ __('Enter Attribute Value') }}">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" data-counter="400" rows="4" placeholder="Short description" 
                        name="description[]" cols="50" id="description">{{ $value['description'] }}</textarea>
                </div>
                <div class="text-end">
                    <button type="button" class="btn btn-danger remove-value">
                        <i class="fa fa-times m-0 pe-2"></i>Remove
                    </button>
                </div>
            </div>
        @empty
            <div class="row more-values mb-3">
                <div class="mb-3 ">
                    <input type="text" name="values[]" class="form-control"
                        placeholder="{{ __('Enter Attribute Value') }}">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" data-counter="400" rows="4" placeholder="Short description" 
                        name="description[]" cols="50" id="description"></textarea>
                </div>
                <div class="text-end">
                    <button type="button" class="btn btn-danger remove-value">
                        <i class="fa fa-times m-0 pe-2"></i>Remove
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    <button type="button" class="w-full btn btn-primary mt-2" id="add-attribute-value">
        <i class="fa fa-plus m-0 pe-2"></i> {{ __('Add More') }}
    </button>
</div>
