document.addEventListener('submit', (event) => {
    const button = event.target.querySelector('[data-loading-label]');

    if (!button) {
        return;
    }

    button.disabled = true;
    button.textContent = button.dataset.loadingLabel;
});

const countdowns = document.querySelectorAll('[data-countdown-seconds]');

if (countdowns.length > 0) {
    let seconds = Math.max(0, Number(countdowns[0].dataset.countdownSeconds) || 0);

    if (seconds > 0) {
        const interval = window.setInterval(() => {
            seconds -= 1;
            const label = seconds > 0 ? `Coba lagi dalam ${seconds} detik.` : 'Silakan coba lagi.';

            countdowns.forEach((element) => {
                element.textContent = label;
            });

            if (seconds <= 0) {
                window.clearInterval(interval);
            }
        }, 1000);
    }
}

const header = document.getElementById('site-header');
const navToggle = document.getElementById('nav-toggle');
const siteMenu = document.getElementById('site-menu');

if (navToggle && siteMenu) {
    const setMenuOpen = (open) => {
        navToggle.setAttribute('aria-expanded', String(open));
        navToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        siteMenu.classList.toggle('hidden', !open);
    };

    navToggle.addEventListener('click', () => {
        setMenuOpen(navToggle.getAttribute('aria-expanded') !== 'true');
    });

    siteMenu.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            setMenuOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            navToggle.focus();
        }
    });
}

if (header) {
    const syncHeader = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 24);
    };

    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });
}

const jobForm = document.querySelector('[data-job-form]');

if (jobForm) {
    const requiredFields = Array.from(jobForm.querySelectorAll('[data-required-field]'));
    const requiredItems = new Map(
        Array.from(document.querySelectorAll('[data-required-item]')).map((item) => [item.dataset.requiredItem, item]),
    );
    const completenessCount = document.querySelector('[data-completeness-count]');
    const completenessBar = document.querySelector('[data-completeness-bar]');
    const completenessFill = document.querySelector('[data-completeness-fill]');

    const statusSelect = jobForm.querySelector('[data-status-select]');
    const statusHint = jobForm.querySelector('[data-status-hint]');
    const dateAppliedWrapper = jobForm.querySelector('#date-applied-wrapper');
    const dateAppliedInput = jobForm.querySelector('#date_applied');
    const deadlineInput = jobForm.querySelector('[data-deadline-input]');
    const deadlinePreview = jobForm.querySelector('[data-deadline-preview]');
    const appliedStatuses = ['applied', 'assessment', 'interview', 'offered', 'rejected'];
    const deadlineHelp = 'Kosongkan bila tidak ada batas waktu. Peringatan hanya muncul untuk lowongan yang belum dilamar.';
    const deadlineLabels = {
        expired: ['Kedaluwarsa', 'border-alert-ink/40 bg-alert-bg text-alert-ink'],
        critical: ['Kurang dari 24 jam', 'border-alert-ink/40 bg-alert-bg text-alert-ink'],
        high: ['1-3 hari lagi', 'border-warn-ink/40 bg-warn-bg text-warn-ink'],
        medium: ['4-7 hari lagi', 'border-note-ink/40 bg-note-bg text-note-ink'],
        normal: ['Lebih dari 7 hari', 'border-ok-ink/40 bg-ok-bg text-ok-ink'],
    };

    const isFilled = (field) => field.value.trim() !== '';

    const updateCompleteness = () => {
        const filledCount = requiredFields.filter(isFilled).length;

        if (completenessCount) {
            completenessCount.textContent = `${filledCount} dari ${requiredFields.length} terisi`;
        }

        if (completenessBar) {
            completenessBar.setAttribute('aria-valuenow', String(filledCount));
            completenessBar.setAttribute('aria-valuemax', String(requiredFields.length));
        }

        if (completenessFill) {
            completenessFill.style.width = requiredFields.length > 0 ? `${(filledCount / requiredFields.length) * 100}%` : '0%';
        }

        requiredItems.forEach((item, fieldId) => {
            const field = document.getElementById(fieldId);
            const state = item.querySelector('[data-required-state]');
            const filled = field ? isFilled(field) : false;

            if (state) {
                state.textContent = filled ? 'Terisi' : 'Belum';
                state.classList.toggle('text-ok-ink', filled);
                state.classList.toggle('text-muted', !filled);
            }
        });
    };

    const updateDeadlinePreview = () => {
        if (!deadlinePreview) {
            return;
        }

        deadlinePreview.textContent = deadlineHelp;

        if (!deadlineInput || !deadlineInput.value) {
            return;
        }

        if (statusSelect && statusSelect.value === 'applied') {
            deadlinePreview.textContent = 'Status sudah dilamar, deadline tidak lagi ditampilkan sebagai peringatan.';
            return;
        }

        const deadline = new Date(`${deadlineInput.value}T00:00:00`);

        if (Number.isNaN(deadline.getTime())) {
            return;
        }

        const days = (deadline - new Date()) / 86400000;
        let urgency = 'normal';

        if (days < 0) {
            urgency = 'expired';
        } else if (days < 1) {
            urgency = 'critical';
        } else if (days <= 3) {
            urgency = 'high';
        } else if (days <= 7) {
            urgency = 'medium';
        }

        const [label, classes] = deadlineLabels[urgency];
        const tag = document.createElement('span');

        deadlinePreview.textContent = '';
        tag.className = `tag ${classes}`;
        tag.textContent = label;
        deadlinePreview.append(tag, document.createTextNode(' Muncul sebagai peringatan deadline di dashboard.'));
    };

    const syncStatus = () => {
        if (!statusSelect) {
            return;
        }

        const selected = statusSelect.selectedOptions[0];

        if (statusHint && selected) {
            statusHint.textContent = selected.dataset.description ?? '';
        }

        const showsAppliedDate = appliedStatuses.includes(statusSelect.value);

        if (dateAppliedWrapper) {
            dateAppliedWrapper.classList.toggle('hidden', !showsAppliedDate);
        }

        if (dateAppliedInput) {
            dateAppliedInput.disabled = !showsAppliedDate;
        }

        updateDeadlinePreview();
    };

    jobForm.querySelectorAll('[data-char-count-for]').forEach((counter) => {
        const field = document.getElementById(counter.dataset.charCountFor);

        if (!field) {
            return;
        }

        const formatter = new Intl.NumberFormat('id-ID');
        const updateCount = () => {
            counter.textContent = `${formatter.format(Array.from(field.value).length)} karakter`;
        };

        field.addEventListener('input', updateCount);
    });

    if (statusSelect) {
        statusSelect.addEventListener('change', syncStatus);
    }

    if (deadlineInput) {
        deadlineInput.addEventListener('input', updateDeadlinePreview);
        deadlineInput.addEventListener('change', updateDeadlinePreview);
    }

    jobForm.addEventListener('input', updateCompleteness);
    jobForm.addEventListener('change', updateCompleteness);

    syncStatus();
    updateCompleteness();
}
