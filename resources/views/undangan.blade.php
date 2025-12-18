<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Wedding of {{ $invitation->pria_panggilan }} & {{ $invitation->wanita_panggilan }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Great+Vibes&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --gold: #D4AF37;
            --gold-dark: #b5952f;
            --light-blue: #E0F7FA;
            --dark-blue: #006064;
            --cream: #faf7f2;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--cream);
            overflow-x: hidden;
            color: #4a4a4a;
        }

        .font-bali { font-family: 'Cinzel', serif; }
        .font-script { font-family: 'Great Vibes', cursive; }

        /* --- BACKGROUNDS --- */
        
        /* 1. UPDATE: Cover Utama menggunakan image-main.jpg */
        #opening-cover {
            background-image: linear-gradient(to bottom, rgba(0, 40, 40, 0.6), rgba(0, 60, 60, 0.8)), url("{{ asset('assets/images/image-main.jpg') }}");
            background-size: cover;
            background-position: center;
            border-bottom: 5px solid var(--gold);
        }

        .bg-pattern-light {
            background-color: var(--cream);
            background-image: url("{{ asset('assets/pattern-light.png') }}"); 
            background-repeat: repeat;
        }

        .bg-pattern-dark {
            background-color: var(--dark-blue);
            background-image: url("{{ asset('assets/pattern-dark.png') }}");
            background-blend-mode: soft-light;
            background-repeat: repeat;
        }

        /* --- ORNAMEN --- */

        /* 2. UPDATE: Frame Foto Bali (Perbaikan Overflow) */
        .photo-frame-bali {
            position: relative;
            padding: 8px;
            border: 2px solid var(--gold);
            /* Membuat lengkungan sempurna di atas */
            border-radius: 500px 500px 0 0; 
            background: linear-gradient(45deg, var(--gold), #fff, var(--gold));
            box-shadow: 0 10px 20px -5px rgba(212, 175, 55, 0.4);
            /* KUNCI: Mencegah gambar keluar dari kotak */
            overflow: hidden; 
            z-index: 10;
            /* Memastikan rasio tetap portrait */
            aspect-ratio: 3 / 4;
        }

        .photo-inner {
            border-radius: 490px 490px 0 0; /* Radius dalam mengikuti luar */
            overflow: hidden;
            width: 100%;
            height: 100%;
            border: 4px solid white;
            position: relative;
            background-color: #fff;
        }
        
        .photo-inner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* 3. UPDATE: Divider (Ganti nama file & Ukuran diperkecil) */
        .bali-divider {
            width: 100%;
            max-width: 600px; /* Batasi lebar */
            height: 40px; /* Ukuran lebih proporsional, tidak terlalu besar */
            background-image: url("{{ asset('assets/divider-ornament.png') }}");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            margin: -20px auto;
            position: relative;
            z-index: 20;
            opacity: 1; 
        }
        
        /* Divider khusus untuk pemisah galeri yang sedikit lebih tebal */
        .bali-divider-thick {
            height: 50px;
            margin: 0 auto;
            filter: drop-shadow(0 2px 2px rgba(0,0,0,0.2));
        }

        .divider-flip { transform: scaleY(-1); }

        /* Bunga Pojok */
        .corner-flower {
            position: absolute;
            width: 70px;
            z-index: 30;
            filter: drop-shadow(2px 2px 2px rgba(0,0,0,0.3));
        }
        .flower-tl { top: -20px; left: -20px; transform: rotate(-20deg); }
        .flower-tr { top: -20px; right: -20px; transform: scaleX(-1) rotate(-20deg); }
        .flower-br { bottom: -20px; right: -20px; transform: rotate(160deg); }
        .flower-bl { bottom: -20px; left: -20px; transform: rotate(180deg); }

        /* --- UTILITY --- */
        .text-gold { color: var(--gold); }
        .text-gold-shadow { color: var(--gold); text-shadow: 1px 1px 2px rgba(0,0,0,0.5); }
        
        .music-box { animation: spin 4s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        
        .wishes-container { max-height: 400px; overflow-y: auto; }
        .wishes-container::-webkit-scrollbar { width: 5px; }
        .wishes-container::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 5px; }
    </style>
</head>
<body class="antialiased">

    <audio id="bg-music" loop>
        <source src="{{ asset('assets/music.mp3') }}" type="audio/mp3">
    </audio>

    <div id="music-control" class="fixed bottom-5 right-5 z-50 hidden cursor-pointer bg-white p-3 rounded-full shadow-lg border-2 border-[#D4AF37]" onclick="toggleMusic()">
        <i class="fas fa-compact-disc text-2xl text-[#D4AF37] music-box"></i>
    </div>

    <div id="opening-cover" class="fixed inset-0 z-50 flex flex-col justify-center items-center text-white text-center transition-transform duration-1000">
        <div class="mb-2 animate-pulse" data-aos="fade-down">
            <h3 class="text-xl font-bali tracking-widest text-gold-shadow">The Wedding of</h3>
        </div>
        
        <h1 class="text-6xl font-script text-[#D4AF37] mb-4 drop-shadow-xl">
            {{ $invitation->pria_panggilan }} & {{ $invitation->wanita_panggilan }}
        </h1>
        
        <p class="font-bali text-sm border-t border-b border-[#D4AF37] py-2 px-8 mb-8 inline-block">
            {{ \Carbon\Carbon::parse($invitation->tanggal_acara)->format('d . m . Y') }}
        </p>

        <div class="mb-10 bg-black/40 p-6 rounded-xl border border-[#D4AF37] backdrop-blur-md relative mx-4" data-aos="zoom-in">
            <img src="{{ asset('assets/flower-gold.png') }}" class="absolute -top-4 -left-4 w-10">
            <img src="{{ asset('assets/flower-gold.png') }}" class="absolute -bottom-4 -right-4 w-10 rotate-180">
            
            <p class="font-bali text-xs mb-2 text-gray-200 uppercase tracking-widest">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <h3 class="text-2xl font-bold text-[#D4AF37] font-sans capitalize">
                {{ $guestName }}
            </h3>
        </div>

        <button onclick="openInvitation()" class="bg-[#D4AF37] hover:bg-[#b5952f] text-white font-bold py-3 px-10 rounded-full shadow-[0_0_15px_rgba(212,175,55,0.6)] transition transform hover:scale-105 flex items-center gap-3 border border-white">
            <i class="fas fa-envelope-open"></i> Buka Undangan
        </button>
    </div>

    <main id="main-content" class="hidden opacity-0 transition-opacity duration-1000">

        <section class="py-24 px-6 text-center bg-pattern-light relative z-10">
            <div class="max-w-3xl mx-auto relative" data-aos="fade-up">
                
                <img src="{{ asset('assets/flower-gold.png') }}" class="hidden md:block absolute top-0 -left-16 w-24 opacity-60">
                <img src="{{ asset('assets/flower-gold.png') }}" class="hidden md:block absolute top-0 -right-16 w-24 opacity-60 scale-x-[-1]">

                <img src="{{ asset('assets/omkara.png') }}" class="mx-auto mb-6 w-20 drop-shadow-md" alt="Om Kara"/>
                <p class="font-bali text-[#D4AF37] text-2xl font-bold mb-4">Om Swastyastu</p>
                <p class="italic text-gray-600 mb-6 leading-relaxed">
                    {{ $invitation->salam_pembuka ?? '"Atas Asung Kertha Wara Nugraha Ida Sang Hyang Widhi Wasa, kami bermaksud menyelenggarakan upacara Manusa Yadnya (Pawiwahan) putra-putri kami:"' }}
                </p>
                
                <div class="text-xs text-gray-500 max-w-lg mx-auto border-l-2 border-[#D4AF37] pl-4 italic text-left">
                    {{ $invitation->quote ?? '"Grbhnāmi te saubhagatvāya hastam..." (Rgveda X.85.36)' }}
                </div>
            </div>
        </section>

        <div class="bali-divider divider-flip"></div>

        <section class="py-24 px-4 bg-white relative">
            <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-16 items-center relative z-10">
                
                <div class="text-center" data-aos="fade-right">
                    <div class="relative mx-auto w-64 mb-10">
                        <img src="{{ asset('assets/flower-gold.png') }}" class="corner-flower flower-tl">
                        
                        <div class="photo-frame-bali">
                            <div class="photo-inner">
                                <img src="{{ asset('assets/images/' . $invitation->pria_foto) }}" alt="Mempelai Pria">
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative z-20">
                        <h2 class="text-4xl font-script text-[#006064] mb-2">{{ $invitation->pria_nama }}</h2>
                        <p class="text-xl font-bold font-bali text-[#D4AF37]">Putra</p>
                        <p class="mt-3 text-sm text-gray-600 leading-relaxed">{{ $invitation->pria_ortu }}</p>
                    </div>
                </div>

                <div class="text-center" data-aos="fade-left">
                    <div class="relative mx-auto w-64 mb-10">
                        <img src="{{ asset('assets/flower-gold.png') }}" class="corner-flower flower-tr">
                        
                        <div class="photo-frame-bali">
                            <div class="photo-inner">
                                <img src="{{ asset('assets/images/' . $invitation->wanita_foto) }}" alt="Mempelai Wanita">
                            </div>
                        </div>
                    </div>

                    <div class="relative z-20">
                        <h2 class="text-4xl font-script text-[#006064] mb-2">{{ $invitation->wanita_nama }}</h2>
                        <p class="text-xl font-bold font-bali text-[#D4AF37]">Putri</p>
                        <p class="mt-3 text-sm text-gray-600 leading-relaxed">{{ $invitation->wanita_ortu }}</p>
                    </div>
                </div>

            </div>
        </section>

        <div class="bali-divider"></div>

        <section class="py-28 px-6 bg-pattern-dark text-white text-center relative -mt-5 pt-20">
            <div class="max-w-4xl mx-auto bg-white/95 text-gray-800 rounded-xl shadow-2xl p-8 md:p-12 border-4 border-[#D4AF37] relative" data-aos="zoom-in">
                
                <img src="{{ asset('assets/flower-gold.png') }}" class="corner-flower flower-tl">
                <img src="{{ asset('assets/flower-gold.png') }}" class="corner-flower flower-tr">

                <h3 class="text-4xl font-script text-[#006064] mb-8 relative z-10">Pawiwahan</h3>
                
                <div class="flex flex-col md:flex-row justify-center gap-8 mb-8 relative z-10">
                    <div class="flex-1 border-r md:border-r border-[#D4AF37] md:border-b-0 border-b pb-4 md:pb-0">
                        <i class="far fa-calendar-alt text-3xl text-[#D4AF37] mb-2"></i>
                        <p class="font-bold text-lg">
                            {{ \Carbon\Carbon::parse($invitation->tanggal_acara)->isoFormat('dddd, D MMMM Y') }}
                        </p>
                    </div>
                    <div class="flex-1">
                        <i class="far fa-clock text-3xl text-[#D4AF37] mb-2"></i>
                        <p class="font-bold text-lg">{{ $invitation->jam_acara }} WITA - Selesai</p>
                    </div>
                </div>

                <p class="mb-8 text-sm md:text-base px-4">
                    Bertempat di:<br>
                    <strong>{{ $invitation->lokasi_nama }}</strong>
                </p>

                <a href="{{ $invitation->lokasi_gmaps }}" target="_blank" class="inline-block bg-[#006064] text-white py-3 px-8 rounded hover:bg-[#004d50] transition mb-10 shadow-lg relative z-10">
                    <i class="fas fa-location-arrow mr-2"></i> Petunjuk Arah
                </a>

                <div class="border-t-2 border-dotted border-[#D4AF37] pt-8">
                    <h4 class="font-bali text-[#D4AF37] mb-6">Menuju Hari Bahagia</h4>
                    <div class="grid grid-cols-4 gap-2 md:gap-4 text-center max-w-md mx-auto">
                        <div class="bg-[#006064] text-white rounded p-2 shadow">
                            <span id="days" class="text-2xl font-bold block">00</span> <span class="text-[10px] uppercase">Hari</span>
                        </div>
                        <div class="bg-[#006064] text-white rounded p-2 shadow">
                            <span id="hours" class="text-2xl font-bold block">00</span> <span class="text-[10px] uppercase">Jam</span>
                        </div>
                        <div class="bg-[#006064] text-white rounded p-2 shadow">
                            <span id="minutes" class="text-2xl font-bold block">00</span> <span class="text-[10px] uppercase">Menit</span>
                        </div>
                        <div class="bg-[#006064] text-white rounded p-2 shadow">
                            <span id="seconds" class="text-2xl font-bold block">00</span> <span class="text-[10px] uppercase">Detik</span>
                        </div>
                    </div>
                    <div id="expired-msg" class="hidden mt-4 text-[#D4AF37] font-bold">Acara Telah Selesai</div>
                </div>
            </div>
        </section>

        <div class="bg-pattern-light pt-10 pb-0">
            <div class="bali-divider bali-divider-thick divider-flip"></div>
        </div>

        <section class="py-10 px-4 bg-pattern-light">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bali text-center text-[#006064] mb-8">Galeri Foto</h2>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 border-2 border-[#D4AF37] rounded-lg bg-white">
                    <div class="col-span-2 row-span-2 rounded overflow-hidden shadow"><img src="{{ asset('assets/images/image-main.jpg') }}" class="w-full h-full object-cover hover:scale-110 transition duration-700"></div>
                    <div class="rounded overflow-hidden shadow"><img src="{{ asset('assets/images/image-main.jpg') }}" class="w-full h-full object-cover hover:scale-110 transition duration-700"></div>
                    <div class="rounded overflow-hidden shadow"><img src="{{ asset('assets/images/image1.jpg') }}" class="w-full h-full object-cover hover:scale-110 transition duration-700"></div>
                    <div class="col-span-2 rounded overflow-hidden shadow"><img src="{{ asset('assets/images/image1.jpg') }}" class="w-full h-full object-cover hover:scale-110 transition duration-700"></div>
                </div>
            </div>
        </section>

        <div class="bg-pattern-light pt-0 pb-10">
            <div class="bali-divider bali-divider-thick"></div>
        </div>

        <section class="py-20 px-4 bg-white relative">
            <div class="absolute inset-0 opacity-20 bg-[url('{{ asset('assets/pattern-light.png') }}')]"></div>

            <div class="max-w-lg mx-auto relative z-10 text-center" data-aos="fade-up">
                <h2 class="text-3xl font-bali text-[#006064] mb-4">Tanda Kasih</h2>
                <p class="text-sm text-gray-600 mb-8">Tanpa mengurangi rasa hormat, bagi Anda yang ingin memberikan tanda kasih, dapat melalui:</p>
                
                <div class="border-2 border-[#D4AF37] rounded-xl p-8 bg-[#E0F7FA]/80 relative overflow-hidden shadow-lg">
                    <img src="{{ asset('assets/flower-gold.png') }}" class="absolute -bottom-6 -right-6 w-24 opacity-20 rotate-45">

                    <p class="font-bold text-2xl text-[#006064] mb-2">{{ $invitation->nama_bank ?? 'BANK' }}</p>
                    <p class="text-3xl font-mono font-bold tracking-widest my-4 text-gray-800 select-all" id="rek-num">
                        {{ $invitation->no_rekening }}
                    </p>
                    <p class="text-sm text-gray-600 mb-6">a.n {{ $invitation->atas_nama_rekening ?? $invitation->wanita_nama }}</p>
                    
                    <button onclick="copyToClipboard('{{ $invitation->no_rekening }}')" class="text-xs bg-[#006064] text-white py-3 px-6 rounded-full hover:bg-[#004d50] transition flex items-center justify-center gap-2 mx-auto">
                        <i class="far fa-copy"></i> Salin No. Rekening
                    </button>
                </div>
            </div>
        </section>

        <div class="bali-divider"></div>

        <section class="py-24 px-4 bg-pattern-light" id="wishes-section">
            <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-xl border-t-4 border-[#D4AF37]" data-aos="fade-up">
                <h2 class="text-2xl font-bali text-center text-[#006064] mb-6">Ucapan & Doa</h2>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 text-center text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('wishes.store', $invitation->slug) }}" method="POST" class="space-y-5 mb-10">
                    @csrf 
                    <div class="relative">
                        <i class="fas fa-user absolute left-3 top-3 text-[#D4AF37]"></i>
                        <input type="text" name="nama" placeholder="Nama Anda" class="w-full border border-gray-300 rounded p-2 pl-10 focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37]" required>
                    </div>

                    <div class="relative">
                        <i class="fas fa-check-circle absolute left-3 top-3 text-[#D4AF37]"></i>
                        <select name="kehadiran" class="w-full border border-gray-300 rounded p-2 pl-10 focus:outline-none focus:border-[#D4AF37] bg-white">
                            <option value="Hadir">Hadir</option>
                            <option value="Tidak Hadir">Tidak Hadir</option>
                            <option value="Masih Ragu">Masih Ragu</option>
                        </select>
                    </div>

                    <div class="relative">
                        <textarea name="ucapan" placeholder="Tulis ucapan dan doa..." rows="4" class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37]" required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-[#D4AF37] text-white py-3 rounded hover:bg-[#b5952f] font-bold transition shadow-md">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Ucapan
                    </button>
                </form>

                <div class="wishes-container space-y-4 pr-2">
                    @foreach($wishes as $wish)
                        <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-[#006064] shadow-sm">
                            <div class="flex justify-between items-center mb-2">
                                <h4 class="font-bold text-[#006064] capitalize">{{ $wish->nama }}</h4>
                                <span class="text-[10px] text-white px-2 py-1 rounded-full 
                                    {{ $wish->kehadiran == 'Hadir' ? 'bg-green-600' : ($wish->kehadiran == 'Tidak Hadir' ? 'bg-red-500' : 'bg-yellow-500') }}">
                                    {{ $wish->kehadiran }}
                                </span>
                            </div>
                            <p class="text-gray-700 text-sm mb-2 italic">"{{ $wish->ucapan }}"</p>
                            <small class="text-gray-400 text-xs flex items-center gap-1">
                                <i class="far fa-clock"></i> {{ $wish->created_at->diffForHumans() }}
                            </small>
                        </div>
                    @endforeach

                    @if($wishes->isEmpty())
                        <p class="text-center text-gray-500 italic py-4">Belum ada ucapan. Jadilah yang pertama!</p>
                    @endif
                </div>
            </div>
        </section>

        <footer class="py-10 bg-pattern-dark text-white text-center relative border-t-4 border-[#D4AF37]">
            <h1 class="text-3xl font-script mb-2 text-[#D4AF37]">{{ $invitation->pria_panggilan }} & {{ $invitation->wanita_panggilan }}</h1>
            <p class="text-xs opacity-70">© 2025 Undanganku Wedding Invitation</p>
        </footer>

    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Logic Buka Undangan
        function openInvitation() {
            document.getElementById('opening-cover').style.transform = 'translateY(-100%)';
            document.getElementById('main-content').classList.remove('hidden');
            setTimeout(() => document.getElementById('main-content').classList.remove('opacity-0'), 500);
            
            var audio = document.getElementById('bg-music');
            audio.play().catch(error => console.log("Audio play blocked by browser"));
            document.getElementById('music-control').classList.remove('hidden');
        }

        // Logic Musik
        function toggleMusic() {
            var audio = document.getElementById('bg-music');
            var icon = document.querySelector('.music-box');
            if (audio.paused) { 
                audio.play(); 
                icon.style.animationPlayState = 'running'; 
            } else { 
                audio.pause(); 
                icon.style.animationPlayState = 'paused'; 
            }
        }

        // Logic Copy Rekening
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => alert('Nomor rekening berhasil disalin!'));
        }

        // --- LOGIC COUNTDOWN TIMER ---
        var targetDateString = "{{ $targetDate }}"; // Dari Controller Laravel
        var countDownDate = new Date(targetDateString.replace(" ", "T")).getTime();

        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            if (distance > 0) {
                document.getElementById("days").innerHTML = days < 10 ? '0' + days : days;
                document.getElementById("hours").innerHTML = hours < 10 ? '0' + hours : hours;
                document.getElementById("minutes").innerHTML = minutes < 10 ? '0' + minutes : minutes;
                document.getElementById("seconds").innerHTML = seconds < 10 ? '0' + seconds : seconds;
            } else {
                clearInterval(x);
                document.getElementById("expired-msg").classList.remove("hidden");
                // Set angka jadi 00 semua
                ['days', 'hours', 'minutes', 'seconds'].forEach(id => document.getElementById(id).innerHTML = "00");
            }
        }, 1000);
    </script>
</body>
</html>