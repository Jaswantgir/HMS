<!DOCTYPE html><html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hospital Dashboard — ShifaCore HMS</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'medical-blue': '#2563EB',
        'clinical-teal': '#0D9488',
        'success': '#15803D',
        'on-success': '#FFFFFF',
        'success-container': '#DCFCE7',
        'on-success-container': '#14532D',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'warning-container': '#FEF3C7',
        'on-warning-container': '#78350F',
        'info': '#0369A1',
        'on-info': '#FFFFFF',
        'info-container': '#E0F2FE',
        'on-info-container': '#0C4A6E',
        'light-primary': '#004AC6',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#2563EB',
        'light-on-primary-container': '#FFFFFF',
        'light-primary-tint': '#EFF6FF',
        'light-on-primary-tint': '#1E40AF',
        'light-secondary': '#006A61',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#86F2E4',
        'light-on-secondary-container': '#005049',
        'light-secondary-tint': '#F0FDFA',
        'light-on-secondary-tint': '#115E59',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F8FAFC',
        'light-on-background': '#0F172A',
        'light-surface': '#F8FAFC',
        'light-surface-dim': '#E2E8F0',
        'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F1F5F9',
        'light-surface-container': '#E2E8F0',
        'light-surface-container-high': '#CBD5E1',
        'light-on-surface': '#0F172A',
        'light-on-surface-variant': '#475569',
        'light-outline': '#64748B',
        'light-outline-variant': '#E2E8F0',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '8px',
        'md': '10px',
        'lg': '12px',
        'xl': '16px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '24px',
        'page-margin': '24px',
        'page-margin-mobile': '16px',
      },
      fontFamily: {
        'display': ['"Inter"', 'sans-serif'],
        'headline': ['"Inter"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
    },
  },
};
</script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Source+Code+Pro:wght@500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex bg-light-surface">

    <!-- Fixed Left Sidebar Navigation (Desktop & Laptop) -->
    <aside class="hidden lg:flex w-[260px] shrink-0 bg-light-surface-container-lowest border-r border-light-outline-variant flex-col min-h-screen">
      <!-- Brand Header -->
      <div class="h-16 px-4 border-b border-light-outline-variant flex items-center gap-gutter-sm shrink-0">
        <div class="w-9 h-9 rounded bg-medical-blue text-light-on-primary flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_hospital</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="font-headline text-headline-sm text-light-on-surface leading-tight">ShifaCore HMS</span>
          <span class="text-body-sm text-light-on-surface-variant">Enterprise Clinical Suite</span>
        </div>
      </div>

      <!-- Navigation Groups -->
      <nav aria-label="Main Hospital Navigation" class="flex-1 overflow-y-auto p-3 flex flex-col gap-1">
        <!-- Dashboard (Active) -->
        <div>
          <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2 rounded bg-light-primary-tint text-light-on-primary-tint">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
              <span class="font-label text-label-lg" data-i18n="nav_dashboard">Dashboard</span>
            </span>
          </a>
        </div>

        <!-- Patient Management -->
        <div class="pt-2">
          <button type="button" onclick="toggleNavGroup('nav-patients')" class="w-full flex items-center justify-between px-3 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-120">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">personal_injury</span>
              <span class="font-label text-label-md">Patient Management</span>
            </span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">expand_more</span>
          </button>
          <div id="nav-patients" class="pl-8 pr-2 py-1 flex flex-col gap-0.5">
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">All Patients</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">Register Patient</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">Patient History</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">Medical Records</a>
          </div>
        </div>

        <!-- Appointments -->
        <div>
          <button type="button" onclick="toggleNavGroup('nav-appointments')" class="w-full flex items-center justify-between px-3 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-120">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
              <span class="font-label text-label-md">Appointments</span>
            </span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
          </button>
          <div id="nav-appointments" class="hidden pl-8 pr-2 py-1 flex flex-col gap-0.5">
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Appointment Calendar</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">All Appointments</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Book Appointment</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Doctor Schedules</a>
          </div>
        </div>

        <!-- OPD Management -->
        <div>
          <button type="button" onclick="toggleNavGroup('nav-opd')" class="w-full flex items-center justify-between px-3 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-120">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">stethoscope</span>
              <span class="font-label text-label-md">OPD Management</span>
            </span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
          </button>
          <div id="nav-opd" class="hidden pl-8 pr-2 py-1 flex flex-col gap-0.5">
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">OPD Dashboard</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Patient Queue</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Consultations</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Prescriptions</a>
          </div>
        </div>

        <!-- IPD Management -->
        <div>
          <button type="button" onclick="toggleNavGroup('nav-ipd')" class="w-full flex items-center justify-between px-3 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-120">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">bed</span>
              <span class="font-label text-label-md">IPD Management</span>
            </span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
          </button>
          <div id="nav-ipd" class="hidden pl-8 pr-2 py-1 flex flex-col gap-0.5">
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Admissions</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Inpatients</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Discharge Management</a>
            <a href="#" class="px-2 py-1.5 rounded text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Ward & Bed Management</a>
          </div>
        </div>

        <!-- Emergency -->
        <div>
          <a href="#" class="flex items-center justify-between px-3 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-120">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-[18px] text-light-error" aria-hidden="true">emergency</span>
              <span class="font-label text-label-md">Emergency & Triage</span>
            </span>
            <span class="px-1.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container text-label-sm tabular-nums">{{ $emergencyCasesCount }}</span>
          </a>
        </div>

        <!-- Doctors & Staff -->
        <div>
          <a href="#" class="flex items-center gap-gutter-sm px-3 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-120">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">badge</span>
            <span class="font-label text-label-md">Doctors & Staff</span>
          </a>
        </div>

        <!-- Laboratory -->
        <div>
          <a href="#" class="flex items-center justify-between px-3 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-120">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">biotech</span>
              <span class="font-label text-label-md">Laboratory</span>
            </span>
            <span class="px-1.5 py-0.5 rounded-full bg-warning-container text-on-warning-container text-label-sm tabular-nums">29</span>
          </a>
        </div>

        <!-- Billing & Finance -->
        <div>
          <a href="#" class="flex items-center gap-gutter-sm px-3 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-120">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span>
            <span class="font-label text-label-md">Billing & Finance</span>
          </a>
        </div>
      </nav>

      <!-- Branch Footer Badge -->
      <div class="p-3 border-t border-light-outline-variant bg-light-surface-container-low">
        <div class="flex items-center gap-gutter-sm">
          <span class="w-2 h-2 rounded-full bg-success shrink-0"></span>
          <div class="flex flex-col min-w-0">
            <span class="font-label text-label-sm text-light-on-surface">Gulberg III Main Branch</span>
            <span class="text-body-sm text-light-on-surface-variant">Lahore • {{ date('d M Y') }}</span>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main Content Column -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Sticky Top Navigation Bar -->
      <header class="sticky top-0 z-20 h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-md lg:px-gutter-lg flex items-center justify-between gap-gutter-md">
        <!-- Global Search -->
        <div class="w-full max-w-md">
          <label class="relative flex items-center">
            <span aria-hidden="true" class="absolute left-3 text-light-outline pointer-events-none">
              <span class="material-symbols-outlined text-[18px]">search</span>
            </span>
            <input type="search" placeholder="Search patient name, CNIC, MR#..." class="w-full pl-9 pr-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface text-body-md placeholder:text-light-outline focus:bg-light-surface-container-lowest focus:border-light-primary-container focus:ring-1 focus:ring-light-primary-container">
          </label>
        </div>

        <!-- Right Controls -->
        <div class="flex items-center gap-gutter-sm lg:gap-gutter-md shrink-0">
          <div class="inline-flex items-center rounded border border-light-outline-variant bg-light-surface-container-low p-0.5" role="group" aria-label="Language switcher">
            <button type="button" onclick="setLang('en')" id="btn-lang-en" class="px-2.5 py-1 rounded-sm bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm shadow-sm cursor-pointer">EN</button>
            <button type="button" onclick="setLang('ur')" id="btn-lang-ur" class="px-2.5 py-1 rounded-sm text-light-on-surface-variant hover:text-light-on-surface font-label text-label-sm cursor-pointer">اردو</button>
          </div>

          <div class="relative">
            <button type="button" aria-label="View notifications" class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest text-light-on-surface-variant border border-light-outline-variant hover:bg-light-surface-container-low hover:text-light-on-surface cursor-pointer">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
            </button>
            <span class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-light-error text-light-on-error tabular-nums text-label-sm">5</span>
          </div>

          <div class="hidden sm:flex items-center gap-gutter-sm pl-gutter-sm border-l border-light-outline-variant">
            <div class="w-9 h-9 rounded-full bg-light-primary-tint text-light-on-primary-tint flex items-center justify-center font-label text-label-md shrink-0">
              TM
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-md text-light-on-surface">Dr. Tariq Mehmood</span>
              <span class="text-body-sm text-light-on-surface-variant">Medical Director</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Operational Workspace -->
      <main class="flex-1 p-gutter-md lg:p-gutter-lg flex flex-col gap-section">

        <!-- Page Title & Quick Action Buttons -->
        <section class="flex flex-wrap items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface" data-i18n="page_title">Hospital Operations Dashboard</h1>
            <p class="text-body-md text-light-on-surface-variant">Real-time clinical, occupancy, and revenue overview • Gulberg III Main Hospital</p>
          </div>

          <div class="flex flex-wrap items-center gap-gutter-sm">
            <button type="button" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-primary-container text-light-on-primary-container hover:bg-light-primary transition-colors cursor-pointer">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
              <span class="font-label text-label-lg">Register Patient</span>
            </button>
            <button type="button" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors cursor-pointer">
              <span class="material-symbols-outlined text-[18px] text-clinical-teal" aria-hidden="true">event_available</span>
              <span class="font-label text-label-lg">Book Appointment</span>
            </button>
            <button type="button" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors cursor-pointer">
              <span class="material-symbols-outlined text-[18px] text-medical-blue" aria-hidden="true">hotel</span>
              <span class="font-label text-label-lg">New Admission</span>
            </button>
            <button type="button" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors cursor-pointer">
              <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant" aria-hidden="true">receipt</span>
              <span class="font-label text-label-lg">Create Invoice</span>
            </button>
          </div>
        </section>

        <!-- 8 KPI Summary Cards (Live Database Metrics) -->
        <section aria-label="Key Hospital Metrics" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
          <!-- 1. Total Patients -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <h3 class="font-label text-label-md text-light-on-surface-variant">Total Patients</h3>
                <p class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ number_format($totalPatients) }}</p>
              </div>
              <span class="w-10 h-10 rounded bg-light-primary-tint text-light-on-primary-tint flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">groups</span>
              </span>
            </header>
            <p class="text-body-sm text-success">+4.2% registered this week</p>
          </article>

          <!-- 2. Today's Appointments -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <h3 class="font-label text-label-md text-light-on-surface-variant">Today's Appts</h3>
                <p class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $todaysAppointmentsCount }}</p>
              </div>
              <span class="w-10 h-10 rounded bg-light-secondary-tint text-light-on-secondary-tint flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">calendar_today</span>
              </span>
            </header>
            <p class="text-body-sm text-light-on-surface-variant">Live schedule updated</p>
          </article>

          <!-- 3. Current OPD Patients -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <h3 class="font-label text-label-md text-light-on-surface-variant">Current OPD</h3>
                <p class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $currentOpdCount }}</p>
              </div>
              <span class="w-10 h-10 rounded bg-info-container text-on-info-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">stethoscope</span>
              </span>
            </header>
            <p class="text-body-sm text-light-on-surface-variant">Queue active in consultation</p>
          </article>

          <!-- 4. Total Admissions -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <h3 class="font-label text-label-md text-light-on-surface-variant">Admissions</h3>
                <p class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $currentAdmissionsCount }}</p>
              </div>
              <span class="w-10 h-10 rounded bg-light-primary-tint text-light-on-primary-tint flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_hotel</span>
              </span>
            </header>
            <p class="text-body-sm text-light-on-surface-variant">Active IPD inpatients</p>
          </article>

          <!-- 5. Available Beds -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <h3 class="font-label text-label-md text-light-on-surface-variant">Available Beds</h3>
                <p class="font-headline text-headline-lg text-clinical-teal tabular-nums">{{ $availableBeds }}</p>
              </div>
              <span class="w-10 h-10 rounded bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">bed</span>
              </span>
            </header>
            <p class="text-body-sm text-light-on-surface-variant">{{ $totalBeds }} total ({{ $bedOccupancyRate }}% occ.)</p>
          </article>

          <!-- 6. Today's Revenue -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <h3 class="font-label text-label-md text-light-on-surface-variant">Today's Revenue</h3>
                <p class="font-headline text-headline-md text-light-on-surface tabular-nums whitespace-nowrap">PKR 485,200</p>
              </div>
              <span class="w-10 h-10 rounded bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">payments</span>
              </span>
            </header>
            <p class="text-body-sm text-success">+11.4% vs yesterday</p>
          </article>

          <!-- 7. Pending Lab Tests -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <h3 class="font-label text-label-md text-light-on-surface-variant">Pending Labs</h3>
                <p class="font-headline text-headline-lg text-light-on-surface tabular-nums">29</p>
              </div>
              <span class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">science</span>
              </span>
            </header>
            <p class="text-body-sm text-warning">8 urgent stat samples</p>
          </article>

          <!-- 8. Emergency Cases -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-start justify-between gap-gutter-sm">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <h3 class="font-label text-label-md text-light-on-surface-variant">Emergency Cases</h3>
                <p class="font-headline text-headline-lg text-light-error tabular-nums">{{ $emergencyCasesCount }}</p>
              </div>
              <span class="w-10 h-10 rounded bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">emergency</span>
              </span>
            </header>
            <p class="text-body-sm text-light-error">{{ $criticalEmergencyCount }} Critical (Red Triage)</p>
          </article>
        </section>

        <!-- Charts Row: Patient Registration Trends & Revenue Analytics -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">
          <!-- Patient Registration Trends -->
          <article class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
              <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Patient Registration Trends</h2>
                <p class="text-body-sm text-light-on-surface-variant">New OPD & IPD registrations over the last 7 days</p>
              </div>
              <div class="flex items-center gap-gutter-md">
                <span class="flex items-center gap-1.5 text-body-sm text-light-on-surface-variant">
                  <span class="w-2.5 h-2.5 rounded-full bg-medical-blue"></span>OPD
                </span>
                <span class="flex items-center gap-1.5 text-body-sm text-light-on-surface-variant">
                  <span class="w-2.5 h-2.5 rounded-full bg-clinical-teal"></span>IPD
                </span>
              </div>
            </header>

            <div class="w-full">
              <svg viewBox="0 0 600 180" class="w-full h-44" role="img" aria-label="Patient registration trends line chart">
                <line x1="40" y1="20" x2="580" y2="20" stroke="#E2E8F0" stroke-dasharray="3 3"></line>
                <line x1="40" y1="60" x2="580" y2="60" stroke="#E2E8F0" stroke-dasharray="3 3"></line>
                <line x1="40" y1="100" x2="580" y2="100" stroke="#E2E8F0" stroke-dasharray="3 3"></line>
                <line x1="40" y1="140" x2="580" y2="140" stroke="#CBD5E1"></line>
                <text x="10" y="24" fill="#64748B" font-size="10" font-family="Inter">200</text>
                <text x="10" y="64" fill="#64748B" font-size="10" font-family="Inter">150</text>
                <text x="10" y="104" fill="#64748B" font-size="10" font-family="Inter">100</text>
                <text x="16" y="144" fill="#64748B" font-size="10" font-family="Inter">50</text>

                <!-- OPD Line -->
                <polyline fill="none" stroke="#2563EB" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="55,78 140,62 225,70 310,45 395,52 480,36 565,30"></polyline>
                <!-- IPD Line -->
                <polyline fill="none" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="55,124 140,118 225,121 310,112 395,115 480,108 565,104"></polyline>

                <circle cx="55" cy="78" r="3.5" fill="#2563EB"></circle>
                <circle cx="140" cy="62" r="3.5" fill="#2563EB"></circle>
                <circle cx="225" cy="70" r="3.5" fill="#2563EB"></circle>
                <circle cx="310" cy="45" r="3.5" fill="#2563EB"></circle>
                <circle cx="395" cy="52" r="3.5" fill="#2563EB"></circle>
                <circle cx="480" cy="36" r="3.5" fill="#2563EB"></circle>
                <circle cx="565" cy="30" r="4" fill="#2563EB"></circle>

                <text x="45" y="162" fill="#64748B" font-size="10" font-family="Inter">15 Nov</text>
                <text x="130" y="162" fill="#64748B" font-size="10" font-family="Inter">16 Nov</text>
                <text x="215" y="162" fill="#64748B" font-size="10" font-family="Inter">17 Nov</text>
                <text x="300" y="162" fill="#64748B" font-size="10" font-family="Inter">18 Nov</text>
                <text x="385" y="162" fill="#64748B" font-size="10" font-family="Inter">19 Nov</text>
                <text x="470" y="162" fill="#64748B" font-size="10" font-family="Inter">20 Nov</text>
                <text x="550" y="162" fill="#0F172A" font-weight="600" font-size="10" font-family="Inter">Today</text>
              </svg>
            </div>
          </article>

          <!-- Revenue Analytics (PKR) -->
          <article class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
              <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Revenue Analytics (PKR)</h2>
                <p class="text-body-sm text-light-on-surface-variant">Today's collection by department</p>
              </div>
              <span class="font-label text-label-md text-light-primary tabular-nums whitespace-nowrap">PKR 485,200</span>
            </header>

            <div class="flex flex-col gap-gutter-sm">
              <div class="flex flex-col gap-1">
                <div class="flex justify-between text-body-sm">
                  <span class="text-light-on-surface font-medium">OPD Consultations</span>
                  <span class="text-light-on-surface tabular-nums font-medium">PKR 168,000 (35%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-light-surface-container-low overflow-hidden">
                  <div class="h-full bg-medical-blue rounded-full" style="width: 35%"></div>
                </div>
              </div>
              <div class="flex flex-col gap-1">
                <div class="flex justify-between text-body-sm">
                  <span class="text-light-on-surface font-medium">IPD & Surgeries</span>
                  <span class="text-light-on-surface tabular-nums font-medium">PKR 155,200 (32%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-light-surface-container-low overflow-hidden">
                  <div class="h-full bg-clinical-teal rounded-full" style="width: 32%"></div>
                </div>
              </div>
              <div class="flex flex-col gap-1">
                <div class="flex justify-between text-body-sm">
                  <span class="text-light-on-surface font-medium">Pharmacy Sales</span>
                  <span class="text-light-on-surface tabular-nums font-medium">PKR 98,500 (20%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-light-surface-container-low overflow-hidden">
                  <div class="h-full bg-info rounded-full" style="width: 20%"></div>
                </div>
              </div>
              <div class="flex flex-col gap-1">
                <div class="flex justify-between text-body-sm">
                  <span class="text-light-on-surface font-medium">Laboratory & Radiology</span>
                  <span class="text-light-on-surface tabular-nums font-medium">PKR 63,500 (13%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-light-surface-container-low overflow-hidden">
                  <div class="h-full bg-warning rounded-full" style="width: 13%"></div>
                </div>
              </div>
            </div>
          </article>
        </section>

        <!-- Middle Row: OPD vs IPD, Department Distribution, Bed Occupancy -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-stretch">
          <!-- OPD vs IPD Statistics -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-md">
            <header>
              <h2 class="font-headline text-headline-sm text-light-on-surface">OPD vs IPD Statistics</h2>
              <p class="text-body-sm text-light-on-surface-variant">Active clinical volume today</p>
            </header>
            <div class="flex items-center gap-gutter-lg">
              <svg viewBox="0 0 100 100" class="w-24 h-24 shrink-0" role="img" aria-label="OPD vs IPD ratio">
                <circle cx="50" cy="50" r="38" fill="none" stroke="#E2E8F0" stroke-width="14"></circle>
                <circle cx="50" cy="50" r="38" fill="none" stroke="#2563EB" stroke-width="14" stroke-dasharray="167 239" stroke-dashoffset="0" transform="rotate(-90 50 50)"></circle>
                <circle cx="50" cy="50" r="38" fill="none" stroke="#0D9488" stroke-width="14" stroke-dasharray="72 239" stroke-dashoffset="-167" transform="rotate(-90 50 50)"></circle>
                <text x="50" y="54" text-anchor="middle" fill="#0F172A" font-size="14" font-weight="700" font-family="Inter">432</text>
              </svg>
              <div class="flex flex-col gap-gutter-sm flex-1">
                <div class="flex items-center justify-between">
                  <span class="flex items-center gap-1.5 text-body-sm text-light-on-surface-variant">
                    <span class="w-2.5 h-2.5 rounded-full bg-medical-blue"></span>OPD Visits
                  </span>
                  <span class="font-label text-label-md text-light-on-surface tabular-nums">302 (70%)</span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="flex items-center gap-1.5 text-body-sm text-light-on-surface-variant">
                    <span class="w-2.5 h-2.5 rounded-full bg-clinical-teal"></span>IPD Care
                  </span>
                  <span class="font-label text-label-md text-light-on-surface tabular-nums">130 (30%)</span>
                </div>
              </div>
            </div>
          </article>

          <!-- Department-wise Patient Distribution -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header>
              <h2 class="font-headline text-headline-sm text-light-on-surface">Department Distribution</h2>
              <p class="text-body-sm text-light-on-surface-variant">Top active specialties today</p>
            </header>
            <div class="flex flex-col gap-2">
              <div class="flex items-center justify-between text-body-sm">
                <span class="text-light-on-surface">General Medicine</span>
                <span class="font-label text-label-md tabular-nums">84 patients</span>
              </div>
              <div class="flex items-center justify-between text-body-sm">
                <span class="text-light-on-surface">Cardiology</span>
                <span class="font-label text-label-md tabular-nums">52 patients</span>
              </div>
              <div class="flex items-center justify-between text-body-sm">
                <span class="text-light-on-surface">Gynecology & Obs</span>
                <span class="font-label text-label-md tabular-nums">46 patients</span>
              </div>
              <div class="flex items-center justify-between text-body-sm">
                <span class="text-light-on-surface">Pediatrics</span>
                <span class="font-label text-label-md tabular-nums">38 patients</span>
              </div>
            </div>
          </article>

          <!-- Bed Occupancy Visualization -->
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-center justify-between">
              <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Bed Occupancy</h2>
                <p class="text-body-sm text-light-on-surface-variant">{{ $totalBeds }} total beds across units</p>
              </div>
              <span class="px-2 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-sm tabular-nums">{{ $bedOccupancyRate }}%</span>
            </header>
            <div class="grid grid-cols-2 gap-gutter-sm pt-1">
              <div class="p-2.5 rounded bg-light-surface-container-low border border-light-outline-variant">
                <span class="text-label-sm text-light-on-surface-variant">Occupied</span>
                <p class="font-headline text-headline-sm text-light-primary tabular-nums">{{ $occupiedBeds }}</p>
              </div>
              <div class="p-2.5 rounded bg-success-container">
                <span class="text-label-sm text-on-success-container">Available</span>
                <p class="font-headline text-headline-sm text-on-success-container tabular-nums">{{ $availableBeds }}</p>
              </div>
              <div class="p-2.5 rounded bg-warning-container">
                <span class="text-label-sm text-on-warning-container">Reserved</span>
                <p class="font-headline text-headline-sm text-on-warning-container tabular-nums">{{ $reservedBeds }}</p>
              </div>
              <div class="p-2.5 rounded bg-light-error-container">
                <span class="text-label-sm text-light-on-error-container">Maintenance</span>
                <p class="font-headline text-headline-sm text-light-on-error-container tabular-nums">{{ $maintenanceBeds }}</p>
              </div>
            </div>
          </article>
        </section>

        <!-- Bottom Tables Row: Today's Appointment Schedule & Recent Patient Registrations -->
        <section class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-md">
          <!-- Today's Appointment Schedule (Database Driven) -->
          <article class="xl:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-sm overflow-hidden flex flex-col">
            <header class="px-gutter-md py-3.5 border-b border-light-outline-variant flex items-center justify-between">
              <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Today's Appointment Schedule</h2>
                <p class="text-body-sm text-light-on-surface-variant">Live OPD & specialist queue</p>
              </div>
              <a href="#" class="text-label-md text-light-primary hover:underline whitespace-nowrap">View All</a>
            </header>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                  <tr>
                    <th scope="col" class="px-4 py-2.5 text-light-on-surface-variant"><span class="font-label text-label-md">Token / App#</span></th>
                    <th scope="col" class="px-4 py-2.5 text-light-on-surface-variant"><span class="font-label text-label-md">Patient</span></th>
                    <th scope="col" class="px-4 py-2.5 text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md">Doctor & Dept</span></th>
                    <th scope="col" class="px-4 py-2.5 text-light-on-surface-variant"><span class="font-label text-label-md">Time</span></th>
                    <th scope="col" class="px-4 py-2.5 text-light-on-surface-variant"><span class="font-label text-label-md">Status</span></th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                  @forelse($todaysAppointmentsList as $app)
                  <tr class="hover:bg-light-surface-container-low">
                    <td class="px-4 py-3 whitespace-nowrap"><span class="font-mono text-mono-sm text-light-primary">{{ $app->appointment_number }}</span></td>
                    <td class="px-4 py-3 whitespace-nowrap"><span class="text-body-md text-light-on-surface">{{ $app->patient->first_name }} {{ $app->patient->last_name }}</span></td>
                    <td class="px-4 py-3"><span class="text-body-sm text-light-on-surface-variant">Dr. {{ $app->doctor->user->name ?? 'N/A' }} • {{ $app->department->name ?? 'General' }}</span></td>
                    <td class="px-4 py-3 whitespace-nowrap"><span class="text-body-sm text-light-on-surface tabular-nums">{{ date('h:i A', strtotime($app->appointment_time)) }}</span></td>
                    <td class="px-4 py-3 whitespace-nowrap">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-info shrink-0"></span>
                        <span class="font-label text-label-sm whitespace-nowrap">{{ $app->status }}</span>
                      </span>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-body-sm text-light-on-surface-variant">No appointments scheduled for today.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </article>

          <!-- Recent Patient Registrations (Database Driven) -->
          <article class="xl:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-sm overflow-hidden flex flex-col">
            <header class="px-gutter-md py-3.5 border-b border-light-outline-variant flex items-center justify-between">
              <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Recent Registrations</h2>
                <p class="text-body-sm text-light-on-surface-variant">Latest CNIC-verified entries & MR records</p>
              </div>
              <a href="#" class="text-label-md text-light-primary hover:underline whitespace-nowrap">View All</a>
            </header>
            <div class="divide-y divide-light-outline-variant">
              @foreach($recentPatients as $patient)
              <div class="px-gutter-md py-3 flex items-center justify-between gap-gutter-sm">
                <div class="flex flex-col">
                  <span class="text-body-md text-light-on-surface">{{ $patient->first_name }} {{ $patient->last_name }} ({{ $patient->blood_group ?? 'N/A' }})</span>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $patient->mr_number }} • {{ $patient->phone }}</span>
                </div>
                <div class="text-right shrink-0">
                  <span class="font-label text-label-md text-light-primary tabular-nums">{{ $patient->gender }}</span>
                  <p class="text-body-sm text-success">Verified</p>
                </div>
              </div>
              @endforeach
            </div>
          </article>
        </section>

      </main>
    </div>
  </div>

  <script>
    function toggleNavGroup(id) {
      const el = document.getElementById(id);
      if (el) el.classList.toggle('hidden');
    }
    function setLang(lang) {
      const enBtn = document.getElementById('btn-lang-en');
      const urBtn = document.getElementById('btn-lang-ur');
      const titleEl = document.querySelector('[data-i18n="page_title"]');
      if (lang === 'ur') {
        document.documentElement.setAttribute('dir', 'rtl');
        urBtn.classList.add('bg-light-surface-container-lowest', 'text-light-on-surface', 'shadow-sm');
        enBtn.classList.remove('bg-light-surface-container-lowest', 'text-light-on-surface', 'shadow-sm');
        if (titleEl) titleEl.textContent = 'ہسپتال آپریشنز ڈیش بورڈ';
      } else {
        document.documentElement.setAttribute('dir', 'ltr');
        enBtn.classList.add('bg-light-surface-container-lowest', 'text-light-on-surface', 'shadow-sm');
        urBtn.classList.remove('bg-light-surface-container-lowest', 'text-light-on-surface', 'shadow-sm');
        if (titleEl) titleEl.textContent = 'Hospital Operations Dashboard';
      }
    }
  </script>
</body>
</html>
