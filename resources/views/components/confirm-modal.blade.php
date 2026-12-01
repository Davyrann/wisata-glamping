<x-modal id="app-confirm-modal" title="Konfirmasi Tindakan" title-id="app-confirm-modal-title" max-width="max-w-md">
    <p id="app-confirm-modal-message" class="text-sm text-text-muted leading-relaxed"></p>

    <x-slot:footer>
        <button type="button"
                id="app-confirm-modal-cancel"
                class="w-full sm:w-auto min-h-11 px-4 rounded-md border border-line-strong bg-surface hover:bg-sunken text-text text-xs sm:text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-pine-700">
            Batal
        </button>
        <button type="button"
                id="app-confirm-modal-submit"
                class="w-full sm:w-auto min-h-11 px-4 rounded-md bg-pine-700 hover:bg-pine-600 text-white text-xs sm:text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pine-700">
            Lanjutkan
        </button>
    </x-slot:footer>
</x-modal>

@once
    <script>
        (function () {
            const modal = document.getElementById('app-confirm-modal');
            if (!modal) {
                return;
            }

            const titleEl = document.getElementById('app-confirm-modal-title');
            const messageEl = document.getElementById('app-confirm-modal-message');
            const cancelBtn = document.getElementById('app-confirm-modal-cancel');
            const submitBtn = document.getElementById('app-confirm-modal-submit');
            const closeBtn = modal.querySelector('[data-modal-close="app-confirm-modal"]');

            const primaryToneClasses = ['bg-pine-700', 'hover:bg-pine-600', 'focus-visible:outline-pine-700'];
            const dangerToneClasses = ['bg-danger', 'hover:bg-danger/90', 'focus-visible:outline-danger'];

            let pendingForm = null;
            let pendingSubmitter = null;
            let lastFocused = null;

            function applyButtonTone(tone) {
                const isDanger = tone === 'danger';
                submitBtn.classList.remove(...primaryToneClasses, ...dangerToneClasses);
                submitBtn.classList.add(...(isDanger ? dangerToneClasses : primaryToneClasses));
            }

            function openConfirmModal({ form, submitter = null, message, title, label, tone }) {
                pendingForm = form;
                pendingSubmitter = submitter;
                lastFocused = document.activeElement instanceof HTMLElement ? document.activeElement : null;

                titleEl.textContent = title || 'Konfirmasi Tindakan';
                messageEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                submitBtn.textContent = label || 'Lanjutkan';
                applyButtonTone(tone || 'primary');

                modal.classList.remove('hidden');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                cancelBtn.focus();
            }

            function closeConfirmModal(restoreFocus = true) {
                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');

                pendingForm = null;
                pendingSubmitter = null;

                if (restoreFocus && lastFocused && typeof lastFocused.focus === 'function') {
                    lastFocused.focus();
                }
                lastFocused = null;
            }

            // Intersepsi form dengan atribut data-confirm (validasi HTML5 tetap berjalan lebih dulu sebelum event submit).
            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) {
                    return;
                }

                if (form.dataset.confirmed === '1') {
                    delete form.dataset.confirmed;
                    return;
                }

                event.preventDefault();
                openConfirmModal({
                    form,
                    submitter: event.submitter instanceof HTMLElement ? event.submitter : null,
                    message: form.dataset.confirm,
                    title: form.dataset.confirmTitle,
                    label: form.dataset.confirmLabel,
                    tone: form.dataset.confirmTone,
                });
            });

            // Intersepsi tombol submit dengan atribut data-confirm (mis. tombol formaction dalam satu form).
            document.addEventListener('click', (event) => {
                const target = event.target;
                if (!(target instanceof Element)) {
                    return;
                }

                const trigger = target.closest('button[data-confirm], input[type="submit"][data-confirm]');
                if (!(trigger instanceof HTMLElement)) {
                    return;
                }

                const form = trigger.closest('form');
                if (!(form instanceof HTMLFormElement)) {
                    return;
                }

                if (form.dataset.confirmed === '1') {
                    delete form.dataset.confirmed;
                    return;
                }

                event.preventDefault();

                if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                    return;
                }

                openConfirmModal({
                    form,
                    submitter: trigger,
                    message: trigger.dataset.confirm,
                    title: trigger.dataset.confirmTitle,
                    label: trigger.dataset.confirmLabel,
                    tone: trigger.dataset.confirmTone,
                });
            });

            submitBtn.addEventListener('click', () => {
                if (!pendingForm) {
                    closeConfirmModal(false);
                    return;
                }

                const form = pendingForm;
                const submitter = pendingSubmitter;
                closeConfirmModal(false);

                form.dataset.confirmed = '1';
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit(submitter);
                } else {
                    form.submit();
                }
            });

            cancelBtn.addEventListener('click', () => closeConfirmModal(true));
            closeBtn?.addEventListener('click', () => closeConfirmModal(true));

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeConfirmModal(true);
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeConfirmModal(true);
                }
            });
        })();
    </script>
@endonce
