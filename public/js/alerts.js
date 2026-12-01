// SweetAlert2 wrapper + declarative confirmation handler + flash notifications
(function () {
    const customClass = {
        popup: 'sultan-swal',
        title: 'sultan-swal-title',
        confirmButton: 'sultan-swal-confirm',
        cancelButton: 'sultan-swal-cancel',
    };

    const Toast = typeof Swal !== 'undefined'
        ? Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4200,
            timerProgressBar: true,
            customClass: {
                popup: 'sultan-swal-toast',
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            },
        })
        : null;

    window.SultanAlert = {
        success(message, title = 'Berhasil') {
            if (!Toast) return;
            Toast.fire({
                icon: 'success',
                iconColor: '#CFAA55',
                title: message,
            });
        },
        error(message, title = 'Perhatian') {
            if (typeof Swal === 'undefined') return;
            Swal.fire({
                icon: 'error',
                iconColor: '#9E4747',
                title,
                text: message,
                confirmButtonText: 'Mengerti',
                customClass,
            });
        },
        confirm({ title = 'Konfirmasi Tindakan', text = '', confirmText = 'Ya, Lanjutkan', cancelText = 'Batal', icon = 'question' }) {
            if (typeof Swal === 'undefined') {
                return Promise.resolve({ isConfirmed: window.confirm(text || title) });
            }
            return Swal.fire({
                icon,
                iconColor: icon === 'warning' ? '#9E4747' : '#136758',
                title,
                text,
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: cancelText,
                reverseButtons: true,
                customClass,
            });
        },
    };

    document.addEventListener('DOMContentLoaded', () => {
        // 1. Trigger flash notifications from server
        const flashEl = document.getElementById('sultan-flash-data');
        if (flashEl) {
            const successMsg = flashEl.dataset.success;
            const errorMsg = flashEl.dataset.error;
            const validationMsg = flashEl.dataset.validation;

            if (successMsg) {
                window.SultanAlert.success(successMsg);
            } else if (errorMsg) {
                window.SultanAlert.error(errorMsg, 'Tidak Dapat Diproses');
            } else if (validationMsg) {
                window.SultanAlert.error(validationMsg, 'Periksa Input Formulir');
            }
        }

        // 2. Intercept forms with [data-confirm]
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (form.dataset.confirmed === 'true') return;

            const confirmMessage = form.dataset.confirm;
            if (!confirmMessage) return;

            e.preventDefault();

            let dynamicText = confirmMessage;
            if (form.dataset.bidConfirm === 'true') {
                const input = form.querySelector('input[name="bid_amount"]');
                const val = input ? parseInt(input.value || '0', 10) : 0;
                if (val > 0) {
                    dynamicText = `Ajukan penawaran BID sebesar Rp ${val.toLocaleString('id-ID')}? Penawaran bersifat mengikat.`;
                }
            }

            window.SultanAlert.confirm({
                title: form.dataset.confirmTitle || 'Konfirmasi',
                text: dynamicText,
                confirmText: form.dataset.confirmYes || 'Ya, Lanjutkan',
                cancelText: form.dataset.confirmNo || 'Batal',
                icon: form.dataset.confirmIcon || 'question',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });
        });
    });
})();
