<div>
    <x-header title="Profil Saya" subtitle="Perbarui nama, email, dan foto profil Anda" />

    <x-card class="bg-base-100 rounded-xl shadow-sm" style="max-width: 32rem">
        <x-form wire:submit="save">

            {{-- Current avatar preview --}}
            <div class="flex items-center gap-4 mb-2">
                <x-avatar
                    :image="auth()->user()->profile_photo
                        ? asset('storage/' . auth()->user()->profile_photo)
                        : null"
                    class="!w-16 !h-16"
                />
                <div>
                    <p class="font-medium text-slate-700 text-sm">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <x-file
                label="Foto Profil"
                wire:model="photo"
                hint="Maks. 2 MB — JPG, PNG, GIF, WEBP"
                accept="image/*"
            />

            <x-input
                label="Nama Lengkap"
                wire:model="name"
                required
            />

            <x-input
                label="Email"
                wire:model="email"
                type="email"
                required
            />

            <x-slot:actions>
                <x-button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="save"
                    class="btn bg-[#F97316] hover:bg-orange-600 text-white border-[#F97316] rounded-md disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="save">Simpan Perubahan</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </x-button>
            </x-slot:actions>

        </x-form>
    </x-card>
</div>
