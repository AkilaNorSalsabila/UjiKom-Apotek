<aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <div class="logo-main">
                <div class="logo-normal">
                    <img src="{{ asset('assets/images/logo-polije.png') }}" alt="Logo Polije" class="img-fluid" style="height: 30px;">
                </div>
            </div>
            <h4 class="logo-title ms-3 fw-bold">SIAKAD</h4>
        </a>
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true" style="cursor: pointer;">
            <i class="icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </i>
        </div>
    </div>

    <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
            <ul class="navbar-nav iq-main-menu" id="sidebar-menu">
                
                {{-- MENU DASHBOARD (Semua Bisa) --}}
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="icon">
                            <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4" d="M16.0756 2H19.4616C20.8639 2 22.0001 3.14585 22.0001 4.55996V7.97452C22.0001 9.38864 20.8639 10.5345 19.4616 10.5345H16.0756C14.6734 10.5345 13.5371 9.38864 13.5371 7.97452V4.55996C13.5371 3.14585 14.6734 2 16.0756 2Z" fill="currentColor"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.53852 2H7.92449C9.32676 2 10.463 3.14585 10.463 4.55996V7.97452C10.463 9.38864 9.32676 10.5345 7.92449 10.5345H4.53852C3.13626 10.5345 2 9.38864 2 7.97452V4.55996C2 3.14585 3.13626 2 4.53852 2ZM4.53852 13.4655H7.92449C9.32676 13.4655 10.463 14.6114 10.463 16.0255V19.44C10.463 20.8532 9.32676 22 7.92449 22H4.53852C3.13626 22 2 20.8532 2 19.44V16.0255C2 14.6114 3.13626 13.4655 4.53852 13.4655ZM19.4615 13.4655H16.0755C14.6732 13.4655 13.537 14.6114 13.537 16.0255V19.44C13.537 20.8532 14.6732 22 16.0755 22H19.4615C20.8637 22 22 20.8532 22 19.44V16.0255C22 14.6114 20.8637 13.4655 19.4615 13.4655Z" fill="currentColor"></path>
                            </svg>
                        </i>
                        <span class="item-name">Dashboard</span>
                    </a>
                </li>

                <hr class="hr-horizontal mb-2">

                {{-- MENU DATA MASTER (Hanya Admin) --}}
                @if(auth()->user()->role == 'admin')
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menu-data-master" role="button" aria-expanded="{{ Request::is('mahasiswa*', 'dosen*', 'matakuliah*', 'golongan*', 'ruang*') ? 'true' : 'false' }}" aria-controls="menu-data-master">
                        <i class="icon">
                            <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.97 3.5C12.97 3.22386 12.7461 3 12.47 3H11.53C11.2539 3 11.03 3.22386 11.03 3.5V5.53H12.97V3.5Z" fill="currentColor"></path><path opacity="0.4" d="M15.53 5.53H19.47C20.315 5.53 21 6.21497 21 7.05997V10.94C21 11.785 20.315 12.47 19.47 12.47H15.53C14.685 12.47 14 11.785 14 10.94V7.05997C14 6.21497 14.685 5.53 15.53 5.53Z" fill="currentColor"></path></svg>
                        </i>
                        <span class="item-name">Data Master</span>
                        <i class="right-icon">
                            <svg class="icon-18" width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.5 5L15.5 12L8.5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ Request::is('mahasiswa*', 'dosen*', 'matakuliah*', 'golongan*', 'ruang*') ? 'show' : '' }}" id="menu-data-master" data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('mahasiswa*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                                <i class="icon">
                                     <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.9849 15.3462C8.11731 15.3462 4.85449 15.9956 4.85449 18.2735C4.85449 20.5513 8.09639 21.2211 11.9849 21.2211C15.8525 21.2211 19.1153 20.5727 19.1153 18.2948C19.1153 16.0169 15.8744 15.3462 11.9849 15.3462Z" fill="currentColor"></path><path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M11.9849 12.0059C14.523 12.0059 16.5801 9.94779 16.5801 7.41077C16.5801 4.87375 14.523 2.81567 11.9849 2.81567C9.44688 2.81567 7.38879 4.87375 7.38879 7.41077C7.38879 9.94779 9.44688 12.0059 11.9849 12.0059Z" fill="currentColor"></path></svg>
                                </i>
                                <span class="item-name">Mahasiswa</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dosen*') ? 'active' : '' }}" href="{{ route('dosen.index') }}">
                                <i class="icon">
                                     <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2L2 7L12 12L22 7L12 2Z" fill="currentColor"></path><path opacity="0.4" d="M12 16C14.4853 16 16.5 13.9853 16.5 11.5C16.5 9.01472 14.4853 7 12 7C9.51472 7 7.5 9.01472 7.5 11.5C7.5 13.9853 9.51472 16 12 16Z" fill="currentColor"></path></svg>
                                </i>
                                <span class="item-name">Dosen</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('matakuliah*') ? 'active' : '' }}" href="{{ route('matakuliah.index') }}">
                                <i class="icon">
                                    <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.4" d="M19.954 13.3661H4.04593C3.21042 13.3661 2.53271 14.0438 2.53271 14.8793V18.8105C2.53271 20.5731 3.96181 22.0001 5.72223 22.0001H18.2777C20.0382 22.0001 21.4673 20.5731 21.4673 18.8105V14.8793C21.4673 14.0438 20.7896 13.3661 19.954 13.3661Z" fill="currentColor"></path><path d="M12 10.3636C14.1591 10.3636 15.91 8.6136 15.91 6.45455C15.91 4.29545 14.1591 2.54545 12 2.54545C9.84091 2.54545 8.09091 4.29545 8.09091 6.45455C8.09091 8.6136 9.84091 10.3636 12 10.3636Z" fill="currentColor"></path></svg>
                                </i>
                                <span class="item-name">Mata Kuliah</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('golongan*') ? 'active' : '' }}" href="{{ route('golongan.index') }}">
                                <i class="icon">
                                    <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.31885 10.4051L10.7441 13.5654C11.5312 13.9458 12.4578 13.9458 13.245 13.5654L19.6702 10.4051C20.669 9.91384 20.669 8.51476 19.6702 8.02348L13.245 4.86316C12.4578 4.48272 11.5312 4.48272 10.7441 4.86316L4.31885 8.02348C3.32007 8.51476 3.32007 9.91384 4.31885 10.4051Z" fill="currentColor"></path>
                                        <path opacity="0.4" d="M19.6702 12.0235L13.245 15.1838C12.4578 15.5643 11.5312 15.5643 10.7441 15.1838L4.31885 12.0235C3.32007 11.5322 3.32007 12.9313 4.31885 13.4226L10.7441 16.5829C11.5312 16.9633 12.4578 16.9633 13.245 16.5829L19.6702 13.4226C20.669 12.9313 20.669 11.5322 19.6702 12.0235Z" fill="currentColor"></path>
                                        <path opacity="0.4" d="M19.6702 16.0235L13.245 19.1838C12.4578 19.5643 11.5312 19.5643 10.7441 19.1838L4.31885 16.0235C3.32007 15.5322 3.32007 16.9313 4.31885 17.4226L10.7441 20.5829C11.5312 20.9633 12.4578 20.9633 13.245 20.5829L19.6702 17.4226C20.669 16.9313 20.669 15.5322 19.6702 16.0235Z" fill="currentColor"></path>
                                    </svg>
                                </i>
                                <span class="item-name">Golongan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('ruang*') ? 'active' : '' }}" href="{{ route('ruang.index') }}">
                                <i class="icon">
                                    <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.378 1.60034C12.15 1.48834 11.851 1.48834 11.623 1.60034L3.62198 5.53134C3.25098 5.71434 3.01198 6.08634 2.99998 6.49434L2.86898 11.2333C2.85498 11.2333 3.19398 12.1863 3.68298 12.3123C4.17098 12.4383 4.67398 12.2133 4.89698 11.7713L5.43798 10.6863C5.50398 10.5543 5.68998 10.4993 5.82098 10.5643C5.95298 10.6303 6.00798 10.8163 5.94298 10.9473L5.40198 12.0323C4.94398 12.9433 5.08098 14.0533 5.75198 14.8213L7.74498 17.1003C7.90998 17.2893 8.14698 17.3983 8.39698 17.3983H15.603C15.853 17.3983 16.09 17.2893 16.255 17.1003L18.248 14.8213C18.919 14.0533 19.056 12.9433 18.598 12.0323L18.057 10.9473C17.992 10.8163 18.047 10.6303 18.179 10.5643C18.31 10.4993 18.496 10.5543 18.562 10.6863L19.103 11.7713C19.326 12.2133 19.829 12.4383 20.317 12.3123C20.806 12.1863 21.145 11.7373 21.131 11.2333L21 6.49434C20.988 6.08634 20.749 5.71434 20.378 5.53134L12.378 1.60034Z" fill="currentColor"></path>
                                        <path opacity="0.4" d="M15.603 22.4995H8.39698C7.57098 22.4995 6.89998 21.8285 6.89998 21.0025V17.3985H17.1V21.0025C17.1 21.8285 16.429 22.4995 15.603 22.4995Z" fill="currentColor"></path>
                                    </svg>
                                </i>
                                <span class="item-name">Ruang Kuliah</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                {{-- MENU AKADEMIK (Semua Role: Admin, Dosen, Mahasiswa) --}}
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menu-akademik" role="button" aria-expanded="{{ Request::is('krs*', 'jadwal*', 'presensi*', 'pengampu*') ? 'true' : 'false' }}" aria-controls="menu-akademik">
                        <i class="icon">
                            <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2L2 7L12 12L22 7L12 2Z" fill="currentColor"></path></svg>
                        </i>
                        <span class="item-name">Akademik</span>
                        <i class="right-icon">
                            <svg class="icon-18" width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.5 5L15.5 12L8.5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ Request::is('krs*', 'jadwal*', 'presensi*', 'pengampu*') ? 'show' : '' }}" id="menu-akademik" data-bs-parent="#sidebar-menu">
                        
                        {{-- Pengampu MK: Hanya Admin --}}
                        @if(auth()->user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pengampu*') ? 'active' : '' }}" href="{{ route('pengampu.index') }}">
                                <i class="icon">
                                    <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 4V20M20 12H4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </i>
                                <span class="item-name">Pengampu MK</span>
                            </a>
                        </li>
                        @endif

                        {{-- Input KRS: Admin & Mahasiswa Bisa Akses --}}
                        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'mahasiswa')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('krs*') ? 'active' : '' }}" href="{{ route('krs.index') }}">
                                <i class="icon">
                                    <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.4" d="M16.191 2H7.81C4.77 2 3 3.78 3 6.83V17.16C3 20.21 4.77 22 7.81 22H16.19C19.23 22 21 20.21 21 17.16V6.83C21 3.78 19.23 2 16.19 2Z" fill="currentColor"></path>
                                        <path d="M8 7H16C16.41 7 16.75 7.34 16.75 7.75C16.75 8.16 16.41 8.5 16 8.5H8C7.59 8.5 7.25 8.16 7.25 7.75C7.25 7.34 7.59 7V8.5V7ZM8 11.25H16C16.41 11.25 16.75 11.59 16.75 12C16.75 12.41 16.41 12.75 16 12.75H8C7.59 12.75 7.25 12.41 7.25 12C7.25 11.59 7.59 11.25 8 11.25ZM13 15.5H8C7.59 15.5 7.25 15.84 7.25 16.25C7.25 16.66 7.59 17 8 17H13C13.41 17 13.75 16.66 13.75 16.25C13.75 15.84 13.41 15.5 13 15.5Z" fill="currentColor"></path>
                                    </svg>
                                </i>
                                <span class="item-name">{{ auth()->user()->role == 'mahasiswa' ? 'KRS Online' : 'Input KRS' }}</span>
                            </a>
                        </li>
                        @endif

                        {{-- Jadwal Kuliah: Admin, Dosen, Mahasiswa Bisa Akses --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('jadwal*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">
                                <i class="icon">
                                    <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.4" d="M18.5 3H5.5C3.01 3 1 4.75 1 7.32V17.69C1 20.25 3.01 22 5.5 22H18.5C20.99 22 23 20.25 23 17.69V7.32C23 4.75 20.99 3 18.5 3Z" fill="currentColor"></path>
                                        <path d="M15.24 1V5C15.24 5.41 15.58 5.75 16 5.75C16.42 5.75 16.76 5.41 16.76 5V1H18C18.41 1 18.75 1.34 18.75 1.75V3H5.25V1.75C5.25 1.34 5.59 1 6 1H7.24V5C7.24 5.41 7.58 5.75 8 5.75C8.42 5.75 8.76 5.41 8.76 5V1H15.24Z" fill="currentColor"></path>
                                        <path d="M7 13H12C12.41 13 12.75 13.34 12.75 13.75C12.75 14.16 12.41 14.5 12 14.5H7C6.59 14.5 6.25 14.16 6.25 13.75C6.25 13.34 6.59 13 7 13Z" fill="currentColor"></path>
                                    </svg>
                                </i>
                                <span class="item-name">{{ auth()->user()->role == 'mahasiswa' ? 'Jadwal Saya' : 'Jadwal Kuliah' }}</span>
                            </a>
                        </li>

                        {{-- Presensi: Admin, Dosen, Mahasiswa Bisa Akses --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('presensi*') ? 'active' : '' }}" href="{{ route('presensi.index') }}">
                                <i class="icon">
                                     <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.4" d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor"></path>
                                        <path d="M10.58 15.5899C10.21 15.5899 9.84 15.4499 9.56 15.1699L7.42 13.0199C6.86 12.4599 6.86 11.5399 7.42 10.9799C7.98 10.4199 8.9 10.4199 9.46 10.9799L10.58 12.1099L14.54 8.1499C15.1 7.5899 16.02 7.5899 16.58 8.1499C17.14 8.7099 17.14 9.6299 16.58 10.1899L11.6 15.1699C11.32 15.4499 10.95 15.5899 10.58 15.5899Z" fill="currentColor"></path>
                                    </svg>
                                </i>
                                <span class="item-name">{{ auth()->user()->role == 'mahasiswa' ? 'Riwayat Kehadiran' : 'Presensi Akademik' }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="sidebar-footer"></div>
</aside>