@php
    $dataIbu = $dataIbu ?? null;
@endphp

<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $dataIbu ? route('data-ibu.update', $dataIbu) : route('data-ibu.store') }}"
        x-data="wilayahForm({
            selectedProvince: '{{ old('province_code', $dataIbu->province_code ?? '') }}',
            selectedCity: '{{ old('city_code', $dataIbu->city_code ?? '') }}',
            selectedDistrict: '{{ old('district_code', $dataIbu->district_code ?? '') }}',
            selectedVillage: '{{ old('village_code', $dataIbu->village_code ?? '') }}',
        })"
        x-init="init()"
        class="space-y-4"
    >
        @csrf
        @if ($dataIbu)
            @method('PUT')
        @endif

        {{-- Nama Ibu --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Nama Ibu</label>
            <input type="text" name="nama_ibu"
                value="{{ old('nama_ibu', $dataIbu->nama_ibu ?? '') }}"
                placeholder="Nama Ibu"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        {{-- No KTP Ibu --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">No KTP Ibu</label>
            <input type="text" name="no_ktp_ibu" maxlength="16" inputmode="numeric"
                value="{{ old('no_ktp_ibu', $dataIbu->no_ktp_ibu ?? '') }}"
                placeholder="Nomor/NIK KTP Ibu"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        {{-- Tanggal Lahir Ibu --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Tanggal Lahir Ibu</label>
            <input type="date" name="tanggal_lahir_ibu"
                value="{{ old('tanggal_lahir_ibu', optional($dataIbu?->tanggal_lahir_ibu)->format('Y-m-d')) }}"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        {{-- Agama --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Agama</label>
            <select name="agama" class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                <option value="">Pilih Agama</option>
                @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                    <option value="{{ $agama }}" @selected(old('agama', $dataIbu->agama ?? '') === $agama)>{{ $agama }}</option>
                @endforeach
            </select>
        </div>

        {{-- Pendidikan Ibu --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Pendidikan Ibu</label>
            <select name="pendidikan_ibu" class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                <option value="">Pilih Pendidikan</option>
                @foreach (['Tidak Sekolah', 'SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'] as $p)
                    <option value="{{ $p }}" @selected(old('pendidikan_ibu', $dataIbu->pendidikan_ibu ?? '') === $p)>{{ $p }}</option>
                @endforeach
            </select>
        </div>

        {{-- Pekerjaan Ibu --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Pekerjaan Ibu</label>
            <input type="text" name="pekerjaan_ibu"
                value="{{ old('pekerjaan_ibu', $dataIbu->pekerjaan_ibu ?? '') }}"
                placeholder="Pilih Pekerjaan"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        {{-- Range Pendapatan --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Range Pendapatan</label>
            <select name="range_pendapatan" x-model="rangePendapatan" @change="setPenghasilanFromRange()"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                <option value="">Pilih Range Penghasilan</option>
                @foreach ([
                    '< Rp 1.000.000' => 500000,
                    'Rp 1.000.000 - Rp 3.000.000' => 2000000,
                    'Rp 3.000.000 - Rp 5.000.000' => 4000000,
                    '> Rp 5.000.000' => 5000000,
                ] as $label => $value)
                    <option value="{{ $label }}" data-nominal="{{ $value }}"
                        @selected(old('range_pendapatan', $dataIbu->range_pendapatan ?? '') === $label)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        {{-- Penghasilan Ibu (auto, disabled) --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Penghasilan Ibu</label>
            <input type="text" x-bind:value="penghasilanDisplay" disabled
                placeholder="Penghasilan Ibu"
                class="col-span-2 border rounded px-3 py-2 text-sm bg-gray-100 text-gray-500">
            {{-- Nilai asli tetap dikirim walau field di atas disabled --}}
            <input type="hidden" name="penghasilan_ibu" x-bind:value="penghasilanRaw">
        </div>

        {{-- Status Hidup Ibu --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Status Hidup Ibu</label>
            <select name="status_hidup_ibu" class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                <option value="">Pilih Status Hidup Ibu</option>
                <option value="hidup" @selected(old('status_hidup_ibu', $dataIbu->status_hidup_ibu ?? '') === 'hidup')>Hidup</option>
                <option value="meninggal" @selected(old('status_hidup_ibu', $dataIbu->status_hidup_ibu ?? '') === 'meninggal')>Meninggal</option>
            </select>
        </div>

        {{-- Alamat --}}
        <div class="grid grid-cols-3 gap-4 items-start">
            <label class="text-sm font-semibold text-gray-700 col-span-1 pt-2">Alamat</label>
            <textarea name="alamat" rows="3" placeholder="Alamat Orang Tua"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">{{ old('alamat', $dataIbu->alamat ?? '') }}</textarea>
        </div>

        {{-- No Handphone --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">No Handphone</label>
            <input type="text" name="no_handphone"
                value="{{ old('no_handphone', $dataIbu->no_handphone ?? '') }}"
                placeholder="08xxxxxxxx"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
        </div>

        {{-- Provinsi --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Provinsi</label>
            <select name="province_code" x-model="selectedProvince" @change="onProvinceChange()"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                <option value="">Pilih Provinsi</option>
                <template x-for="p in provinces" :key="p.code">
                    <option :value="p.code" x-text="p.name" :selected="p.code === selectedProvince"></option>
                </template>
            </select>
        </div>

        {{-- Kabupaten --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Kabupaten</label>
            <select name="city_code" x-model="selectedCity" @change="onCityChange()" :disabled="cities.length === 0"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 disabled:bg-gray-100">
                <option value="">Pilih Kabupaten</option>
                <template x-for="c in cities" :key="c.code">
                    <option :value="c.code" x-text="c.name" :selected="c.code === selectedCity"></option>
                </template>
            </select>
        </div>

        {{-- Kecamatan --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Kecamatan</label>
            <select name="district_code" x-model="selectedDistrict" @change="onDistrictChange()" :disabled="districts.length === 0"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 disabled:bg-gray-100">
                <option value="">Pilih Kecamatan</option>
                <template x-for="d in districts" :key="d.code">
                    <option :value="d.code" x-text="d.name" :selected="d.code === selectedDistrict"></option>
                </template>
            </select>
        </div>

        {{-- Kelurahan --}}
        <div class="grid grid-cols-3 gap-4 items-center">
            <label class="text-sm font-semibold text-gray-700 col-span-1">Kelurahan</label>
            <select name="village_code" x-model="selectedVillage" :disabled="villages.length === 0"
                class="col-span-2 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 disabled:bg-gray-100">
                <option value="">Pilih Kelurahan</option>
                <template x-for="v in villages" :key="v.code">
                    <option :value="v.code" x-text="v.name" :selected="v.code === selectedVillage"></option>
                </template>
            </select>
        </div>

        <div class="pt-4">
            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded transition">
                Simpan
            </button>
        </div>
    </form>
</div>

<script>
function wilayahForm(initial) {
    return {
        provinces: [],
        cities: [],
        districts: [],
        villages: [],
        selectedProvince: initial.selectedProvince,
        selectedCity: initial.selectedCity,
        selectedDistrict: initial.selectedDistrict,
        selectedVillage: initial.selectedVillage,
        rangePendapatan: '{{ old('range_pendapatan', $dataIbu->range_pendapatan ?? '') }}',
        penghasilanRaw: '{{ old('penghasilan_ibu', $dataIbu->penghasilan_ibu ?? '') }}',

        get penghasilanDisplay() {
            if (!this.penghasilanRaw) return '';
            return 'Rp ' + Number(this.penghasilanRaw).toLocaleString('id-ID');
        },

        setPenghasilanFromRange() {
            const select = document.querySelector('select[name="range_pendapatan"]');
            const opt = select.options[select.selectedIndex];
            this.penghasilanRaw = opt ? (opt.dataset.nominal || '') : '';
        },

        async init() {
            this.provinces = await this.fetchJson('{{ route('wilayah.provinces') }}');

            if (this.selectedProvince) {
                this.cities = await this.fetchJson(`/wilayah/cities/${this.selectedProvince}`);
            }
            if (this.selectedCity) {
                this.districts = await this.fetchJson(`/wilayah/districts/${this.selectedCity}`);
            }
            if (this.selectedDistrict) {
                this.villages = await this.fetchJson(`/wilayah/villages/${this.selectedDistrict}`);
            }
        },

        async onProvinceChange() {
            this.selectedCity = '';
            this.selectedDistrict = '';
            this.selectedVillage = '';
            this.districts = [];
            this.villages = [];
            this.cities = this.selectedProvince
                ? await this.fetchJson(`/wilayah/cities/${this.selectedProvince}`)
                : [];
        },

        async onCityChange() {
            this.selectedDistrict = '';
            this.selectedVillage = '';
            this.villages = [];
            this.districts = this.selectedCity
                ? await this.fetchJson(`/wilayah/districts/${this.selectedCity}`)
                : [];
        },

        async onDistrictChange() {
            this.selectedVillage = '';
            this.villages = this.selectedDistrict
                ? await this.fetchJson(`/wilayah/villages/${this.selectedDistrict}`)
                : [];
        },

        async fetchJson(url) {
            const res = await fetch(url);
            return res.json();
        },
    };
}
</script>