@extends("backend.layouts.main")


@section("title","Komite")

@section("content")
    <div id="main" class="main-content flex-1">
        <x-titlepage title="Komite komite" quote="tambah data komite smkn 1 gedangan" isRoute="true" nameRoute="List Komite" href="{{ route('komite.index') }}"></x-titlepage>
         <div class="p-4 md:p-5">
                        <form class="space-y-4" enctype="multipart/form-data" method="post" action="{{route("komite.store")}}">
                            @csrf
                            <div class="grid grid-cols-12 space-y-4">
                                <div class="col-span-10">
                                    <x-input-label value="Nama"></x-input-label>
                                    <x-text-input type="text" id="nama" class="block mt-1 w-full" name="nama" :value="old('nama')" required  />
                                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                                </div>
                                <div class="col-span-10">
                                    <x-input-label value="Jabatan"></x-input-label>
                                    <x-text-input type="text" id="jabatan" class="block mt-1 w-full" name="jabatan" :value="old('jabatan')" required  />
                                    <x-input-error :messages="$errors->get('jabatan')" class="mt-2" />
                                </div>
                                <div class="mb-4 col-span-10">
                                    <x-input-label value="Photo"></x-input-label>
                                    <x-text-input type="file" id="photo" class="block mt-1 w-full border border-black" name="photo" :value="old('photo')"  />
                                    <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                                   
                                </div>
                            </div>
                    
                            <div class="col-span-6">
                                <button type="submit" class="text-white bg-brand-500 hover:bg-brand-600 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-brand-500 dark:hover:bg-brand-600">Tambah Komite</button>
                            </div>

                        </form>
                    </div>
    </div>


@endsection
@section("js")
    <script>
        window.Laravel = {
        successMessage: @json(session('success')),
    };
    </script>
@endsection
