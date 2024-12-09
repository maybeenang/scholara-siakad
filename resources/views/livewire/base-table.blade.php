<div>
    <div class="rounded-md border border-zinc-300">
        <table class="w-full">
            <thead>
                <tr class="border-b border-zinc-300 text-left">
                    @foreach ($this->columns() as $column)
                        <th class="p-2">{{ $column->label }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($this->data() as $row)
                    <tr class="border-b border-zinc-300">
                        @foreach ($this->columns() as $column)
                            <td class="p-2">
                                @php
                                    if (Str::contains($column->key, '.')) {
                                        $keys = explode('.', $column->key);

                                        $value = $row;

                                        foreach ($keys as $key) {
                                            $value = $value[$key];
                                            if (is_null($value)) {
                                                break;
                                            }
                                        }
                                    } elseif ($column->key === '') {
                                        $value = $row;
                                    } else {
                                        $value = $row[$column->key];
                                    }
                                @endphp

                                <x-dynamic-component :component="$column->component" :value="$value ?? '-'" />
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr class="border-b border-zinc-300">
                        <td class="p-2 text-center" colspan="{{ count($this->columns()) }}">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-2">
            {{ $this->data()->links() }}
        </div>
    </div>
</div>
