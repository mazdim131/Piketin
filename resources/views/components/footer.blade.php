@push('style')
    <style>
        .footer-link {
            position: relative;
            padding-bottom: 4px;
        }

        .footer-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: #ffffff;
            transition: width 0.2s ease;
        }

        .footer-link:hover::after {
            width: 100%;
        }

        .footer-social {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .footer-social:hover {
            background: #ffffff;
            color: #059669;
            transform: translateY(-2px);
        }
    </style>
@endpush

<footer class="container mt-5 mb-4 rounded-4 p-4 p-md-5 text-white position-relative overflow-hidden"
    style="background: linear-gradient(135deg, #059669 0%, #10b981 60%, #34d399 100%); box-shadow: 0 18px 40px rgba(5,150,105,0.25);">
    <div class="position-absolute top-0 end-0 opacity-25"
        style="width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,0.18);transform:translate(30%,-30%);">
    </div>

    <div class="row g-4 align-items-center position-relative">
        <div class="col-12 col-md-4 text-center text-md-start">
            <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                <img src="{{ asset('images/Piketin_logo.png') }}" alt="Piketin" style="height: 40px;">
                <h2 class="mb-0 fw-bold" style="letter-spacing: -0.5px;">Piketin</h2>
            </div>
            <p class="mt-3 mb-0 small opacity-75">Aplikasi manajemen piket dan kas kelas yang rapi, cepat, dan tertata.
            </p>
        </div>

        <div class="col-12 col-md-4 text-center">
            <div class="d-flex justify-content-center gap-4">
            </div>
        </div>

        <div class="col-12 col-md-4 text-center text-md-end">
            <div class="d-flex justify-content-center justify-content-md-end gap-3">
                <a href="{{ route('home') }}"
                    class="text-white text-decoration-none fw-semibold footer-social">Beranda</a>
                <button type="button" class="text-white text-decoration-none fw-semibold footer-social"
                    data-bs-toggle="modal" data-bs-target="#modalContact">Kontak</button>
                <a href="{{ route('about') }}"
                    class="text-white text-decoration-none fw-semibold footer-social">Tentang</a>
            </div>
        </div>
    </div>

    <hr class="my-4" style="border-color: rgba(255,255,255,0.3);">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small opacity-90">
        <p class="mb-0">© 2026 Piketin. All rights reserved.</p>
        <p class="mb-0">Dimas Hadi Syandana | PPLG Xi-3 | Cicurug 4</p>
    </div>
</footer>

<div class="modal fade" id="modalContact" tabindex="-1" aria-labelledby="modalContactLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 520px;">
        <div class="modal-content border-0 p-5" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">

            <!-- Modal Header (Tombol Close) -->
            <div class="d-flex justify-content-end mb-2">
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"
                    style="font-size: 0.9rem;"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-0">
                <div class="align-items-center gap-3 mb-4">
                    <h1>Lebih Dekat Dengan Kami!</h1>
                    <p>Mempunyai saran mengenai layanan platform ini? Sampaikan di sini</p>
                </div>

                <!-- Form Absensi -->
                <form action="{{ route('messageContact') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <textarea name="message" cols="30" rows="10" placeholder="Tulis pesan untuk kami" class="form-control py-2 px-3 border-secodary-subtle" style="border-radius: 10px; font-size: 0.9rem; color: #555;
                        @error('message') is-invalid @enderror" required></textarea>
                    </div>

                    <div class="form-check d-flex align-items-start gap-2 mb-4">
                        <input class="form-check-input mt-1 flex-shrink-0" type="checkbox" id="checkPiket"
                            style="border-color: #ccc; cursor: pointer;" required>
                        <label class="form-check-label text-dark fw-medium" for="checkPiket"
                            style="font-size: 0.78rem; line-height: 1.35; cursor: pointer;">
                            Saya menyetujui kebijakan dan privasi
                        </label>
                    </div>

                    <button type="submit" class="btn w-100 py-2.5 text-white fw-medium border-0 btn btn-success btn-lg rounded-4"
                        style="transition: background 0.2s;"
                        onmouseover="this.style.backgroundColor='#047857'"
                        onmouseout="this.style.backgroundColor='#059669'">
                        Kirim Pesan
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>
