<div class="card" style="margin-bottom: 12px;">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 0.5px solid var(--color-border);">
        <div style="width: 36px; height: 36px; background: #eff6ff; border-radius: 9999px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="ti ti-lock" style="font-size: 17px; color: #1a56db;"></i>
        </div>
        <div>
            <p style="font-size: 14px; font-weight: 600; color: var(--color-text-primary); margin: 0;">Ubah Password</p>
            <p style="font-size: 12px; color: var(--color-text-muted); margin: 1px 0 0;">Gunakan password yang kuat dan unik</p>
        </div>
    </div>

    <form method="post" action="{{ route('password.update') }}" novalidate>
        @csrf
        @method('put')

        <div style="display: flex; flex-direction: column; gap: 16px;">

            {{-- Password Saat Ini --}}
            <div>
                <label for="update_password_current_password" class="form-label">Password Saat Ini <span style="color: var(--color-danger);">*</span></label>
                <input type="password" id="update_password_current_password" name="current_password"
                       autocomplete="current-password"
                       class="form-input"
                       @if($errors->updatePassword->get('current_password')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>
                @foreach($errors->updatePassword->get('current_password') as $message)
                    <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                @endforeach
            </div>

            {{-- Password Baru --}}
            <div>
                <label for="update_password_password" class="form-label">Password Baru <span style="color: var(--color-danger);">*</span></label>
                <input type="password" id="update_password_password" name="password"
                       autocomplete="new-password"
                       class="form-input"
                       @if($errors->updatePassword->get('password')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>
                @foreach($errors->updatePassword->get('password') as $message)
                    <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                @endforeach
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="update_password_password_confirmation" class="form-label">Konfirmasi Password Baru <span style="color: var(--color-danger);">*</span></label>
                <input type="password" id="update_password_password_confirmation" name="password_confirmation"
                       autocomplete="new-password"
                       class="form-input"
                       @if($errors->updatePassword->get('password_confirmation')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>
                @foreach($errors->updatePassword->get('password_confirmation') as $message)
                    <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                @endforeach
            </div>

            {{-- Tombol --}}
            <div style="display: flex; align-items: center; gap: 12px; padding-top: 4px;">
                <button type="submit" class="btn-primary">
                    <i class="ti ti-device-floppy" style="font-size: 14px;"></i>
                    Perbarui Password
                </button>
                @if (session('status') === 'password-updated')
                    <span x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2500)"
                          style="display: flex; align-items: center; gap: 5px; font-size: 12px; color: var(--color-success, #059669);">
                        <i class="ti ti-circle-check" style="font-size: 13px;"></i>
                        Tersimpan
                    </span>
                @endif
            </div>
        </div>
    </form>
</div>
