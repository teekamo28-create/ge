(function(){

const BASE_URL = window.BASE_URL || (document.querySelector('meta[name="base-url"]')?.content) || '/';

function apiUrl(path = ''){
    const base = String(BASE_URL).replace(/\/$/, '');
    const p = String(path).replace(/^\/+/, '');
    return base + (p ? '/' + p : '');
}

async function apiFetch(path, options = {}){
    const res = await fetch(apiUrl(path), options);
    const contentType = res.headers.get('content-type') || '';
    if (!res.ok) throw res;
    if (contentType.includes('application/json')) return res.json();
    return res.text();
}

function togglePasswordVisibility(inputSelector, iconSelector){
    const input = document.getElementById(inputSelector) || document.querySelector(inputSelector);
    const icon = document.getElementById(iconSelector) || document.querySelector(iconSelector);
    if (!input) return;

    input.type = input.type === 'password' ? 'text' : 'password';

    if (icon) {
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
        icon.classList.toggle('text-blue-600');
        icon.classList.toggle('text-gray-400');
    }
}

function validateForm(form){
    const required = form.querySelectorAll('[required]');
    let ok = true;
    required.forEach(f => {
        if (!String(f.value || '').trim()){
            ok = false;
            f.classList.add('border-red-500');
        } else {
            f.classList.remove('border-red-500');
        }
    });
    return ok;
}

function showModal(id){
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden');
    el.setAttribute('aria-hidden', 'false');
}

function hideModal(id){
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('hidden');
    el.setAttribute('aria-hidden', 'true');
}

function animateCounters(selector = '[data-target]'){
    document.querySelectorAll(selector).forEach(el => {
        const target = Number(el.getAttribute('data-target')) || 0;
        let startTime = null;
        const duration = 1200;
        function step(ts){
            if (!startTime) startTime = ts;
            const progress = Math.min((ts - startTime) / duration, 1);
            el.textContent = Math.floor(progress * target);
            if (progress < 1) requestAnimationFrame(step);
            else el.textContent = target;
        }
        requestAnimationFrame(step);
    });
}

function waitForChartAndInit(initFn, interval = 50, timeout = 5000){
    const start = Date.now();
    (function poll(){
        if (typeof Chart !== 'undefined'){
            try{ initFn(); }catch(e){ console.error(e); }
            return;
        }
        if (Date.now() - start > timeout) return;
        setTimeout(poll, interval);
    })();
}

window.BiteApp = Object.assign(window.BiteApp || {}, {
    BASE_URL,
    apiUrl,
    apiFetch,
    togglePasswordVisibility,
    validateForm,
    showModal,
    hideModal,
    animateCounters,
    waitForChartAndInit
});

// Expose togglePasswordVisibility as a global function for inline handlers
window.togglePasswordVisibility = togglePasswordVisibility;

document.addEventListener('DOMContentLoaded', function(){
    animateCounters();
});

function updateAppointmentStatus(appointmentId, status) {
    const label = status === 'confirmed' ? 'approve' : 'update';
    if (!confirm(`Are you sure you want to ${label} this appointment?`)) {
        return;
    }

    const formData = new FormData();
    formData.append('appointment_id', appointmentId);
    formData.append('status', status);

    fetch(apiUrl('appointments/updateStatus'), {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message || 'Appointment updated successfully.');
                window.location.reload();
            } else {
                alert(data.message || 'Failed to update appointment status.');
            }
        })
        .catch(() => {
            alert('Failed to update appointment status. Please try again.');
        });
}

function cancelAppointment(appointmentId) {
    if (!confirm('Are you sure you want to cancel this appointment?')) {
        return;
    }

    updateAppointmentStatus(appointmentId, 'cancelled');
}

window.updateAppointmentStatus = updateAppointmentStatus;
window.cancelAppointment = cancelAppointment;

