{{-- @if ($values->isEmpty())
    <div class="text-muted mb-3">No values found for this attribute.
    </div>
@else
    <div class="row g-2 py-3 mb-3">
        @foreach ($values as $item)
            <div class="col-3"> <input class="form-control bg-light text-muted" type="text" name="attribute_values[]"
                    value="{{ $item->value }}" readonly> </div>
            <div class="col-9">
                <textarea class="form-control" data-counter="400" rows="2" placeholder="Short description" name="description[]"
                    cols="50" id="description">{{ $item->description }}</textarea>
            </div>
        @endforeach
    </div>
@endif --}}
@if ($groupedValues->isEmpty())
    <div class="text-muted fs-4">
        Choose the attributes of this product and then input values of each attribute
    </div>
    @else
    @foreach ($groupedValues as $attributeId => $values)
        <div class="mb-3">
            <div class="fw-bold mb-2">
                {{ $attributes->get($attributeId) ?? 'Attribute #'.$attributeId }}
            </div>

            <div class="row g-2">
                @foreach ($values as $item)
                    <div class="col-3">
                        <input class="form-control bg-light text-muted" type="text"
                               name="attribute_values[{{ $attributeId }}][]" value="{{ $item->value }}" readonly>
                    </div>
                    <div class="col-9">
                        <textarea class="form-control" rows="2" placeholder="Short description"
                                  name="description[]" cols="50"></textarea>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
@endif

