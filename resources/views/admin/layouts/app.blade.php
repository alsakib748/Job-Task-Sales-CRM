<!doctype html>
<html lang="en">
<!--begin::Head-->
@include('admin.layouts.header_links')
<!--end::Head-->
<!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!--begin::Header-->
        @include('admin.layouts.header')
        <!--end::Header-->
        <!--begin::Sidebar-->
        @include('admin.layouts.sidebar')
        <!--end::Sidebar-->
        <!--begin::App Main-->
        @yield('content')
        <!--end::App Main-->
        <!--begin::Footer-->
        @include('admin.layouts.footer')
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

    @php
        $toastMessages = collect([
            ['type' => 'success', 'title' => 'Success', 'message' => session('success')],
            ['type' => 'danger', 'title' => 'Error', 'message' => session('error')],
            ['type' => 'warning', 'title' => 'Warning', 'message' => session('warning')],
            ['type' => 'info', 'title' => 'Info', 'message' => session('info')],
        ])->filter(fn($toast) => filled($toast['message']))->values();
    @endphp

    @if ($toastMessages->isNotEmpty())
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080;">
            @foreach ($toastMessages as $toast)
                <div class="toast align-items-center text-bg-{{ $toast['type'] }} border-0 mb-2" role="status"
                    aria-live="polite" aria-atomic="true" data-bs-delay="3500">
                    <div class="d-flex">
                        <div class="toast-body">
                            <strong class="me-2">{{ $toast['title'] }}</strong>
                            {{ $toast['message'] }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                            aria-label="Close"></button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Footer Links -->
    @include('admin.layouts.footer_links')

    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

            // Disable OverlayScrollbars on mobile devices to prevent touch interference
            const isMobile = window.innerWidth <= 992;

            if (
                sidebarWrapper &&
                OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
                !isMobile
            ) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    <!--end::OverlayScrollbars Configure--><!--begin::Color Mode Toggle (#6010)-->
    <script>
        (() => {
            'use strict';

            const STORAGE_KEY = 'lte-theme';

            const getStoredTheme = () => localStorage.getItem(STORAGE_KEY);
            const setStoredTheme = (theme) => localStorage.setItem(STORAGE_KEY, theme);

            const prefersDark = () => globalThis.matchMedia('(prefers-color-scheme: dark)').matches;

            const getPreferredTheme = () => {
                const stored = getStoredTheme();
                if (stored) return stored;
                return prefersDark() ? 'dark' : 'light';
            };

            const setTheme = (theme) => {
                const resolved = theme === 'auto' ? (prefersDark() ? 'dark' : 'light') : theme;
                document.documentElement.setAttribute('data-bs-theme', resolved);
            };

            setTheme(getPreferredTheme());

            const showActiveTheme = (theme) => {
                // Highlight the active dropdown option
                document.querySelectorAll('[data-bs-theme-value]').forEach((el) => {
                    el.classList.remove('active');
                    el.setAttribute('aria-pressed', 'false');
                    const check = el.querySelector('.bi-check-lg');
                    if (check) check.classList.add('d-none');
                });
                const active = document.querySelector(`[data-bs-theme-value="${theme}"]`);
                if (active) {
                    active.classList.add('active');
                    active.setAttribute('aria-pressed', 'true');
                    const check = active.querySelector('.bi-check-lg');
                    if (check) check.classList.remove('d-none');
                }
                // Sync the topbar trigger icon
                document.querySelectorAll('[data-lte-theme-icon]').forEach((icon) => {
                    icon.classList.toggle('d-none', icon.dataset.lteThemeIcon !== theme);
                });
            };

            globalThis.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                const stored = getStoredTheme();
                if (!stored || stored === 'auto') setTheme(getPreferredTheme());
            });

            document.addEventListener('DOMContentLoaded', () => {
                showActiveTheme(getPreferredTheme());
                document.querySelectorAll('[data-bs-theme-value]').forEach((toggle) => {
                    toggle.addEventListener('click', () => {
                        const theme = toggle.getAttribute('data-bs-theme-value');
                        setStoredTheme(theme);
                        setTheme(theme);
                        showActiveTheme(theme);
                    });
                });
            });
        })();
    </script>
    <!--end::Color Mode Toggle-->

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.4.0/dist/js/tabulator.min.js"
        crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.toast').forEach((toastEl) => {
                const toast = bootstrap.Toast.getOrCreateInstance(toastEl);
                toast.show();
            });
        });
    </script>
    {{--
    <script>
        const statusBadge = (cell) => {
            const value = cell.getValue();
            const map = { Active: 'success', Invited: 'info', Suspended: 'secondary' };
            const color = map[value] || 'secondary';
            return `<span class="badge text-bg-${color}">${value}</span>`;
        };

        document.addEventListener('DOMContentLoaded', () => {
            const data = [
                {
                    id: 1,
                    name: 'Olivia Bennett',
                    email: 'olivia@example.com',
                    role: 'Admin',
                    status: 'Active',
                    joined: '2024-03-12',
                },
                {
                    id: 2,
                    name: 'Liam Carter',
                    email: 'liam@example.com',
                    role: 'Editor',
                    status: 'Active',
                    joined: '2024-04-08',
                },
                {
                    id: 3,
                    name: 'Emma Dawson',
                    email: 'emma@example.com',
                    role: 'Viewer',
                    status: 'Invited',
                    joined: '2024-06-21',
                },
                {
                    id: 4,
                    name: 'Noah Evans',
                    email: 'noah@example.com',
                    role: 'Editor',
                    status: 'Suspended',
                    joined: '2024-07-15',
                },
                {
                    id: 5,
                    name: 'Ava Foster',
                    email: 'ava@example.com',
                    role: 'Admin',
                    status: 'Active',
                    joined: '2024-08-30',
                },
                {
                    id: 6,
                    name: 'Ethan Grant',
                    email: 'ethan@example.com',
                    role: 'Viewer',
                    status: 'Active',
                    joined: '2024-09-14',
                },
                {
                    id: 7,
                    name: 'Sophia Hayes',
                    email: 'sophia@example.com',
                    role: 'Editor',
                    status: 'Active',
                    joined: '2024-10-02',
                },
                {
                    id: 8,
                    name: 'Mason Ingram',
                    email: 'mason@example.com',
                    role: 'Viewer',
                    status: 'Invited',
                    joined: '2024-11-19',
                },
                {
                    id: 9,
                    name: 'Isabella Jones',
                    email: 'isabella@example.com',
                    role: 'Admin',
                    status: 'Active',
                    joined: '2025-01-05',
                },
                {
                    id: 10,
                    name: 'Lucas Klein',
                    email: 'lucas@example.com',
                    role: 'Viewer',
                    status: 'Suspended',
                    joined: '2025-02-18',
                },
                {
                    id: 11,
                    name: 'Mia Lopez',
                    email: 'mia@example.com',
                    role: 'Editor',
                    status: 'Active',
                    joined: '2025-03-22',
                },
                {
                    id: 12,
                    name: 'Logan Moore',
                    email: 'logan@example.com',
                    role: 'Viewer',
                    status: 'Active',
                    joined: '2025-04-09',
                },
                {
                    id: 13,
                    name: 'Charlotte Nelson',
                    email: 'charlotte@example.com',
                    role: 'Admin',
                    status: 'Active',
                    joined: '2025-04-27',
                },
                {
                    id: 14,
                    name: 'Henry Owens',
                    email: 'henry@example.com',
                    role: 'Editor',
                    status: 'Invited',
                    joined: '2025-05-11',
                },
                {
                    id: 15,
                    name: 'Amelia Price',
                    email: 'amelia@example.com',
                    role: 'Viewer',
                    status: 'Active',
                    joined: '2025-05-17',
                },
            ];

            const table = new Tabulator('#users-table', {
                data: data,
                layout: 'fitColumns',
                pagination: true,
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [
                    { title: '#', field: 'id', width: 60, headerSort: true },
                    { title: 'Name', field: 'name', headerFilter: 'input' },
                    { title: 'Email', field: 'email', headerFilter: 'input' },
                    {
                        title: 'Role',
                        field: 'role',
                        headerFilter: 'list',
                        headerFilterParams: { values: ['', 'Admin', 'Editor', 'Viewer'] },
                        width: 120,
                    },
                    {
                        title: 'Status',
                        field: 'status',
                        formatter: statusBadge,
                        headerFilter: 'list',
                        headerFilterParams: { values: ['', 'Active', 'Invited', 'Suspended'] },
                        width: 130,
                        hozAlign: 'center',
                    },
                    { title: 'Joined', field: 'joined', sorter: 'date', width: 130 },
                ],
            });

            document.getElementById('table-filter').addEventListener('input', (e) => {
                const value = e.target.value;
                if (value) {
                    table.setFilter([
                        [
                            { field: 'name', type: 'like', value: value },
                            { field: 'email', type: 'like', value: value },
                        ],
                    ]);
                } else {
                    table.clearFilter();
                }
            });

            document
                .getElementById('export-csv')
                .addEventListener('click', () => table.download('csv', 'users.csv'));
            document
                .getElementById('export-json')
                .addEventListener('click', () => table.download('json', 'users.json'));
            document
                .getElementById('print-table')
                .addEventListener('click', () => table.print(false, true));
        });
    </script> --}}

    <!-- OPTIONAL SCRIPTS -->

    <!-- sortablejs -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js" crossorigin="anonymous"></script>

    <!-- sortablejs -->
    <script>
        new Sortable(document.querySelector('.connectedSortable'), {
            group: 'shared',
            handle: '.card-header',
        });

        const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
        cardHeaders.forEach((cardHeader) => {
            cardHeader.style.cursor = 'move';
        });
    </script>

    <!-- apexcharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
        integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>

    <!-- ChartJS -->
    <script>
        // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
        // IT'S ALL JUST JUNK FOR DEMO
        // ++++++++++++++++++++++++++++++++++++++++++

        const sales_chart_options = {
            series: [
                {
                    name: 'Digital Goods',
                    data: [28, 48, 40, 19, 86, 27, 90],
                },
                {
                    name: 'Electronics',
                    data: [65, 59, 80, 81, 56, 55, 40],
                },
            ],
            chart: {
                height: 300,
                type: 'area',
                toolbar: {
                    show: false,
                },
            },
            legend: {
                show: false,
            },
            colors: ['#0d6efd', '#20c997'],
            dataLabels: {
                enabled: false,
            },
            stroke: {
                curve: 'smooth',
            },
            xaxis: {
                type: 'datetime',
                categories: [
                    '2023-01-01',
                    '2023-02-01',
                    '2023-03-01',
                    '2023-04-01',
                    '2023-05-01',
                    '2023-06-01',
                    '2023-07-01',
                ],
            },
            tooltip: {
                x: {
                    format: 'MMMM yyyy',
                },
            },
        };

        const sales_chart = new ApexCharts(
            document.querySelector('#revenue-chart'),
            sales_chart_options,
        );
        sales_chart.render();
    </script>

    <!-- jsvectormap -->
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
        integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
        integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>

    <!-- jsvectormap -->
    <script>
        // World map by jsVectorMap
        new jsVectorMap({
            selector: '#world-map',
            map: 'world',
        });

        // Sparkline charts
        const option_sparkline1 = {
            series: [
                {
                    data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021],
                },
            ],
            chart: {
                type: 'area',
                height: 50,
                sparkline: {
                    enabled: true,
                },
            },
            stroke: {
                curve: 'straight',
            },
            fill: {
                opacity: 0.3,
            },
            yaxis: {
                min: 0,
            },
            colors: ['#DCE6EC'],
        };

        const sparkline1 = new ApexCharts(document.querySelector('#sparkline-1'), option_sparkline1);
        sparkline1.render();

        const option_sparkline2 = {
            series: [
                {
                    data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],
                },
            ],
            chart: {
                type: 'area',
                height: 50,
                sparkline: {
                    enabled: true,
                },
            },
            stroke: {
                curve: 'straight',
            },
            fill: {
                opacity: 0.3,
            },
            yaxis: {
                min: 0,
            },
            colors: ['#DCE6EC'],
        };

        const sparkline2 = new ApexCharts(document.querySelector('#sparkline-2'), option_sparkline2);
        sparkline2.render();

        const option_sparkline3 = {
            series: [
                {
                    data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],
                },
            ],
            chart: {
                type: 'area',
                height: 50,
                sparkline: {
                    enabled: true,
                },
            },
            stroke: {
                curve: 'straight',
            },
            fill: {
                opacity: 0.3,
            },
            yaxis: {
                min: 0,
            },
            colors: ['#DCE6EC'],
        };

        const sparkline3 = new ApexCharts(document.querySelector('#sparkline-3'), option_sparkline3);
        sparkline3.render();
    </script>
    <!--end::Script-->

    @stack('scripts')

</body>
<!--end::Body-->

</html>