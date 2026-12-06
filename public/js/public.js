/**
 * ShifaCore Hospital — Public Website Scripts
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initNavbarScroll();
        initFlashAutoDismiss();
        initBookingForm();
        initDoctorFilter();
        initAgeFromDob();
        initFormHelpers();
        initHeroBackgroundVideo();
    });

    /* ── Hero background video (autoplay, loop, faster speed) ── */
    function initHeroBackgroundVideo() {
        var video = document.getElementById('heroBgVideo');
        if (!video) return;

        video.muted = true;
        video.defaultMuted = true;
        video.loop = true;
        video.playsInline = true;
        video.playbackRate = 2.5;

        var tryPlay = function () {
            var playPromise = video.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(function () {
                    // Retry once user interacts (browser autoplay policies)
                    var unlock = function () {
                        video.play().catch(function () {});
                        document.removeEventListener('click', unlock);
                        document.removeEventListener('touchstart', unlock);
                    };
                    document.addEventListener('click', unlock, { once: true });
                    document.addEventListener('touchstart', unlock, { once: true });
                });
            }
        };

        if (video.readyState >= 2) {
            tryPlay();
        } else {
            video.addEventListener('loadeddata', tryPlay, { once: true });
        }

        video.addEventListener('ratechange', function () {
            if (video.playbackRate !== 2.5) {
                video.playbackRate = 2.5;
            }
        });
    }

    /* ── Navbar shrink on scroll ── */
    function initNavbarScroll() {
        var nav = document.querySelector('.sc-navbar');
        if (!nav) return;

        function onScroll() {
            if (window.scrollY > 40) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ── Flash messages auto-dismiss ── */
    function initFlashAutoDismiss() {
        document.querySelectorAll('.flash-wrap .alert-dismissible').forEach(function (el) {
            setTimeout(function () {
                var btn = el.querySelector('.btn-close');
                if (btn) btn.click();
            }, 6000);
        });
    }

    /* ── Form helpers ── */
    function initFormHelpers() {
        document.querySelectorAll('[data-confirm]').forEach(function (el) {
            el.addEventListener('submit', function (e) {
                var msg = el.getAttribute('data-confirm') || 'Are you sure?';
                if (!window.confirm(msg)) e.preventDefault();
            });
        });

        document.querySelectorAll('input[type="tel"]').forEach(function (input) {
            input.addEventListener('blur', function () {
                var v = input.value.replace(/\s+/g, ' ').trim();
                input.value = v;
            });
        });
    }

    /* ── DOB → Age helper ── */
    function initAgeFromDob() {
        var dob = document.getElementById('date_of_birth');
        var age = document.getElementById('age');
        if (!dob || !age) return;

        function calc() {
            if (!dob.value) {
                age.value = '';
                return;
            }
            var birth = new Date(dob.value);
            var today = new Date();
            var years = today.getFullYear() - birth.getFullYear();
            var m = today.getMonth() - birth.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) years--;
            age.value = years >= 0 ? years : '';
        }

        dob.addEventListener('change', calc);
        calc();
    }

    /* ── Doctor department / search filter (Find a Doctor) ── */
    function initDoctorFilter() {
        var select = document.getElementById('filter-department');
        var search = document.getElementById('doctor-search');
        if (!select && !search) return;

        function applyFilter() {
            var deptId = select ? select.value : '';
            var q = search ? String(search.value || '').trim().toLowerCase() : '';
            document.querySelectorAll('#doctors-grid .doctor-grid-item, #doctors-grid [data-department-id]').forEach(function (card) {
                var deptMatch = !deptId || card.getAttribute('data-department-id') === deptId;
                var hay = card.getAttribute('data-search') || card.textContent.toLowerCase();
                var textMatch = !q || hay.indexOf(q) !== -1;
                card.style.display = (deptMatch && textMatch) ? '' : 'none';
            });
        }

        if (select) select.addEventListener('change', applyFilter);
        if (search) search.addEventListener('input', applyFilter);
        applyFilter();
    }

    /* ── Single-page appointment booking form ── */
    function initBookingForm() {
        var formCard = document.getElementById('booking-form');
        var form = document.getElementById('appointment-booking-form');
        if (!formCard || !form) return;

        var deptSelect = document.getElementById('department_id');
        var doctorSelect = document.getElementById('doctor_id');
        var dateInput = document.getElementById('appointment_date');
        var slotsWrap = document.getElementById('slots-container');
        var slotHidden = document.getElementById('appointment_time');
        var availabilityHint = document.getElementById('doctor-availability-hint');
        var selectedSlot = null;

        function selectedDoctorDays() {
            if (!doctorSelect || !doctorSelect.value) return [];
            var opt = doctorSelect.options[doctorSelect.selectedIndex];
            if (!opt) return [];
            try {
                var days = JSON.parse(opt.getAttribute('data-availability-days') || '[]');
                return Array.isArray(days) ? days : [];
            } catch (e) {
                return [];
            }
        }

        function updateAvailabilityHint() {
            if (!availabilityHint) return;
            var days = selectedDoctorDays();
            if (!doctorSelect.value || !days.length) {
                availabilityHint.classList.add('d-none');
                availabilityHint.textContent = '';
                return;
            }
            availabilityHint.classList.remove('d-none');
            availabilityHint.innerHTML = '<i class="fa-solid fa-calendar-day me-1"></i> Available days: <strong>' + days.join(', ') + '</strong>';
        }

        function dateMatchesDoctorAvailability(dateValue) {
            var days = selectedDoctorDays();
            if (!dateValue || !days.length) return true;
            var parts = dateValue.split('-');
            if (parts.length !== 3) return true;
            var dt = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
            var names = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            return days.indexOf(names[dt.getDay()]) !== -1;
        }

        function resetSlots(message) {
            if (slotsWrap) {
                slotsWrap.innerHTML = '<p class="text-muted mb-0">' + (message || 'Select a doctor and date to load available slots.') + '</p>';
            }
            if (slotHidden) slotHidden.value = '';
            selectedSlot = null;
        }

        function tryLoadSlots() {
            updateAvailabilityHint();
            if (!(doctorSelect && dateInput && slotsWrap)) return;
            if (!(doctorSelect.value && dateInput.value)) {
                resetSlots();
                return;
            }

            if (!dateMatchesDoctorAvailability(dateInput.value)) {
                resetSlots('Selected date is outside this doctor’s available days. Please choose one of: <strong>' + selectedDoctorDays().join(', ') + '</strong>.');
                return;
            }

            loadAvailableSlots(doctorSelect.value, dateInput.value, slotsWrap, slotHidden, function (slot) {
                selectedSlot = slot;
            });
        }

        if (deptSelect && doctorSelect) {
            deptSelect.addEventListener('change', function () {
                var keepDoctor = doctorSelect.value;
                loadDoctorsByDepartment(deptSelect.value, doctorSelect).then(function () {
                    if (keepDoctor) {
                        doctorSelect.value = keepDoctor;
                    }
                    updateAvailabilityHint();
                    tryLoadSlots();
                });
                resetSlots();
            });
        }

        if (doctorSelect) doctorSelect.addEventListener('change', tryLoadSlots);
        if (dateInput) dateInput.addEventListener('change', tryLoadSlots);

        form.addEventListener('submit', function (e) {
            var required = form.querySelectorAll('[required]');
            for (var i = 0; i < required.length; i++) {
                var el = required[i];
                if (!el.value) {
                    e.preventDefault();
                    el.classList.add('is-invalid');
                    el.focus();
                    return;
                }
                el.classList.remove('is-invalid');
            }

            if (slotHidden && !slotHidden.value) {
                e.preventDefault();
                alert('Please select an available time slot.');
                if (slotsWrap) slotsWrap.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        // Prefill department/doctor from Find a Doctor / profile links
        var prefillDept = deptSelect ? deptSelect.value : '';
        var prefillDoctor = doctorSelect ? doctorSelect.value : '';
        if (prefillDept && doctorSelect) {
            loadDoctorsByDepartment(prefillDept, doctorSelect).then(function () {
                if (prefillDoctor) doctorSelect.value = prefillDoctor;
                updateAvailabilityHint();
                tryLoadSlots();
            });
        } else {
            updateAvailabilityHint();
        }
    }

    /**
     * AJAX stub: load doctors for a department.
     * Expects GET /api/public/doctors?department_id=ID → JSON [{id, name}, ...]
     * Falls back to filtering <option data-department-id> if present.
     */
    function loadDoctorsByDepartment(departmentId, selectEl) {
        selectEl.innerHTML = '<option value="">Loading doctors…</option>';
        selectEl.disabled = true;

        var url = (selectEl.dataset.doctorsUrl || '/api/public/doctors') +
            '?department_id=' + encodeURIComponent(departmentId || '');

        return fetch(url, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Doctors endpoint unavailable');
                return res.json();
            })
            .then(function (data) {
                var list = Array.isArray(data) ? data : (data.doctors || data.data || []);
                selectEl.innerHTML = '<option value="">Select doctor</option>';
                list.forEach(function (d) {
                    var opt = document.createElement('option');
                    opt.value = d.id;
                    opt.textContent = d.name || d.full_name || ('Dr. ' + (d.first_name || '') + ' ' + (d.last_name || ''));
                    if (d.specialization) opt.textContent += ' — ' + d.specialization;
                    opt.setAttribute('data-department-id', departmentId);
                    opt.setAttribute('data-availability-days', JSON.stringify(d.availability_days || []));
                    selectEl.appendChild(opt);
                });
                selectEl.disabled = false;
            })
            .catch(function () {
                /* Fallback: filter pre-rendered options */
                var allOpts = selectEl.querySelectorAll('option[data-department-id]');
                if (allOpts.length) {
                    selectEl.innerHTML = '<option value="">Select doctor</option>';
                    allOpts.forEach(function (opt) {
                        if (!departmentId || opt.getAttribute('data-department-id') === String(departmentId)) {
                            selectEl.appendChild(opt.cloneNode(true));
                        }
                    });
                    selectEl.disabled = false;
                    return;
                }
                selectEl.innerHTML = '<option value="">Unable to load doctors</option>';
                selectEl.disabled = false;
            });
    }

    /**
     * AJAX stub: load available time slots.
     * Expects GET /api/public/slots?doctor_id=&date= → JSON { slots: ["09:00","09:15",...] }
     */
    function loadAvailableSlots(doctorId, date, container, hiddenInput, onSelect) {
        container.innerHTML = '<div class="text-center py-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading…</span></div><p class="mt-2 text-muted small mb-0">Loading available slots…</p></div>';

        var base = container.dataset.slotsUrl || '/api/public/slots';
        var url = base + '?doctor_id=' + encodeURIComponent(doctorId) + '&date=' + encodeURIComponent(date);

        fetch(url, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Slots endpoint unavailable');
                return res.json();
            })
            .then(function (data) {
                var slots = data.slots || data.data || (Array.isArray(data) ? data : []);
                renderSlots(slots, container, hiddenInput, onSelect);
            })
            .catch(function () {
                container.innerHTML = '<p class="text-danger mb-0"><i class="fa-solid fa-triangle-exclamation me-1"></i>Unable to load live slots. Please try again.</p>';
                if (hiddenInput) hiddenInput.value = '';
            });
    }

    function renderSlots(slots, container, hiddenInput, onSelect, appendOnly) {
        if (!appendOnly) container.innerHTML = '';

        if (!slots.length) {
            container.innerHTML = '<p class="text-muted mb-0">No slots available for this date. Please choose another day.</p>';
            if (hiddenInput) hiddenInput.value = '';
            return;
        }

        var grid = appendOnly ? container : document.createElement('div');
        if (!appendOnly) {
            grid.className = 'slot-grid';
            container.appendChild(grid);
        }

        slots.forEach(function (slot) {
            var time = typeof slot === 'string' ? slot : (slot.time || slot.start || '');
            var available = typeof slot === 'object' ? (slot.available !== false) : true;
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'slot-btn';
            btn.textContent = formatTime(time);
            btn.disabled = !available;
            btn.addEventListener('click', function () {
                grid.querySelectorAll('.slot-btn').forEach(function (b) {
                    b.classList.remove('selected');
                });
                btn.classList.add('selected');
                if (hiddenInput) hiddenInput.value = time;
                if (typeof onSelect === 'function') onSelect(time);
            });
            grid.appendChild(btn);
        });
    }

    function formatTime(t) {
        if (!t) return '';
        var parts = String(t).substring(0, 5).split(':');
        var h = parseInt(parts[0], 10);
        var m = parts[1] || '00';
        var ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return h + ':' + m + ' ' + ampm;
    }

    /* Expose for optional external use */
    window.ShifaCorePublic = {
        loadDoctorsByDepartment: loadDoctorsByDepartment,
        loadAvailableSlots: loadAvailableSlots
    };
})();
