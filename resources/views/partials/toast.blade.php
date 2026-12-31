{{--
    Site-wide toast notification — bottom-center, auto-dismisses after ~3.5s
    (4s for errors), same everywhere (front + admin). Reads #bf-flash's
    data-success/data-error attributes if present, and exposes window.toast()
    for any other code (JS form handlers, etc.) to call directly.
--}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
#bf-toasts { position: fixed; left: 0; right: 0; bottom: 0; z-index: 999999; display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 0 16px 24px; pointer-events: none; }
.bf-toast { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; pointer-events: auto; cursor: pointer; display: flex; align-items: center; gap: 10px; max-width: 420px; background: #212529; color: #fff; padding: 12px 18px; border-radius: 12px; font-size: .92rem; font-weight: 500; box-shadow: 0 10px 30px rgba(0,0,0,.25); transform: translateY(24px); opacity: 0; transition: transform .35s ease, opacity .35s ease; }
.bf-toast.show { transform: translateY(0); opacity: 1; }
.bf-toast .bf-toast-icon { flex-shrink: 0; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.bf-toast.success .bf-toast-icon { background: var(--pink, #F735F5); }
.bf-toast.error .bf-toast-icon { background: #e5484d; }
</style>
<div id="bf-toasts" aria-live="polite"></div>
<script>
(function () {
    function toast(message, type, ms) {
        type = type || 'success';
        ms = ms || (type === 'error' ? 4000 : 3500);
        if (!message) return;
        var box = document.getElementById('bf-toasts');
        if (!box) return;
        var el = document.createElement('div');
        el.className = 'bf-toast ' + type;
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        var path = type === 'error' ? 'M6 18L18 6M6 6l12 12' : 'M5 13l4 4L19 7';
        el.innerHTML = '<span class="bf-toast-icon"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><path d="' + path + '" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span></span>';
        el.children[1].textContent = message;
        box.appendChild(el);
        requestAnimationFrame(function () { requestAnimationFrame(function () { el.classList.add('show'); }); });
        function close() { el.classList.remove('show'); setTimeout(function () { el.remove(); }, 350); }
        el.addEventListener('click', close);
        setTimeout(close, ms);
    }
    window.toast = toast;

    document.addEventListener('DOMContentLoaded', function () {
        var flash = document.getElementById('bf-flash');
        if (!flash) return;
        var ok = flash.dataset.success;
        var err = flash.dataset.error;
        if (ok) setTimeout(function () { toast(ok, 'success'); }, 200);
        if (err) setTimeout(function () { toast(err, 'error'); }, 200);
    });
})();
</script>
