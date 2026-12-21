<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title> @yield('title')  {{ $title ?? ': Admin'}}</title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500" rel="stylesheet">
    <!-- waves.css -->
    <link rel="stylesheet" href="{{ asset('style/assets/pages/waves/css/waves.min.css') }}" type="text/css" media="all">
      <!-- Required Fremwork -->
      <link rel="stylesheet" type="text/css" href="{{ asset('style/assets/css/bootstrap/css/bootstrap.min.css') }}">
      <!-- waves.css -->
      <link rel="stylesheet" href="{{ asset('style/assets/pages/waves/css/waves.min.css') }}" type="text/css" media="all">
      <!-- themify icon -->
      <link rel="stylesheet" type="text/css" href="{{ asset('style/assets/icon/themify-icons/themify-icons.css') }}">
      <!-- Font Awesome -->
      <link rel="stylesheet" type="text/css" href="{{ asset('style/assets/icon/font-awesome/css/font-awesome.min.css') }}">
      <!-- scrollbar.css -->
      <link rel="stylesheet" type="text/css" href="{{ asset('style/assets/css/jquery.mCustomScrollbar.css') }}">
        <!-- am chart export.css -->
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
      <!-- Style.css -->
      <link rel="stylesheet" type="text/css" href="{{ asset('style/assets/css/style.css') }}">
      <link rel="stylesheet" type="text/css" href="{{ asset('style/assets/css/table.css') }}">
      <link href="{{ asset('style/assets/datatables-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
      <link rel="stylesheet" type="text/css" href="{{ asset('style/assets/css/datepicker.css') }}">
      
      <link href="{{ asset('style/assets/datatables-responsive/css/responsive.bootstrap4.min.css')}}" rel="stylesheet">
      <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/44.2.1/ckeditor5.css" />
      <script src="{{asset('assets/ckeditor/ckeditor.js')}}"></script>
     
      <style>
        .user-profile img.img-radius, .main-menu-header img.img-radius { object-fit: cover; }

        /* Izinkan label menu sidebar admin (termasuk Prakerin, Kunjungan & Magang) tampil utuh tanpa terpotong */
        .pcoded:not([vertical-nav-type="collapsed"]) .pcoded-navbar .pcoded-item > li > a {
            display: flex !important;
            align-items: center !important;
            height: auto !important;
            min-height: 40px;
            padding: 8px 14px !important;
            line-height: 1.35 !important;
        }
        .pcoded:not([vertical-nav-type="collapsed"]) .pcoded-navbar .pcoded-item > li > a > .pcoded-micon {
            flex-shrink: 0;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
        }
        .pcoded:not([vertical-nav-type="collapsed"]) .pcoded-navbar .pcoded-item > li > a > .pcoded-mtext {
            position: static !important;
            top: auto !important;
            white-space: normal !important;
            line-height: 1.35 !important;
            flex: 1;
            min-width: 0;
        }

        /* Modal Konfirmasi Hapus Global */
        .adm-confirm-backdrop {
            position: fixed;
            inset: 0;
            z-index: 100050;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(15, 23, 42, 0.56);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }
        .adm-confirm-backdrop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .adm-confirm-dialog {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 20px;
            padding: 28px 26px 24px;
            text-align: center;
            box-shadow: 0 25px 60px -12px rgba(15, 23, 42, 0.35), 0 4px 16px rgba(15, 23, 42, 0.08);
            transform: translateY(10px) scale(0.96);
            transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }
        .adm-confirm-backdrop.is-open .adm-confirm-dialog {
            transform: translateY(0) scale(1);
        }
        .adm-confirm-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 32px;
            height: 32px;
            border: 0;
            border-radius: 50%;
            background: #f1f5f9;
            color: #64748b;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s, color 0.15s;
        }
        .adm-confirm-close:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        .adm-confirm-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #fef2f2;
            border: 6px solid #fff1f2;
            box-shadow: 0 0 0 1px #fecaca;
            color: #dc2626;
            font-size: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .adm-confirm-title {
            margin: 0 0 8px;
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
        }
        .adm-confirm-msg {
            margin: 0;
            font-size: 14px;
            color: #475569;
            line-height: 1.55;
        }
        .adm-confirm-item {
            display: none;
            margin: 14px auto 0;
            padding: 9px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            font-size: 13.5px;
            font-weight: 600;
            word-break: break-word;
        }
        .adm-confirm-note {
            margin: 12px 0 0;
            font-size: 12px;
            color: #94a3b8;
        }
        .adm-confirm-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 22px;
        }
        .adm-confirm-btn {
            height: 42px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.16s ease;
        }
        .adm-confirm-cancel {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
        }
        .adm-confirm-cancel:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }
        .adm-confirm-ok {
            border: 0;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            box-shadow: 0 8px 20px -6px rgba(220, 38, 38, 0.55);
        }
        .adm-confirm-ok:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 10px 24px -6px rgba(220, 38, 38, 0.65);
        }
        .adm-confirm-ok:disabled {
            opacity: 0.78;
            cursor: wait;
            transform: none;
        }

        /* Lonceng Pesan Masuk di header admin */
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown {
            z-index: 1060;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-toggle {
            position: relative;
            display: inline-block;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-toggle .notif-badge {
            position: absolute;
            top: 6px;
            right: -2px;
            left: auto;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #ef4444 !important;
            color: #ffffff !important;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.45);
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-toggle .notif-badge::before,
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-toggle .notif-badge::after {
            content: none !important;
            display: none !important;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .show-notification.notif-panel {
            width: 25rem;
            max-width: calc(100vw - 24px);
            max-height: calc(100vh - 96px);
            top: 62px;
            transform: none;
            overflow-y: auto;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            border: 1px solid #e6edf5;
            border-radius: 14px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.18);
            background: #ffffff;
            z-index: 1050;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown.active:before {
            display: none;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li {
            float: none !important;
            width: 100% !important;
            margin: 0;
            padding: 0 !important;
            line-height: 1.45;
            border-top: 1px solid #f1f5f9 !important;
            background: #ffffff;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li:first-child {
            padding: 0 !important;
            border-top: 0 !important;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li:hover {
            background: #ffffff;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li.notif-head,
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li.notif-head:hover {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 16px !important;
            background: linear-gradient(135deg, #f8fbff 0%, #ffffff 100%) !important;
        }
        .notif-head-text h6 {
            display: flex !important;
            align-items: center;
            gap: 6px;
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }
        .notif-head-text h6 i {
            color: #2563eb;
            font-size: 14px;
        }
        .notif-head-text small {
            display: block;
            margin-top: 2px;
            font-size: 11.5px;
            color: #94a3b8;
        }
        .notif-new-pill {
            flex: none;
            padding: 4px 9px;
            border-radius: 999px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li.notif-item:hover {
            background: #f8fafc !important;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-item .notif-link {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 16px !important;
            color: inherit !important;
            text-decoration: none !important;
            width: 100%;
        }
        .notif-avatar {
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4099ff, #6366f1);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(64, 153, 255, 0.25);
        }
        .notif-body {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .notif-user-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
        }
        .notif-user {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            overflow-wrap: anywhere;
            line-height: 1.35;
        }
        .notif-time {
            flex: none;
            font-size: 10.5px;
            color: #94a3b8;
            white-space: nowrap;
        }
        .notif-msg {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-size: 12.5px;
            line-height: 1.45;
            color: #475569;
            overflow-wrap: anywhere;
        }
        .notif-meta {
            display: flex;
            align-items: center;
            gap: 5px;
            min-width: 0;
            margin-top: 1px;
            font-size: 11.5px;
            color: #94a3b8;
        }
        .notif-meta i {
            flex: none;
            font-size: 11px;
            color: #60a5fa;
        }
        .notif-meta span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li.notif-empty {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 16px !important;
            background: #ffffff !important;
        }
        .notif-empty-icon {
            flex: 0 0 40px;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #eff6ff;
            color: #3b82f6;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .notif-empty-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }
        .notif-empty-text strong {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }
        .notif-empty-text small {
            font-size: 12px;
            line-height: 1.45;
            color: #94a3b8;
        }
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li.notif-foot,
        .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .notif-panel > li.notif-foot:hover {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding: 10px 16px !important;
            background: #fafbfd !important;
        }
        .notif-all-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 0 !important;
            color: #2563eb !important;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none !important;
        }
        .notif-all-link:hover {
            color: #1d4ed8 !important;
        }
        .notif-readall-form {
            margin: 0;
        }
        .notif-readall-btn {
            border: 0;
            background: transparent;
            padding: 0;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .notif-readall-btn:hover {
            color: #2563eb;
        }
        @media only screen and (max-width: 992px) {
            .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown {
                -webkit-perspective: none !important;
                perspective: none !important;
            }
            .header-navbar .navbar-wrapper .navbar-container .nav-right .header-notification.notif-dropdown .show-notification.notif-panel {
                position: fixed !important;
                top: 62px !important;
                right: 12px !important;
                left: auto !important;
                width: 25rem !important;
                max-width: calc(100vw - 24px) !important;
                min-width: 0 !important;
                max-height: calc(100vh - 80px) !important;
            }
        }
    </style>
    @stack('css')
    </head>

  <body>
  <!-- Pre-loader start -->

  <div class="theme-loader">
    <div class="loader-track">
        <div class="preloader-wrapper">
            <div class="spinner-layer spinner-blue">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div>
                <div class="gap-patch">
                    <div class="circle"></div>
                </div>
                <div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
            <div class="spinner-layer spinner-red">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div>
                <div class="gap-patch">
                    <div class="circle"></div>
                </div>
                <div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
          
            <div class="spinner-layer spinner-yellow">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div>
                <div class="gap-patch">
                    <div class="circle"></div>
                </div>
                <div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
          
            <div class="spinner-layer spinner-green">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div>
                <div class="gap-patch">
                    <div class="circle"></div>
                </div>
                <div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Pre-loader end -->
<div id="pcoded" class="pcoded">
    <div class="pcoded-overlay-box"></div>
    <div class="pcoded-container navbar-wrapper">
        <nav class="navbar header-navbar pcoded-header">
            <div class="navbar-wrapper">
                <div class="navbar-logo">
                    <a class="mobile-menu waves-effect waves-light" id="mobile-collapse" href="#!">
                        <i class="ti-menu"></i>
                    </a>
                    <div class="mobile-search waves-effect waves-light">
                        <div class="header-search">
                            <div class="main-search morphsearch-search">
                                <div class="input-group">
                                    <span class="input-group-addon search-close"><i class="ti-close"></i></span>
                                    <input type="text" class="form-control" placeholder="Enter Keyword">
                                    <span class="input-group-addon search-btn"><i class="ti-search"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="#">
                        <img class="img-fluid" src="{{ asset('images/LOGO_SMK.png') }}" alt="Theme-Logo" width="30"/>
                    </a>
                    <a class="mobile-options waves-effect waves-light">
                        <i class="ti-more"></i>
                    </a>
                </div>
              
                <div class="navbar-container container-fluid">
                    <ul class="nav-left">
                        <li>
                            <div class="sidebar_toggle"><a href="javascript:void(0)"><i class="ti-menu"></i></a></div>
                        </li>
                        <li class="header-search">
                            <div class="main-search morphsearch-search">
                                <div class="input-group">
                                    <span class="input-group-addon search-close"><i class="ti-close"></i></span>
                                    <input type="text" class="form-control">
                                    <span class="input-group-addon search-btn"><i class="ti-search"></i></span>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="#!" onclick="javascript:toggleFullScreen()" class="waves-effect waves-light">
                                <i class="ti-fullscreen"></i>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav-right">
                        @if($headerCanViewMessages ?? false)
                        <li class="header-notification notif-dropdown">
                            <a href="#!" class="waves-effect waves-light notif-toggle" title="Pesan Masuk" aria-label="Pesan Masuk">
                                <i class="ti-bell"></i>
                                @if(($headerUnreadCount ?? 0) > 0)
                                    <span class="badge bg-c-red notif-badge">{{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}</span>
                                @endif
                            </a>
                            <ul class="show-notification notif-panel" onclick="event.stopPropagation()">
                                <li class="notif-head">
                                    <div class="notif-head-text">
                                        <h6><i class="ti-bell"></i> Pesan Masuk</h6>
                                        <small>Komentar pembaca berita</small>
                                    </div>
                                    @if(($headerUnreadCount ?? 0) > 0)
                                        <span class="notif-new-pill">{{ $headerUnreadCount }} baru</span>
                                    @endif
                                </li>

                                @forelse(($headerUnreadMessages ?? collect()) as $notif)
                                    @php
                                        $notifNama = trim((string) $notif->nama) ?: 'Pengunjung';
                                        $notifIsi = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $notif->komentar)));
                                        $notifIsi = $notifIsi !== ''
                                            ? html_entity_decode($notifIsi, ENT_QUOTES | ENT_HTML5, 'UTF-8')
                                            : '(Komentar kosong)';
                                        $notifBerita = $notif->berita->title ?? 'Berita tidak ditemukan';
                                    @endphp
                                    <li class="notif-item">
                                        <a href="{{ route('admin.pesan.show', ['id' => $notif->id]) }}" class="notif-link">
                                            <span class="notif-avatar">{{ strtoupper(mb_substr($notifNama, 0, 1)) }}</span>
                                            <span class="notif-body">
                                                <span class="notif-user-row">
                                                    <span class="notif-user">{{ $notifNama }}</span>
                                                    <span class="notif-time">{{ $notif->created_at?->locale('id')->diffForHumans() ?? '-' }}</span>
                                                </span>
                                                <span class="notif-msg">{{ \Illuminate\Support\Str::limit($notifIsi, 85) }}</span>
                                                <span class="notif-meta">
                                                    <i class="fa fa-newspaper-o"></i>
                                                    <span>{{ \Illuminate\Support\Str::limit($notifBerita, 45) }}</span>
                                                </span>
                                            </span>
                                        </a>
                                    </li>
                                @empty
                                    <li class="notif-empty">
                                        <span class="notif-empty-icon"><i class="ti-bell"></i></span>
                                        <span class="notif-empty-text">
                                            <strong>Belum ada pesan baru</strong>
                                            <small>Komentar pembaca yang belum dibaca akan muncul di sini.</small>
                                        </span>
                                    </li>
                                @endforelse

                                <li class="notif-foot">
                                    <a href="{{ route('admin.pesan.index') }}" class="notif-all-link">
                                        Lihat Semua Pesan <i class="ti-arrow-right"></i>
                                    </a>
                                    @if(($headerUnreadCount ?? 0) > 0)
                                        <form action="{{ route('admin.pesan.read-all') }}" method="POST" class="notif-readall-form">
                                            @csrf
                                            <button type="submit" class="notif-readall-btn">
                                                <i class="fa fa-check"></i> Tandai Semua Dibaca
                                            </button>
                                        </form>
                                    @endif
                                </li>
                            </ul>
                        </li>
                        @endif
                        <li class="user-profile header-notification">
                            <a href="#!" class="waves-effect waves-light">
                                <img src="{{ Auth::user()->avatarUrl() }}" class="img-radius" alt="User-Profile-Image">
                                <span>{{ Auth::user()->name }}</span>
                                <i class="ti-angle-down"></i>
                            </a>
                            <ul class="show-notification profile-notification">
                                <li class="waves-effect waves-light">
                                    <a href="{{ route('admin.akun') }}">
                                        <i class="ti-settings"></i> Settings
                                    </a>
                                </li>
                                <li class="waves-effect waves-light">
                                    <a href="{{ route('admin.profil') }}">
                                        <i class="ti-user"></i> Profile
                                    </a>
                                </li>
                                @if(Auth::user()->hasAccess('pesan'))
                                <li class="waves-effect waves-light">
                                    <a href="{{ route('admin.pesan.index') }}">
                                        <i class="ti-email"></i> My Messages
                                        @if(($headerUnreadCount ?? 0) > 0)
                                            <span class="badge badge-danger ml-1">{{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                @endif
                                <li class="waves-effect waves-light">
                                    <a href="{{ route('admin.lock') }}">
                                        <i class="ti-lock"></i> Lock Screen
                                    </a>
                                </li>
                                <li class="waves-effect waves-light">
                                  
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="pcoded-main-container">
            <div class="pcoded-wrapper">
                @php
                    $authUser = Auth::user();
                    $isAdmin = $authUser && $authUser->isAdmin();
                    $isUserJurusan = $authUser && $authUser->isUserJurusan();
                    $menuGroups = \App\Models\Page::menuFor($authUser);
                @endphp
                <nav class="pcoded-navbar">
                    <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                    <div class="pcoded-inner-navbar main-menu">
                        <div class="">
                            <div class="main-menu-header">
                                  <img class="img-80 img-radius" src="{{ Auth::user()->avatarUrl() }}" alt="User-Profile-Image">
                                <div class="user-details">
                                    <span id="more-details">{{ Auth::user()->name}}<i class="fa fa-caret-down"></i></span>
                                    <small style="display:block; font-size:11px; opacity:.85;">{{ Auth::user()->levelLabel() }}</small>
                                </div>
                            </div>
      
                            <div class="main-menu-content">
                                <ul>
                                    <li class="more-details">
                                        <a href="user-profile.html"><i class="ti-user"></i>View Profile</a>
                                        <a href="#!"><i class="ti-settings"></i>Settings</a>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                        document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="pcoded-navigation-label" data-i18n="nav.category.navigation">Data</div>
                        <ul class="pcoded-item pcoded-left-item">
                            <li class="{{ Request::is('admin/home') ? 'active' : '' }}">
                                <a href="{{ url('admin/home') }}" class="waves-effect waves-dark">
                                    <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Dashboard</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                            </li>
                            @if($isUserJurusan)
                            <li class="{{ Request::is('admin/jurusan*') ? 'active' : '' }}">
                                <a href="{{ route('admin.jurusan.index') }}" class="waves-effect waves-dark">
                                    <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i><b>J</b></span>
                                    <span class="pcoded-mtext">Data Jurusan {{ strtoupper($authUser->department()) }}</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                            </li>
                            @endif
                        </ul>

                        {{-- Menu dinamis dari tabel pages (kelola di Manajemen User > Halaman Akses) --}}
                        @foreach($menuGroups as $groupName => $groupPages)
                        <div class="pcoded-navigation-label">{{ $groupName }}</div>
                        <ul class="pcoded-item pcoded-left-item">
                            @foreach($groupPages as $menuPage)
                            <li class="{{ $menuPage->isCurrent(request()) ? 'active' : '' }}">
                                <a href="{{ $menuPage->href() }}" class="waves-effect waves-dark">
                                    <span class="pcoded-micon"><i class="{{ $menuPage->icon ?: 'ti-layers' }}"></i></span>
                                    <span class="pcoded-mtext">{{ $menuPage->label }}</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                        @endforeach
                    </div>
                </nav>
                
                @yield('judul')
                @yield('kontent')
               
            </div>
        </div>
    </div>
</div>
  
    
    <!-- Required Jquery -->
    <script type="text/javascript" src="{{ asset('style/assets/js/jquery/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('style/assets/js/jquery-ui/jquery-ui.min.js') }} "></script>
    <script type="text/javascript" src="{{ asset('style/assets/js/popper.js/popper.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('style/assets/js/bootstrap/js/bootstrap.min.js ') }}"></script>
    <script type="text/javascript" src="{{ asset('style/assets/pages/widget/excanvas.js ') }}"></script>
    <!-- waves js -->
    <script src="{{ asset('style/assets/pages/waves/js/waves.min.js') }}"></script>
    <!-- jquery slimscroll js -->
    <script type="text/javascript" src="{{ asset('style/assets/js/jquery-slimscroll/jquery.slimscroll.js') }} "></script>
    <!-- modernizr js -->
    <script type="text/javascript" src="{{ asset('style/assets/js/modernizr/modernizr.js') }} "></script>
    <!-- slimscroll js -->
    <script type="text/javascript" src="{{ asset('style/assets/js/SmoothScroll.js') }}"></script>
    <script src="{{ asset('style/assets/js/jquery.mCustomScrollbar.concat.min.js') }} "></script>
    <!-- Chart js -->
    <script type="text/javascript" src="{{ asset('style/assets/js/chart.js/Chart.js') }}"></script>
    <!-- amchart js -->
    <script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
    <script src="{{ asset('style/assets/pages/widget/amchart/gauge.js') }}"></script>
    <script src="{{ asset('style/assets/pages/widget/amchart/serial.js') }}"></script>
    <script src="{{ asset('style/assets/pages/widget/amchart/light.js') }}"></script>
    <script src="{{ asset('style/assets/pages/widget/amchart/pie.min.js') }}"></script>
    <script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>
    <!-- menu js -->
    <script src="{{ asset('style/assets/js/pcoded.min.js') }}"></script>
    <script src="{{ asset('style/assets/js/vertical-layout.min.js') }} "></script>
    <!-- custom js -->
    <script type="text/javascript" src="{{ asset('style/assets/pages/dashboard/custom-dashboard.js') }}"></script>
    <script type="text/javascript" src="{{ asset('style/assets/js/script.js ') }}"></script>

    <script src="{{ asset('style/assets/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('style/assets/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('style/assets/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('style/assets/js/bootstrap-datepicker.js ') }}"></script>
    <script type="text/javascript" src="{{ asset('style/assets/js/bootstrap-datepicker.de.js ') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   
    <script src="https://cdn.ckeditor.com/ckeditor5/44.2.1/ckeditor5.umd.js"></script>
    <script>
        $(function () {
            $("#example1").DataTable({
                "responsive": true,
                "autoWidth": false,
            });
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
        </script>

    <script>
        // Sidebar otomatis scroll ke menu yang sedang aktif (posisi di tengah area menu)
        (function ($) {
            function scrollToActiveMenu() {
                var $menu = $('.pcoded-navbar .main-menu');
                var $active = $menu.find('li.active').last();
                if (!$menu.length || !$active.length) return;

                var $content = $menu.find('.mCSB_container');
                var viewH = $menu.find('.mCustomScrollBox').height() || $menu.height();
                if (!$content.length || !viewH) return;

                var top = $active.offset().top - $content.offset().top;
                var target = Math.max(0, top - (viewH / 2) + ($active.outerHeight() / 2));

                if (typeof $menu.mCustomScrollbar === 'function' && $menu.hasClass('mCustomScrollbar')) {
                    $menu.mCustomScrollbar('scrollTo', target, { scrollInertia: 0, timeout: 0 });
                } else {
                    $menu.scrollTop(target);
                }
            }

            $(function () { setTimeout(scrollToActiveMenu, 150); });
            $(window).on('load', function () { setTimeout(scrollToActiveMenu, 250); });
        })(jQuery);
    </script>

<script type="text/javascript">
    $('.date').datepicker({
        format: 'yyyy/mm/dd',
        autoclose:'true'
    });
    </script>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
  (function () {
    var editorEl = document.querySelector('#editor');
    var hiddenEl = document.querySelector('#hidden-content');
    if (editorEl && hiddenEl && window.Quill) {
      var quill = new Quill('#editor', {
        theme: 'snow'
      });

      // Simpan isi ke input saat submit form
      var quillForm = document.querySelector('form');
      if (quillForm) {
        quillForm.onsubmit = function () {
          hiddenEl.value = quill.root.innerHTML;
        };
      }
    }
  })();
</script>



@stack('scripts')

{{-- Modal Konfirmasi Global --}}
<div id="admConfirmModal" class="adm-confirm-backdrop" role="dialog" aria-modal="true" aria-labelledby="admConfirmTitle" aria-hidden="true">
    <div class="adm-confirm-dialog">
        <button type="button" class="adm-confirm-close" data-adm-cancel aria-label="Tutup">&times;</button>
        <div class="adm-confirm-icon">
            <i class="fa fa-trash-o" aria-hidden="true"></i>
        </div>
        <h5 id="admConfirmTitle" class="adm-confirm-title">Konfirmasi Hapus</h5>
        <p id="admConfirmMsg" class="adm-confirm-msg">Yakin ingin menghapus data ini?</p>
        <div id="admConfirmItem" class="adm-confirm-item"></div>
        <p id="admConfirmNote" class="adm-confirm-note">Data yang dihapus tidak dapat dikembalikan.</p>
        <div class="adm-confirm-actions">
            <button type="button" class="adm-confirm-btn adm-confirm-cancel" data-adm-cancel>Batal</button>
            <button type="button" id="admConfirmOk" class="adm-confirm-btn adm-confirm-ok">
                <i class="fa fa-trash"></i> <span id="admConfirmOkText">Ya, Hapus</span>
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        var modal = document.getElementById('admConfirmModal');
        if (!modal) return;

        var titleEl = document.getElementById('admConfirmTitle');
        var msgEl = document.getElementById('admConfirmMsg');
        var itemEl = document.getElementById('admConfirmItem');
        var noteEl = document.getElementById('admConfirmNote');
        var okBtn = document.getElementById('admConfirmOk');
        var okText = document.getElementById('admConfirmOkText');
        var cancelBtn = modal.querySelector('.adm-confirm-cancel');
        var pendingForm = null;

        function openConfirm(form, source) {
            pendingForm = form;
            var msg = source.getAttribute('data-confirm') || form.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
            var title = source.getAttribute('data-confirm-title') || form.getAttribute('data-confirm-title') || 'Konfirmasi Hapus';
            var item = source.getAttribute('data-confirm-item') || form.getAttribute('data-confirm-item') || '';
            var note = source.getAttribute('data-confirm-note') || form.getAttribute('data-confirm-note') || 'Data yang dihapus tidak dapat dikembalikan.';
            var okLabel = source.getAttribute('data-confirm-ok') || form.getAttribute('data-confirm-ok') || 'Ya, Hapus';

            titleEl.textContent = title;
            msgEl.textContent = msg;
            noteEl.textContent = note;
            noteEl.style.display = note ? 'block' : 'none';
            okText.textContent = okLabel;
            okBtn.disabled = false;

            if (item) {
                itemEl.textContent = item;
                itemEl.style.display = 'block';
            } else {
                itemEl.textContent = '';
                itemEl.style.display = 'none';
            }

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            setTimeout(function () { if (cancelBtn) cancelBtn.focus(); }, 30);
        }

        function closeConfirm() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            okBtn.disabled = false;
            pendingForm = null;
        }

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || form.nodeName !== 'FORM') return;
            if (form.dataset.confirmed === '1') return;

            var btn = form.querySelector('[data-confirm]');
            var msg = form.getAttribute('data-confirm') || (btn && btn.getAttribute('data-confirm'));
            if (!msg) return;

            e.preventDefault();
            openConfirm(form, form.hasAttribute('data-confirm') ? form : btn);
        });

        okBtn.addEventListener('click', function () {
            if (!pendingForm) return;
            var form = pendingForm;
            okBtn.disabled = true;
            okText.textContent = 'Menghapus...';
            form.dataset.confirmed = '1';
            form.submit();
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal || e.target.closest('[data-adm-cancel]')) {
                closeConfirm();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeConfirm();
            }
        });
    })();
</script>

</body>

</html>
