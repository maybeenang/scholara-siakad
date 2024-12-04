<x-guest-layout>
    @include('layouts.home-navigation')
    <section class="min-h-96 bg-zinc-600 px-8">
        <div class="bg flex h-96 w-1/2 flex-col justify-center">
            <div class="flex items-center gap-2">
                <div class="min-w-[200px] max-w-[200px] flex-1">
                    <img
                        src="{{ Vite::asset('resources/images/logo.png') }}"
                        alt="logo"
                        class="h-full w-full object-contain"
                    />
                </div>
                <div class="text-white">
                    <h1 class="text-4xl font-extrabold">SMA NEGERI 1</h1>
                    <h2 class="text-4xl font-extrabold">JATI AGUNG</h2>
                    <p>
                        Lorem ipsum dolor sit amet consectetur, adipisicing elit. Odit, nemo impedit fugiat aperiam,
                        officia ipsa magni architecto corrupti similique voluptatibus ipsam minus provident molestiae
                        hic quos accusantium totam adipisci laboriosam! Lorem ipsum dolor sit amet consectetur,
                        adipisicing elit. Odit, nemo impedit fugiat aperiam, officia ipsa magni architecto corrupti
                        laboriosam!
                    </p>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <a href="">
                    <button class="rounded-md bg-white px-8 py-2 text-blue-800">Masuk</button>
                </a>
            </div>
        </div>
    </section>
</x-guest-layout>
