<body>
    @include('layouts.header')
    <div class="container mt-5">
        <h1 class="mb-4">Selamat Datang di Halaman Data Diri</h1>
        <div style="text-align: center; margin: 20px 0;">
            <img src="{{ asset('image/desya.jpg') }}" alt="Foto Desya Alivia" style="width: 200px; height: auto; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        </div>
        <p>Di halaman ini, saya berbagi sedikit tentang siapa saya, mulai dari latar belakang pendidikan, pengalaman, hingga minat yang saya tekuni. Data diri ini saya rangkai agar kamu bisa mendapatkan gambaran yang lebih jelas tentang perjalanan saya sebagai individu yang terus belajar dan berkembang.</p>
        <p>Bagi saya, setiap orang punya cerita unik yang membentuk dirinya hingga saat ini. Karena itu, data diri ini bukan sekadar informasi, tapi juga cerminan dari perjalanan kecil yang saya lewati dengan penuh usaha dan semangat.</p>
    </div>
        
        @include('layouts.footer')

</body>