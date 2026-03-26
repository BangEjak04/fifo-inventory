<x-filament-panels::page>
    <div class="bg-white text-black p-6" id="print-area">
        <div class="border-b-2 mb-2 pb-1" id="header">
            <div class="flex gap-x-4 items-center leading-tight">
                <img class="" src="{{ asset('favicon.ico') }}" alt="Company Logo">
                <div class="">
                    <div class="font-bold text-2xl ">PT. STOCKY PASIFIC TBK.</div>
                    <div class="text-sm">Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque, culpa!</div>
                </div>
            </div>
        </div>

        <div class="mb-4" id="address">
            <h1 class="font-bold text-2xl text-center underline tracking-widest mb-4">FAKTUR</h1>
            <div class="grid grid-cols-2 gap-x-10 text-sm content">
                <div class="space-y-1">
                    <div class="flex">
                        <div class="w-32 shrink-0">No. Faktur</div>
                        <div class="uppercase grow">: #{{ $record->request_number }}</div>
                    </div>
                    <div class="flex">
                        <div class="w-32 shrink-0">Penerima</div>
                        <div class="uppercase grow">: Nama Customer Panjang Sekalipun Tidak Akan Mengecil</div>
                    </div>
                    <div class="flex">
                        <div class="w-32 shrink-0">Alamat Faktur</div>
                        <div class="uppercase grow">: Jl. Lorem Ipsum No. 123, Kelurahan Contoh, Kecamatan Sampel, Kota
                            Besar</div>
                    </div>
                    <div class="flex">
                        <div class="w-32 shrink-0">Alamat Penerima</div>
                        <div class="uppercase grow">: Sesuai Alamat Faktur</div>
                    </div>
                </div>

                <div class="space-y-1">
                    <div class="flex">
                        <div class="w-32 shrink-0">Salesman</div>
                        <div class="uppercase grow">: {{ $record->user->name }}</div>
                    </div>
                    <div class="flex">
                        <div class="w-32 shrink-0">Tanggal Faktur</div>
                        <div class="uppercase grow">: {{ $record->updated_at->format('d-m-Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div id="content">
            <div class="overflow-x-auto">
                <table class="w-full border border-black border-collapse">
                    <thead>
                        <tr class="text-center">
                            <th class="border border-black w-1/12 px-2 py-1">No</th>
                            <th class="border border-black px-2 py-1">Nama Barang</th>
                            <th class="border border-black w-3/12 px-2 py-1">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($record->items as $item)
                            <tr>
                                <td class="border px-2 text-center">{{ $loop->iteration }}.</td>
                                <td class="border px-2 text-left">{{ $item->product->name }}</td>
                                <td class="border px-2 text-right">{{ $item->quantity_fulfilled }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-12 flex justify-end gap-3 no-print">
        <x-filament::button color="gray" tag="a" :href="\App\Filament\Pages\InvoiceList::getUrl()" icon="heroicon-m-chevron-left">
            {{ __('invoice.actions.back') }}
        </x-filament::button>

        <x-filament::button icon="heroicon-m-printer" onclick="window.print()">
            {{ __('invoice.actions.print') }}
        </x-filament::button>
    </div>

    <style>
        @media print {

            .no-print,
            .fi-sidebar,
            .fi-topbar,
            .fi-breadcrumbs,
            .fi-header,
            footer {
                display: none !important;
            }

            .fi-main-ctn {
                padding: 0 !important;
                margin: 0 !important;
            }

            .fi-main {
                padding: 0 !important;
            }

            body {
                background: white !important;
            }

            #print-area {
                border: none !important;
                box-shadow: none !important;
                padding: none !important;
                margin: none !important;
            }
        }
    </style>
</x-filament-panels::page>
