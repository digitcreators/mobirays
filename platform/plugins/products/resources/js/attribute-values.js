$(document).ready(function () {
    // Add field
    $('#add-value').on('click', function () {

        let row = `
        <div class="value-row mb-2 d-flex gap-2">

            <input
                type="text"
                name="values[]"
                class="form-control"
                placeholder="Enter value"
            >

            <button type="button" class="btn btn-danger remove-value">
                ✖
            </button>

        </div>`;
        $('#attribute-values-wrapper').append(row);
    });

    // Remove field
    $(document).on('click', '.remove-value', function () {
        $(this).closest('.value-row').remove();
    });
});
