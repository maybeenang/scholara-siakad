<x-app-layout>
    <section class="mx-auto min-h-full w-full max-w-screen-xl space-y-4 px-16 pt-4 text-zinc-500">
        <div class="rounded border border-zinc-300 p-2">
            <h1 class="mb-2 font-semibold">JUMLAH GURU</h1>
            <div class="grid grid-cols-2 rounded border border-zinc-300 p-2 text-center">
                <div class="divide-y">
                    <h2 class="py-2 font-semibold text-green-500">LAKI-LAKI</h2>
                    <h3 class="py-4 text-2xl font-semibold">18</h3>
                </div>

                <div class="divide-y">
                    <h2 class="py-2 font-semibold text-green-500">LAKI-LAKI</h2>
                    <h3 class="py-4 text-2xl font-semibold">18</h3>
                </div>
            </div>
        </div>

        <div class="space-y-2 rounded border border-zinc-300 p-2">
            <h1 class="font-semibold">SEMUA GURU</h1>
            <div class="flex items-center justify-between">
                <input type="text" placeholder="Filter nama" class="rounded border-zinc-300" />
                <button class="bg-green-500 px-4 py-2 font-semibold text-white">
                    <i class="fa-solid fa-user-plus"></i>
                    TAMBAH
                </button>
            </div>
            <div class="rounded-md border border-zinc-300">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-zinc-300 text-left">
                            <th class="w-10 p-2">No</th>
                            <th class="p-2">Nama</th>
                            <th class="p-2">NUPTK</th>
                            <th class="p-2">Jenis Kelamin</th>
                            <th class="p-2">Telepon</th>
                            <th class="p-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($i = 0; $i < 10; $i++)
                            <tr class="border-b border-zinc-300">
                                <td class="p-2 text-center">{{ $i + 1 }}</td>
                                <td class="p-2">Nama Guru</td>
                                <td class="p-2">1234567812345678</td>
                                <td class="p-2">Laki-laki</td>
                                <td class="p-2">1234567812345678</td>
                                <td class="p-2">
                                    <button class="rounded bg-primary px-2 py-1 text-white">Detail</button>
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-app-layout>
