{{-- Gaya modal form (dipakai halaman admin berbasis modal) --}}
@once
@push('css')
<style>
    .info-modal .modal-content { border: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
    .info-modal .modal-header { padding: 18px 24px; border-bottom: 1px solid #eef1f6; background: #fff; align-items: center; }
    .info-modal .modal-title { font-weight: 600; margin: 0; }
    .info-modal .modal-title i { color: #4099ff; margin-right: 8px; }
    .info-modal .modal-header .close { margin: 0; padding: 0; width: 34px; height: 34px; border-radius: 50%; font-size: 24px; line-height: 1;
        background: #f1f4f9; opacity: 1; color: #6b7a90; }
    .info-modal .modal-header .close:hover { background: #ffe8ec; color: #d6334f; }
    .info-modal .modal-body { padding: 22px 24px; max-height: calc(100vh - 210px); overflow-y: auto; }
    .info-modal .modal-footer { padding: 14px 24px; border-top: 1px solid #eef1f6; background: #fafbfd; }
    .info-modal .form-label { font-weight: 500; margin-bottom: 6px; display: block; }
</style>
@endpush
@endonce
