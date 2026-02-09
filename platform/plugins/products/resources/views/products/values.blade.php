<div class="row mb-2">
    <div id="attribute-values-box">
        <div class="text-muted fs-4">Choose the attributes of this product and then input values of each attribute</div>
    </div>
</div>
<div class="row">
    <div class="col-lg-6 mb-3">
        <label for="product_code" class="form-label">Product Code</label>
        <input class="form-control" data-counter="250" placeholder="Name" name="product_code" type="text"
            id="product_code">
    </div>
    <div class="col-lg-6 mb-3">
        <label for="Release Date" class="form-label">Release Date</label>
        <div class="input-group datepicker">
            <input class="form-control flatpickr-input" placeholder="Y-m-d" data-input="" readonly="readonly"
                name="release_date" type="text" value="2026-02-03" id="release_date">
            <button class="btn btn-icon" type="button" data-toggle="data-toggle">
                <svg class="icon icon-left svg-icon-ti-ti-calendar" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path>
                    <path d="M16 3v4"></path>
                    <path d="M8 3v4"></path>
                    <path d="M4 11h16"></path>
                    <path d="M11 15h1"></path>
                    <path d="M12 15v3"></path>
                </svg>

            </button>
            <button class="btn btn-icon   text-danger" type="button" data-clear="data-clear">
                <svg class="icon icon-left svg-icon-ti-ti-x" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M18 6l-12 12"></path>
                    <path d="M6 6l12 12"></path>
                </svg>

            </button>
        </div>
    </div>
    <div class="col-lg-3 form-group">
        <label class="form-label">Price (PKR) <span class="text-danger">*</span></label>
        <input type="number" lang="en" min="0" value="0" placeholder="Price PKR" name="price_pkr"
            class="form-control ">
    </div>
    <div class="col-lg-3 form-group">
        <label class="form-label">Price (USD) <span class="text-danger">*</span></label>
        <input type="number" lang="en" min="0" value="0" placeholder="Price USD" name="price_usd"
            class="form-control ">
    </div>
    <div class="col-lg-3 form-group">
        <label class="form-label">Price (INR) <span class="text-danger">*</span></label>
        <input type="number" lang="en" min="0" value="0" placeholder="Price INR" name="price_inr"
            class="form-control ">
    </div>
    <div class="col-lg-3 form-group">
        <label class="form-label">Price (EU) <span class="text-danger">*</span></label>
        <input type="number" lang="en" min="0" value="0" placeholder="Price EU" name="price_eu"
            class="form-control ">
    </div>

</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // supports id="attribute_ids" OR id="attribute_ids[]"
        const attributeSelect =
            document.querySelector('#attribute_ids') ||
            document.querySelector('#attribute_ids\\[\\]');

        const box = document.getElementById('attribute-values-box');
        if (!attributeSelect || !box) return;

        // ✅ disable & unselect the empty placeholder option
        function disablePlaceholderOption() {
            const emptyOpt = attributeSelect.querySelector('option[value=""]');
            if (emptyOpt) {
                emptyOpt.disabled = true; // cannot be selected
                emptyOpt.selected = false; // remove auto-selected state
            }

            // If select2 is active, sync it
            if (window.$ && $.fn.select2 && $(attributeSelect).data('select2')) {
                // Clear empty selection if it exists
                const val = ($(attributeSelect).val() || []).filter(v => v !== '');
                $(attributeSelect).val(val).trigger('change.select2');
            }
        }

        function getSelectedIds() {
            // if select2 enabled, it returns correct array
            if (window.$ && $.fn.select2 && $(attributeSelect).data('select2')) {
                return ($(attributeSelect).val() || []).filter(Boolean);
            }
            // normal html select
            return Array.from(attributeSelect.selectedOptions).map(o => o.value).filter(Boolean);
        }

        async function loadAttributeValues(ids) {
            if (!ids.length) {
                box.innerHTML =
                    '<div class="text-muted fs-4">Choose the attributes of this product and then input values of each attribute</div>';
                return;
            }

            const url =
            `{{ route('products.attributes.values') }}?ids=${encodeURIComponent(ids.join(','))}`;
            box.innerHTML = '<div class="text-muted">Loading...</div>';

            try {
                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                box.innerHTML = await res.text();
            } catch (e) {
                box.innerHTML = '<div class="text-danger">Failed to load values.</div>';
            }
        }
        // ✅ Run once now
        disablePlaceholderOption();

        // ✅ Also run again after select2 initializes (some panels init select2 after DOMContentLoaded)
        setTimeout(disablePlaceholderOption, 0);
        setTimeout(disablePlaceholderOption, 300);

        // ✅ Bind change (normal + select2)
        const onChange = () => {
            disablePlaceholderOption(); // keep it disabled always
            loadAttributeValues(getSelectedIds());
        };
        // IMPORTANT: bind both normal change and select2 change
        attributeSelect.addEventListener('change', () => loadAttributeValues(getSelectedIds()));

        if (window.$) {
            $(attributeSelect).on('change', () => loadAttributeValues(getSelectedIds()));
        }

        // initial load
        loadAttributeValues(getSelectedIds());
    });
</script>
