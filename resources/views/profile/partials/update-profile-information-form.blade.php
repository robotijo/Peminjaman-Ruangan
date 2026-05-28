<div class="card" style="margin-bottom: 12px;">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 0.5px solid var(--color-border);">
        <div style="width: 36px; height: 36px; background: var(--color-primary-light); border-radius: 9999px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="ti ti-user" style="font-size: 17px; color: var(--color-primary-text);"></i>
        </div>
        <div>
            <p style="font-size: 14px; font-weight: 600; color: var(--color-text-primary); margin: 0;">Informasi Profil</p>
            <p style="font-size: 12px; color: var(--color-text-muted); margin: 1px 0 0;">Perbarui nama dan alamat email akun Anda</p>
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

    <form method="post" action="{{ route('profile.update') }}" novalidate>
        @csrf
        @method('patch')

        <div style="display: flex; flex-direction: column; gap: 16px;">

            {{-- Nama --}}
            <div>
                <label for="name" class="form-label">Nama <span style="color: var(--color-danger);">*</span></label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $user->name) }}"
                       required autofocus autocomplete="name"
                       class="form-input"
                       @if($errors->get('name')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>
                @foreach($errors->get('name') as $message)
                    <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                @endforeach
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="form-label">Email <span style="color: var(--color-danger);">*</span></label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $user->email) }}"
                       required autocomplete="username"
                       class="form-input"
                       @if($errors->get('email')) style="border-color: var(--color-danger); background-color: #fff5f5;" @endif>
                @foreach($errors->get('email') as $message)
                    <p style="font-size: 11px; color: var(--color-danger); margin-top: 4px;">{{ $message }}</p>
                @endforeach

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div style="display: flex; align-items: flex-start; gap: 8px; margin-top: 8px; padding: 8px 10px; background: #fffbeb; border: 0.5px solid #fcd34d; border-radius: 8px;">
                        <i class="ti ti-alert-circle" style="font-size: 13px; color: #d97706; flex-shrink: 0; margin-top: 1px;"></i>
                        <div>
                            <p style="font-size: 12px; color: #92400e; margin: 0;">Email Anda belum diverifikasi.
                                <button form="send-verification"
                                        style="font-size: 12px; color: #1a56db; background: none; border: none; padding: 0; cursor: pointer; text-decoration: underline;">
                                    Kirim ulang email verifikasi
                                </button>
                            </p>
                            @if (session('status') === 'verification-link-sent')
                                <p style="font-size: 12px; color: #065f46; margin-top: 4px;">Link verifikasi baru telah dikirim ke email Anda.</p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- Tombol --}}
            <div style="display: flex; align-items: center; gap: 12px; padding-top: 4px;">
                <button type="submit" class="btn-primary">
                    <i class="ti ti-device-floppy" style="font-size: 14px;"></i>
                    Simpan Perubahan
                </button>
                @if (session('status') === 'profile-updated')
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
