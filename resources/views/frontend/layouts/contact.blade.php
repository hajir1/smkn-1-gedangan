<section class="bg-white dark:bg-gray-900">
    <div data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom" class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
        <h2  data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom" class="mb-4 text-2xl md:text-3xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Kontak Kami</h2>
        <p  data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom" class="mb-8 lg:mb-16 font-light text-center text-gray-500 dark:text-gray-400 sm:text-xl">Jika Pengunjung menemukan error atau bug pada website ini silahkan kirimkan feedback dengan menyertakan email pada form dibawah ini </p>
        <form action="{{ route("save_masukan") }}" method="POST" class="space-y-8">
            @csrf
            <div>
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">email</label>
                <input data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom" type="email" name="email" value="@auth
                    {{ Auth::user()->email }}
                @endauth" readonly id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-brand-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:border-brand-500" placeholder="anda harus login terlebih dahulu" required>
                @error("email")
                <p class="mt-2 text-sm text-red-800">
                    {{ $message }}
                </p>
            @enderror
            </div>
            <div>
                <label for="subject" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Pengirim</label>
                <input data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom" type="text" name="nama" id="subject" value="{{ old("nama") }}" class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:border-brand-500" placeholder="nama" required autocomplete="name">
                    @error("nama")
                        <p class="mt-2 text-sm text-red-800">
                            {{ $message }}
                        </p>
                    @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="masukan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">Pesan</label>
                <textarea data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom" id="masukan" name="masukan" rows="6" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:border-brand-500" placeholder="biarkan kami mengetahui bug anda..">{{ old("masukan") }}</textarea>
                @error("masukan")
                <p class="mt-2 text-sm text-red-800">
                    {{ $message }}
                </p>
            @enderror
            </div>
            <div  class="g-recaptcha mt-8 mb-2" data-sitekey="{{ config('captcha.sitekey') }}" ></div>
            @error('g-recaptcha-response')
                <script>alert("captcha wajib di centang")</script>
            @enderror
            <button data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom" type="submit" class="py-3 transition-all duration-300 px-5 text-sm font-medium text-center text-white rounded-lg bg-brand-500 sm:w-fit hover:bg-brand-600 focus:outline-none bg-black hover:bg-slate-800 dark:bg-brand-500 dark:hover:bg-brand-600"
            @guest
                disabled
            @endguest>Kirim Pesan</button>
        </form>
    </div>
  </section>
