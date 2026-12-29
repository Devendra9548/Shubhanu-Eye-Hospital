{{-- resources/views/front/partials/eyecare-booking-js.blade.php --}}
<style>
    .lp .bk-msg { margin-top: 12px; font-size: 14px; font-weight: 600; text-align: center; }
    .lp .bk-msg.ok { color: #157347; }
    .lp .bk-msg.err { color: #b02a37; }
</style>
<script>
(function () {
    // Delegation: original form aur uski clone dono par chalta hai
    document.addEventListener('input', function (e) {
        var input = e.target;
        if (!input.matches('.lp-bk input[name="phone"]')) return;
        input.value = input.value.replace(/\D/g, '').slice(0, 10);
        input.setCustomValidity(!input.value || /^[6-9]\d{9}$/.test(input.value)
            ? '' : 'Enter a valid 10 digit mobile number starting with 6, 7, 8 or 9.');
    });

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.classList.contains('lp-bk')) return;
        e.preventDefault();
        if (!form.checkValidity()) { form.reportValidity(); return; }

        var btn = form.querySelector('[type="submit"]');
        var msg = form.querySelector('.bk-msg');
        if (!msg) {
            msg = document.createElement('p');
            msg.setAttribute('role', 'status');
            form.querySelector('.lp-bk__body').appendChild(msg);
        }
        msg.className = 'bk-msg';
        msg.textContent = '';
        btn.disabled = true;
        btn.textContent = 'Submitting...';

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (res) {
            if (!res.ok) throw new Error(res.status);
            form.reset();
            form.querySelector('[data-back]').click();
            form.querySelector('[data-city]').dispatchEvent(new Event('change'));
            msg.className = 'bk-msg ok';
            msg.textContent = 'Thank you! Your appointment request has been received. We will call you shortly.';
        })
        .catch(function () {
            msg.className = 'bk-msg err';
            msg.textContent = 'Booking could not be submitted. Please try again or call +91 90689 91180.';
        })
        .finally(function () {
            btn.disabled = false;
            btn.textContent = 'Submit';
        });
    });
})();
</script>
