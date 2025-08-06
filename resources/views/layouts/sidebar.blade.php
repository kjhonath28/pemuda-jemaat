<!-- SIDEBAR -->
<div id="sidebar" class="py-3"
    style="width: 220px; background: #212529; height: 100vh; overflow-y: auto; position:fixed; color: #fff;">
    <h4 class="text-center mb-4">Informasi Sistem Pemuda GKE Eppata</h4>
    <ul class="nav flex-column ps-3">
        <!-- Akses CRUD berdasarkan role -->
        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'pengurus')
            <li class="nav-item mb-2">
                <a href="{{ route('pengguna.index') }}" class="nav-link text-white">
                    <i class="bi bi-people"></i> Pengguna
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('jadwal.list') }}" class="nav-link text-white">
                    <i class="bi bi-calendar-event"></i> Jadwal Ibadah
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('keuangan.index') }}" class="nav-link text-white">
                    <i class="bi bi-cash-stack"></i> Keuangan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('inventaris.index') }}" class="nav-link text-white">
                    <i class="bi bi-box-seam"></i> Inventaris Pemuda
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('rapat.index') }}" class="nav-link text-white">
                    <i class="bi bi-people-fill"></i> Rapat
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="kepanitiaanDropdown" role="button"
                    data-bs-toggle="dropdown"><i class="fas fa-puzzle-piece"></i>
                    Kepanitiaan
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('kepanitiaan.index') }}"><i
                                class="bi bi-building"></i>Bentuk Kepanitiaan</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.kepanitiaan.pengajuan') }}"
                            style="background-color: transparent; color: inherit; transition: none;">
                            <i class="bi
                            bi-person-check-fill"></i>
                            Pengajuan Anggota
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                            href="{{ route('rapat.panitia.index') }}"style="background-color: transparent; color: inherit; transition: none;">
                            <i class="bi bi-calendar-check"></i> <!-- bisa pakai icon lain -->
                            Rapat Panitia
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="laporanDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
                <ul class="dropdown-menu" aria-labelledby="laporanDropdown">
                    <li>
                        <a class="dropdown-item" href="{{ route('laporan.keuangan') }}">
                            <i class="bi bi-cash-stack"></i> Laporan Keuangan
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('laporan.rapat') }}">
                            <i class="bi bi-people-fill"></i> Laporan Rapat Panitia
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('laporan.ibadah') }}">
                            <i class="bi bi-check2-square"></i> Laporan Kehadiran
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('laporan.aspirasi') }}">
                            <i class="bi bi-chat-dots"></i> Laporan Aspirasi
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('laporan.kegiatan') }}">
                            <i class="bi bi-calendar4-week"></i> Laporan Kegiatan
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('laporan.inventaris') }}">
                            📦 Laporan Inventaris
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('laporan.program-kerja') }}">
                            <i class="bi bi-briefcase"></i> Laporan Program Kerja
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('laporan.evaluasi') }}">
                            <i class="bi bi-clipboard-data"></i>
                            <span>Laporan Evaluasi Pelayanan</span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="nav-item mb-2">
                <a href="{{ route('daftar-hadir.index') }}" class="nav-link text-white">
                    <i class="bi bi-clipboard-check"></i> Daftar Hadir Ibadah
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('program-kerja.index') }}" class="nav-link text-white">
                    <i class="bi bi-briefcase"></i> Program Kerja
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('kegiatan.index') }}" class="nav-link text-white">
                    <i class="bi bi-calendar"></i> Kegiatan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('evaluasi.index') }}" class="nav-link text-white">
                    <i class="bi bi-bar-chart-line"></i> Evaluasi Pelayanan Pemuda
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('aspirasi.index') }}" class="nav-link text-white">
                    <i class="bi bi-chat-left-text"></i> Usulan & Aspirasi
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('pembinaan.index') }}" class="nav-link text-white">
                    <i class="bi bi-person-badge"></i> Pembinaan & Pengkaderan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('hari-besar.index') }}" class="nav-link text-white">
                    <i class="bi bi-calendar3"></i> Hari Besar Pemuda
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href=" {{ route('donatur.index') }}" class="nav-link text-white">
                    <i class="bi bi-hand-thumbs-up"></i> Donatur
                </a>
            </li>
        @endif

        @if (Auth::user()->role == 'pemuda')
            <li class="nav-item mb-2">
                <a href="{{ route('jadwal.pemuda') }}" class="nav-link text-white">
                    <i class="bi bi-calendar-event"></i> Lihat Jadwal Ibadah
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('daftarhadir.pemuda.form') }}" class="nav-link text-white">
                    <i class="bi bi-clipboard-check"></i> Isi Daftar Hadir Ibadah
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('aspirasi.form') }}" class="nav-link text-white">
                    <i class="bi bi-chat-left-text"></i> Isi Usulan & Aspirasi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('kepanitiaan.list') }}">
                    <i class="bi bi-people"></i> Daftar Kepanitiaan
                </a>
            </li>
        @endif

        @if (Auth::user()->role == 'ketua')
            <li class="nav-item mb-2">
                <a href="{{ route('ketua.jadwal') }}" class="nav-link text-white">
                    <i class="bi bi-calendar-event"></i> Lihat Jadwal Ibadah
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('ketua.inventaris') }}" class="nav-link text-white">
                    <i class="bi bi-box-seam"></i> Lihat Inventaris Pemuda
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('ketua.rapat.mendatang') }}" class="nav-link text-white">
                    <i class="bi bi-people-fill"></i> Lihat Rapat Mendatang
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('ketua.absensi.index') }}" class="nav-link text-white">
                    <i class="bi bi-clipboard-check"></i> Lihat Daftar Hadir Ibadah
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('ketua.aspirasi.index') }}" class="nav-link text-white">
                    <i class="bi bi-chat-left-text"></i> Lihat Usulan & Aspirasi
                </a>
            </li>
        @endif
    </ul>

    <!-- Profil section di sidebar -->
    <div class="d-flex align-items-center px-3 py-2">
        <img src="{{ Auth::user()->foto ?? asset('images/default-profile.jpg') }}" alt="Foto Profil"
            class="rounded-circle me-2 border" style="width: 40px; height: 40px; object-fit: cover;"
            onerror="this.onerror=null; this.src='{{ asset('images/default-profile.jpg') }}';">
        <div>
            <strong>{{ Auth::user()->name }}</strong>
            <div class="dropdown mt-1">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Menu Profil
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Pengaturan Profil</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
