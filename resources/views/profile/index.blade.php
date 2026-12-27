<x-layouts.app title="Ganti Password">

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Ganti Password
        </h2>
    </div>

    {{-- Form Ganti Password --}}
    <div class="card bg-base-100 shadow-md rounded-2xl
                border border-slate-200">

        <div class="card-body p-8">

            <form action="{{ route($user->role . '.profile.password') }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="space-y-6">

                    {{-- Password Lama --}}
                    <div>
                        <label for="current_password"
                               class="block text-sm font-semibold
                                      text-slate-700 mb-1">
                            Password Lama
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="password"
                               id="current_password"
                               name="current_password"
                               autocomplete="current-password"
                               placeholder="Masukkan password lama"
                               class="w-full border-2 rounded-lg p-2
                                      focus:border-primary focus:outline-none
                                      @error('current_password')
                                          border-red-500
                                      @else
                                          border-slate-300
                                      @enderror"
                               required>

                        @error('current_password')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div>
                        <label for="password"
                               class="block text-sm font-semibold
                                      text-slate-700 mb-1">
                            Password Baru
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="password"
                               id="password"
                               name="password"
                               autocomplete="new-password"
                               placeholder="Masukkan password baru"
                               class="w-full border-2 rounded-lg p-2
                                      focus:border-primary focus:outline-none
                                      @error('password')
                                          border-red-500
                                      @else
                                          border-slate-300
                                      @enderror"
                               required>

                        <p class="text-xs text-slate-500 mt-1">
                            Minimal 6 karakter.
                        </p>

                        @error('password')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div>
                        <label for="password_confirmation"
                               class="block text-sm font-semibold
                                      text-slate-700 mb-1">
                            Konfirmasi Password Baru
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               autocomplete="new-password"
                               placeholder="Ulangi password baru"
                               class="w-full border-2 rounded-lg p-2
                                      focus:border-primary focus:outline-none
                                      @error('password_confirmation')
                                          border-red-500
                                      @else
                                          border-slate-300
                                      @enderror"
                               required>

                        @error('password_confirmation')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>

                {{-- Tombol Simpan dan Batal --}}
                <div class="flex gap-3 mt-8">

                    <button type="submit"
                            class="inline-flex items-center gap-2
                                   px-6 py-2.5 rounded-xl
                                   bg-primary hover:bg-primary/90
                                   text-white text-sm font-semibold
                                   transition">

                        <i class="fas fa-save"></i>
                        Simpan Password

                    </button>

                    <a href="{{ route($user->role . '.dashboard') }}"
                       class="inline-flex items-center justify-center
                              px-6 py-2.5 rounded-xl
                              bg-slate-100 hover:bg-slate-200
                              text-slate-600 text-sm font-semibold
                              transition">

                        Batal

                    </a>

                </div>

            </form>

        </div>
    </div>

</x-layouts.app>