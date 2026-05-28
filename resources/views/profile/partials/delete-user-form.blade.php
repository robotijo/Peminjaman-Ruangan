<div class="card" style="border-color: var(--color-danger, #ef4444); border-opacity: 0.3;">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 0.5px solid var(--color-border);">
        <div style="width: 36px; height: 36px; background: var(--color-danger-bg); border-radius: 9999px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="ti ti-trash" style="font-size: 17px; color: var(--color-danger);"></i>
        </div>
        <div>
            <p style="font-size: 14px; font-weight: 600; color: var(--color-text-primary); margin: 0;">Hapus Akun</p>
            <p style="font-size: 12px; color: var(--color-text-muted); margin: 1px 0 0;">Tindakan ini permanen dan tidak dapat dibatalkan</p>
        </div>
    </div>

    <p style="font-size: 13px; color: var(--color-text-secondary); margin-bottom: 16px; line-height: 1.6;">
        Setelah akun dihapus, semua data dan riwayat peminjaman Anda akan dihapus secara permanen.
        Pastikan Anda sudah mengunduh data yang diperlukan sebelum melanjutkan.
    </p>

    <button type="button" onclick="openDeleteDialog()" class="btn-danger">
        <i class="ti ti-trash" style="font-size: 14px;"></i>
        Hapus Akun Saya
    </button>
</div>

{{-- Delete Modal --}}
<div id="deleteAccountDialog" class="fixed inset-0 z-50 hidden" aria-modal="true">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" onclick="closeDeleteDialog()"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div style="background: var(--color-surface); border-radius: 16px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); max-width: 380px; width: 100%; padding: 24px;">
            <div style="display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: var(--color-danger-bg); border-radius: 9999px; margin: 0 auto 16px;">
                <i class="ti ti-alert-triangle" style="font-size: 22px; color: var(--color-danger);"></i>
            </div>
            <h3 style="font-size: 15px; font-weight: 600; color: var(--color-text-primary); text-align: center; margin-bottom: 6px;">Hapus Akun Anda?</h3>
            <p style="font-size: 13px; color: var(--color-text-secondary); text-align: center; margin-bottom: 20px; line-height: 1.5;">
                Semua data akan dihapus permanen. Masukkan password Anda untuk konfirmasi.
            </p>

            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div style="margin-bottom: 16px;">
                    <label for="delete_password" class="form-label">Password</label>
                    <input type="password" id="delete_password" name="password"
                           placeholder="Masukkan password Anda"
                           class="form-input"
                           @if($errors->userDeletion->get('password')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>
                    @foreach($errors->userDeletion->get('password') as $message)
                        <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                    @endforeach
                </div>

                <div style="display: flex; gap: 8px;">
                    <button type="button" onclick="closeDeleteDialog()" class="btn-secondary" style="flex: 1; justify-content: center;">
                        Batal
                    </button>
                    <button type="submit" class="btn-danger" style="flex: 1; justify-content: center;">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openDeleteDialog() {
    document.getElementById('deleteAccountDialog').classList.remove('hidden');
    setTimeout(() => document.getElementById('delete_password').focus(), 50);
}
function closeDeleteDialog() {
    document.getElementById('deleteAccountDialog').classList.add('hidden');
}
@if($errors->userDeletion->isNotEmpty())
document.addEventListener('DOMContentLoaded', () => openDeleteDialog());
@endif
</script>
@endpush
