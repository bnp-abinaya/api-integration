$(document).ready(function () {
    $('.fulfill-form').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let orderId = form.data('order-id');
        let isDevOrder = form.data('dev-order'); // new data attribute
        let url = isDevOrder
            ? `/yoode-dev-orders/${orderId}/fulfill`
            : `/yoode-orders/${orderId}/fulfill`;

        let data = {
            _token: form.find('input[name="_token"]').val(),
            fulfillment_order_id: form.find('input[name="fulfillment_order_id"]').val(),
            line_item_id: form.find('input[name="line_item_id"]').val(),
            quantity: form.find('input[name="quantity"]').val(),
        };

        $.post(url, data, function (response) {
            showAlert('Line item fulfilled successfully.', 'success');

            // Disable button and mark as fulfilled
            form.find('button[type="submit"]')
                .removeClass('btn-warning')
                .addClass('btn-success')
                .attr('disabled', true)
                .text('Fulfilled');

            // Update fulfillment badge
            let badge = $(`.order-container[data-order-id="${orderId}"]`).find('.fulfillment-status');
            badge
                .removeClass('bg-danger bg-warning bg-success bg-secondary text-dark')
                .addClass('bg-success')
                .text('FULFILLED');

            // Optional: fetch latest status and update dynamically
            updateOrderStatus(orderId);

        }).fail(function (xhr) {
            let error = xhr.responseJSON?.message || 'Error fulfilling line item.';
            showAlert(error, 'danger');
        });
    });

    function showAlert(message, type) {
        $('#ajax-alert')
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert-' + type)
            .text(message)
            .fadeIn();

        setTimeout(() => {
            $('#ajax-alert').fadeOut();
        }, 3000);
    }

    function updateOrderStatus(orderId) {
        const numericId = orderId.split("/").pop();
        fetch(`/order-status/${numericId}`)
            .then(response => response.json())
            .then(data => {
                const status = data.status;
                const badgeClassMap = {
                    'FULFILLED': 'bg-success',
                    'UNFULFILLED': 'bg-danger',
                    'PARTIALLY_FULFILLED': 'bg-warning text-dark'
                };
                const badgeClass = badgeClassMap[status] || 'bg-secondary';

                const badgeHtml = `<span class="badge ${badgeClass}">${status}</span>`;
                document.getElementById(`status-badge-${orderId}`).innerHTML = badgeHtml;
            })
            .catch(error => {
                console.error('Error fetching status:', error);
            });
    }
});
