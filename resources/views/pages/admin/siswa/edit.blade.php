<x-app-layout>
    <section class="mx-auto min-h-full w-full max-w-screen-xl space-y-4 px-16 pt-4 text-black">
        <div class="space-y-2 rounded border border-zinc-300 p-2">
            <div class="flex items-center gap-2">
                <a href="{{ url()->previous() }}">
                    <i class="fa-solid fa-angle-left"></i>
                </a>
                <h1 class="font-semibold">EDIT DATA SISWA</h1>
            </div>

            <form class="grid grid-cols-2 divide-y divide-zinc-300 rounded-md border border-zinc-300">
                <div class="p-2">
                    <div class="mx-auto h-56 max-w-44 bg-zinc-400"></div>
                </div>
                <div class="flex items-center">
                    <input type="file" />
                </div>

                @foreach ($formDataDiri as $item)
                    <div class="flex items-center p-2">
                        <label for="{{ $item->name }}">
                            {{ $item->label }}
                        </label>
                    </div>
                    <div class="flex items-center p-2">
                        @if ($item->type === 'select')
                            <select
                                class="w-full rounded disabled:opacity-50"
                                name="{{ $item->name }}"
                                value="{{ old($item->name, $item->value) }}"
                                {{ $item->required ? 'required' : '' }}
                                {{ $item->disabled ? 'disabled' : '' }}
                            >
                                @foreach ($item->options as $option)
                                    <option
                                        value="{{ $option->value }}"
                                        {{ $option->label == $item->value ? 'selected' : '' }}
                                    >
                                        {{ $option->label }}
                                    </option>
                                @endforeach
                            </select>
                        @elseif ($item->type === 'textarea')
                            <textarea
                                class="w-full rounded disabled:opacity-50"
                                name="{{ $item->name }}"
                                {{ $item->required ? 'required' : '' }}
                                {{ $item->disabled ? 'disabled' : '' }}
                            >
{{ old($item->name, $item->value) }} </textarea
                            >
                        @else
                            <input
                                class="w-full rounded disabled:opacity-50"
                                autocomplete="off"
                                type="{{ $item->type }}"
                                name="{{ $item->name }}"
                                value="{{ old($item->name, $item->value) }}"
                                {{ $item->required ? 'required' : '' }}
                                {{ $item->disabled ? 'disabled' : '' }}
                            />
                        @endif
                        @if ($errors->has($item->name))
                            <span class="text-red-500">
                                {{ $errors->first($item->name) }}
                            </span>
                        @endif
                    </div>
                @endforeach

                <div></div>
                <div class="flex justify-end p-2">
                    <button class="rounded bg-green-600 px-4 py-2 font-semibold text-white" type="submit">
                        SIMPAN PERUBAHAN
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>
