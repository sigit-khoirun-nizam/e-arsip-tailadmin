<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} | E-Arsip KKUSB</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    {{-- <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}

    <!-- Theme Store -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' :
                        'light';
                    this.theme = savedTheme || systemTheme;
                    this.updateTheme();
                },
                theme: 'light',
                toggle() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.updateTheme();
                },
                updateTheme() {
                    const html = document.documentElement;
                    const body = document.body;
                    if (this.theme === 'dark') {
                        html.classList.add('dark');
                        body.classList.add('dark', 'bg-gray-900');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-gray-900');
                    }
                }
            });

            Alpine.store('sidebar', {
                // Initialize based on screen size
                isExpanded: window.innerWidth >= 1280, // true for desktop, false for mobile
                isMobileOpen: false,
                isHovered: false,

                toggleExpanded() {
                    this.isExpanded = !this.isExpanded;
                    // When toggling desktop sidebar, ensure mobile menu is closed
                    this.isMobileOpen = false;
                },

                toggleMobileOpen() {
                    this.isMobileOpen = !this.isMobileOpen;
                    // Don't modify isExpanded when toggling mobile menu
                },

                setMobileOpen(val) {
                    this.isMobileOpen = val;
                },

                setHovered(val) {
                    // Only allow hover effects on desktop when sidebar is collapsed
                    if (window.innerWidth >= 1280 && !this.isExpanded) {
                        this.isHovered = val;
                    }
                }
            });
        });
    </script>

    <!-- Apply dark mode immediately to prevent flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark', 'bg-gray-900');
            } else {
                document.documentElement.classList.remove('dark');
                document.body.classList.remove('dark', 'bg-gray-900');
            }
        })();
    </script>
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Global Select2 TailAdmin Styling */
        .select2-container {
            width: 100% !important;
            display: block;
        }
        
        .select2-container--default .select2-selection--single {
            background-color: transparent !important;
            border: 1px solid #d1d5db !important; /* border-gray-300 */
            border-radius: 0.5rem !important; /* rounded-lg */
            height: 2.75rem !important; /* h-11 */
            font-size: 0.875rem !important; /* text-sm */
            display: flex;
            align-items: center;
            outline: none !important;
            transition: all 0.2s ease;
        }
        
        .dark .select2-container--default .select2-selection--single {
            border-color: #374151 !important; /* border-gray-700 */
            background-color: #111827 !important; /* dark:bg-gray-900 */
        }
        
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #465fff !important; /* brand-500 */
            box-shadow: 0 0 0 3px rgba(70, 95, 255, 0.1) !important;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1f2937 !important; /* text-gray-800 */
            padding-left: 1rem !important;
            padding-right: 2.75rem !important;
        }
        
        .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: rgba(255, 255, 255, 0.9) !important; /* text-white/90 */
        }
        
        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #9ca3af !important; /* gray-400 */
        }
        
        .dark .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: rgba(255, 255, 255, 0.3) !important; /* white/30 */
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 2.75rem !important;
            right: 12px !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #6b7280 transparent transparent transparent !important; /* gray-500 */
            border-width: 5px 4px 0 4px !important;
        }
        
        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #6b7280 transparent !important;
            border-width: 0 4px 5px 4px !important;
        }
        
        /* Dropdown Options */
        .select2-dropdown {
            background-color: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 0.5rem !important;
            font-size: 0.875rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
            z-index: 99999 !important;
            overflow: hidden;
            margin-top: 4px !important;
        }
        
        .dark .select2-dropdown {
            background-color: #1e293b !important; /* slate-800 */
            border-color: #334155 !important; /* slate-700 */
        }
        
        .select2-container--default .select2-search--dropdown {
            padding: 8px !important;
        }
        
        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #d1d5db !important;
            border-radius: 0.375rem !important;
            padding: 6px 10px !important;
            outline: none !important;
            font-size: 0.875rem !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        
        .dark .select2-container--default .select2-search--dropdown .select2-search__field {
            border-color: #374151 !important;
            background-color: #0f172a !important; /* slate-900 */
            color: #ffffff !important;
        }
        
        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #465fff !important;
        }
        
        .select2-results__options {
            max-height: 250px !important;
            padding: 4px !important;
        }
        
        .select2-results__option {
            padding: 8px 12px !important;
            border-radius: 0.375rem !important;
            margin-bottom: 2px !important;
            transition: background 0.15s ease;
            color: #1f2937 !important;
        }
        
        .dark .select2-results__option {
            color: #cbd5e1 !important;
        }
        
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: rgba(70, 95, 255, 0.1) !important;
            color: #465fff !important;
            font-weight: 600 !important;
        }
        
        .dark .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: rgba(70, 95, 255, 0.2) !important;
            color: #8295ff !important;
            font-weight: 600 !important;
        }
        
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #465fff !important;
            color: #ffffff !important;
        }
    </style>