function postVaccinationStatus(vaccinationId, status, confirmMessage) {
    if (!confirm(confirmMessage)) {
        return;
    }

    const formData = new FormData();
    formData.append('vaccination_id', vaccinationId);
    formData.append('status', status);

    fetch(apiUrl('vaccinations/updateStatus'), {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
        .then(function(response) {
            return response.text().then(function(text) {
                return { ok: response.ok, text: text };
            });
        })
        .then(function(result) {
            let data;
            try {
                data = JSON.parse(result.text);
            } catch (e) {
                console.error('Invalid JSON response:', result.text);
                alert('Could not update vaccination status. Please try again.');
                return;
            }

            if (data.success) {
                alert(data.message || 'Vaccination status updated successfully.');
                window.location.reload();
                return;
            }

            alert(data.message || 'Failed to update vaccination status.');
        })
        .catch(function(error) {
            console.error(error);
            alert('Network error. Please try again.');
        });
}

function markAsAdministered(vaccinationId) {
    postVaccinationStatus(vaccinationId, 'administered', 'Mark this vaccination as completed?');
}

function markAsMissed(vaccinationId) {
    postVaccinationStatus(vaccinationId, 'missed', 'Mark this vaccination as missed?');
}

function administerVaccination(vaccinationId) {
    markAsAdministered(vaccinationId);
}

window.postVaccinationStatus = postVaccinationStatus;
window.markAsAdministered = markAsAdministered;
window.markAsMissed = markAsMissed;
window.administerVaccination = administerVaccination;

function refreshLiveVaccinationStats(options = {}) {
    const prefix = options.prefix || 'live-vax';
    const url = options.url || apiUrl('dashboard/vaccinationStats');
    const onUpdate = options.onUpdate;

    return fetch(url, { credentials: 'same-origin' })
        .then(function(response) {
            return response.text().then(function(text) {
                return { ok: response.ok, text: text };
            });
        })
        .then(function(result) {
            let data;
            try {
                data = JSON.parse(result.text);
            } catch (e) {
                console.error('Invalid vaccination stats JSON:', result.text);
                return;
            }

            if (!data.success || !data.stats) {
                return;
            }

            const stats = data.stats;
            const fields = {
                patients_vaccinated_today: stats.patients_vaccinated_today,
                patients_scheduled_today: stats.patients_scheduled_today,
                vaccinations_completed_today: stats.vaccinations_completed_today,
                vaccinations_scheduled_today: stats.vaccinations_scheduled_today,
                vaccinations_missed: stats.vaccinations_missed,
                total_patients_vaccinated: stats.total_patients_vaccinated
            };

            Object.keys(fields).forEach(function(key) {
                const el = document.getElementById(prefix + '-' + key);
                if (el) {
                    el.textContent = Number(fields[key] || 0).toLocaleString();
                }
            });

            const updatedEl = document.getElementById(prefix + '-updated-at');
            if (updatedEl && stats.updated_at) {
                const updatedDate = new Date(stats.updated_at.replace(' ', 'T'));
                updatedEl.textContent = updatedDate.toLocaleTimeString();
            }

            if (typeof onUpdate === 'function') {
                onUpdate(stats);
            }
        })
        .catch(function(error) {
            console.error('Failed to refresh vaccination stats:', error);
        });
}

function startLiveVaccinationStats(options = {}) {
    const intervalMs = options.intervalMs || 10000;

    refreshLiveVaccinationStats(options);
    return window.setInterval(function() {
        refreshLiveVaccinationStats(options);
    }, intervalMs);
}

window.refreshLiveVaccinationStats = refreshLiveVaccinationStats;
window.startLiveVaccinationStats = startLiveVaccinationStats;

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form[data-validate="true"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
                alert('Please fill in all required fields correctly.');
            }
        });
        form.querySelectorAll('input[pattern]').forEach(function(input) {
            input.addEventListener('input', function() {
                if (input.validity.patternMismatch) {
                    input.classList.add('border-red-500');
                } else {
                    input.classList.remove('border-red-500');
                }
            });
        });
    });

    // Set up password toggle event listeners
    document.querySelectorAll('.password-toggle').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Find the input field in the parent
            const parent = button.closest('div');
            if (!parent) return;
            
            const input = parent.querySelector('input[type="password"], input[type="text"]');
            const icon = button.querySelector('i[id]');
            
            if (!input) return;
            
            // Toggle password visibility
            input.type = input.type === 'password' ? 'text' : 'password';
            
            // Toggle icon
            if (icon) {
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
                icon.classList.toggle('text-blue-600');
                icon.classList.toggle('text-gray-400');
            }
        });
    });
});

})();
