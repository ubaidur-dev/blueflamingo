</div>
</main>

<div id="global-loader" style="display: none;">
    <div class="loader-overlay">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h5 class="mt-3 text-white">Processing, please wait...</h5>
    </div>
</div>

@stack('custom-modals')

@php
    $bfFlashSuccess = session('success');
    $bfFlashError = session('error') ?: (isset($errors) && $errors->any() ? $errors->first() : null);
@endphp
@if ($bfFlashSuccess || $bfFlashError)
    <div id="bf-flash" data-success="{{ $bfFlashSuccess }}" data-error="{{ $bfFlashError }}" style="display:none;"></div>
@endif
@include('partials.toast')




<script src="{{asset('admin/vendors/jquery/jquery.min.js')}}"></script>
<script src="{{asset('admin/vendors/popper/popper.min.js')}}"></script>
<script src="{{asset('admin/vendors/bootstrap/bootstrap.min.js')}}"></script>
<script src="{{asset('admin/vendors/anchorjs/anchor.min.js')}}"></script>
<script src="{{asset('admin/vendors/is/is.min.js')}}"></script>
<script src="{{asset('admin/vendors/echarts/echarts.min.js')}}"></script>
<script src="{{asset('admin/vendors/draggable/draggable.bundle.legacy.js')}}"></script>
<script src="{{asset('admin/vendors/dropzone/dropzone.min.js')}}"></script>
<script src="{{asset('admin/vendors/fullcalendar/index.global.min.js')}}"></script>
<script src="{{asset('admin/vendors/flatpickr/flatpickr.min.js')}}"></script>
<script src="{{asset('admin/vendors/dayjs/dayjs.min.js')}}"></script>
<script src="{{asset('admin/assets/js/page-builder.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{asset('admin/vendors/fontawesome/all.min.js')}}"></script>
<script src="{{asset('admin/vendors/lodash/lodash.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/js-polyfills/0.1.43/polyfill.min.js"></script>
<script src="{{asset('admin/vendors/list.js/list.min.js')}}"></script>
<script src="{{ asset('admin/assets/js/theme.js')}}"></script>
<script src="{{ asset('admin/vendors/sortablejs/Sortable.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="{{asset('admin/assets/js/common.js')}}"></script>

@stack('custom-script')

<script>

(function () {
    var theme = localStorage.getItem('theme') || 'light';
    var checkbox = document.getElementById('themeToggleCheckbox');
    if (checkbox) {
        checkbox.checked = (theme === 'dark');
    }
    
    document.querySelectorAll('[data-theme-dropdown-toggle-icon]').forEach(function (el) {
        el.classList.toggle('d-none', el.getAttribute('data-theme-dropdown-toggle-icon') !== theme);
    });
})();
</script>

</body>

</html>
