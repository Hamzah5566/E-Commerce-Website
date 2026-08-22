/**
 * SellitZA front-end behaviour.
 *
 * Replaces the inline scripts that were duplicated across the category pages.
 */

(function () {
    'use strict';

    /* Account dropdown ---------------------------------------------------- */
    const accountMenu = document.querySelector('.account-menu');

    if (accountMenu) {
        const toggle = accountMenu.querySelector('.account-toggle');

        toggle.addEventListener('click', function () {
            const open = accountMenu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
        });

        document.addEventListener('click', function (event) {
            if (!accountMenu.contains(event.target)) {
                accountMenu.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* Message seller dialog ------------------------------------------------ */
    const dialog = document.getElementById('message-dialog');

    if (!dialog) {
        return;
    }

    const thread     = document.getElementById('message-thread');
    const form       = document.getElementById('message-form');
    const productRef = document.getElementById('message-product-id');
    const receiverRef = document.getElementById('message-receiver-id');

    function escapeHtml(value) {
        const span = document.createElement('span');
        span.textContent = value == null ? '' : String(value);
        return span.innerHTML;
    }

    async function loadThread(productId, receiverId) {
        thread.textContent = 'Loading...';

        try {
            const response = await fetch(
                'api/messages.php?product_id=' + encodeURIComponent(productId) +
                '&receiver_id=' + encodeURIComponent(receiverId)
            );

            if (!response.ok) {
                throw new Error('Request failed');
            }

            const data = await response.json();

            if (!data.messages || data.messages.length === 0) {
                thread.innerHTML = '<p class="empty-state">No messages yet. Say hello.</p>';
                return;
            }

            thread.innerHTML = data.messages.map(function (message) {
                const mine = Number(message.sender_id) === Number(data.me);
                return '<div class="message ' + (mine ? 'message-mine' : 'message-theirs') + '">' +
                    escapeHtml(message.message_text) + '</div>';
            }).join('');

            thread.scrollTop = thread.scrollHeight;
        } catch (error) {
            thread.innerHTML = '<p class="empty-state">Could not load the conversation.</p>';
        }
    }

    document.querySelectorAll('.js-message-seller').forEach(function (button) {
        button.addEventListener('click', function () {
            productRef.value  = button.dataset.productId;
            receiverRef.value = button.dataset.sellerId;

            loadThread(button.dataset.productId, button.dataset.sellerId);
            dialog.showModal();
        });
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const body = document.getElementById('message-body').value.trim();

        if (body === '') {
            return;
        }

        await fetch('api/messages.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                product_id: productRef.value,
                receiver_id: receiverRef.value,
                message: body
            })
        });

        document.getElementById('message-body').value = '';
        loadThread(productRef.value, receiverRef.value);
    });
}());