</head>

<body
    x-data="{ 'loaded': true}"
    x-init="$store.sidebar.isExpanded = window.innerWidth >= 1280;
    const checkMobile = () => {
        if (window.innerWidth < 1280) {
            $store.sidebar.setMobileOpen(false);
            $store.sidebar.isExpanded = false;
        } else {
            $store.sidebar.isMobileOpen = false;
            $store.sidebar.isExpanded = true;
        }
    };
    window.addEventListener('resize', checkMobile);">

    {{-- preloader --}}
    <x-common.preloader/>
    {{-- preloader end --}}

    <div class="min-h-screen xl:flex">
        @include('layouts.backdrop')
        @include('layouts.sidebar')

        <div class="flex-1 transition-all duration-300 ease-in-out"
            :class="{
                'xl:ml-[290px]': $store.sidebar.isExpanded || $store.sidebar.isHovered,
                'xl:ml-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
                'ml-0': $store.sidebar.isMobileOpen
            }">
            <!-- app header start -->
            @include('layouts.app-header')
            <!-- app header end -->
            <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
                @yield('content')
            </div>
        </div>

    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success') || session('swal_success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{{ session('success') ?? session('swal_success') }}",
                    icon: 'success',
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'OK'
                });
            @endif
            @if(session('error') || session('swal_error'))
                Swal.fire({
                    title: 'Gagal!',
                    text: "{{ session('error') ?? session('swal_error') }}",
                    icon: 'error',
                    confirmButtonColor: '#e11d48',
                    confirmButtonText: 'Mengerti'
                });
            @endif

            // Upgrade all standard confirm forms to beautiful SweetAlert2 prompts
            document.querySelectorAll('form[onsubmit*="confirm("]').forEach(form => {
                const onsubmitAttr = form.getAttribute('onsubmit');
                let message = 'Apakah Anda yakin ingin melakukan tindakan ini?';
                
                const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
                if (match && match[1]) {
                    message = match[1];
                }
                
                // Remove the inline onsubmit to prevent default alert
                form.removeAttribute('onsubmit');
                
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const isEnglish = message.toLowerCase().includes('delete') || message.toLowerCase().includes('sure');
                    const title = isEnglish ? 'Are you sure?' : 'Konfirmasi Hapus';
                    const confirmText = isEnglish ? 'Yes, Delete!' : 'Ya, Hapus!';
                    const cancelText = isEnglish ? 'Cancel' : 'Batal';
                    
                    Swal.fire({
                        title: title,
                        text: message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: confirmText,
                        cancelButtonText: cancelText
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
    <!-- jQuery and Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Function to initialize select2 on any elements with class .select2-searchable
            window.initSelect2 = function() {
                $('.select2-searchable').each(function() {
                    const $el = $(this);
                    if (!$el.hasClass('select2-hidden-accessible')) {
                        $el.select2({
                            width: '100%',
                            placeholder: $el.find('option[value=""]').text() || '-- Pilih --',
                            allowClear: !$el.prop('required')
                        });
                    }
                });
            };

            // Initial call
            window.initSelect2();

            // Auto-focus on select2 search field when opened
            $(document).on('select2:open', () => {
                document.querySelector('.select2-search__field').focus();
            });
        });
    </script>
</body>

@stack('scripts')

</html>
