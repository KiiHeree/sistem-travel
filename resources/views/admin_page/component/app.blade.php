<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mazer Admin Dashboard</title>

    @livewireStyles
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/admin_assets/assets/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">

    <link rel="stylesheet" href="/admin_assets/assets/vendors/iconly/bold.css">

    <link rel="stylesheet" href="/admin_assets/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="/admin_assets/assets/css/app.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="shortcut icon" href="/admin_assets/assets/images/favicon.svg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    

</head>

<body>
    <div id="app">
        @include('admin_page.component.sidebar')
        <div id="main">
            @include('admin_page.component.header')

            <div class="page-heading">
                <h3>Admin Statistics</h3>
            </div>
            <div class="page-content">
                <section class="row">
                    {{ $slot }}
                </section>
            </div>

            @include('admin_page.component.footer')
        </div>
    </div>
    @livewireScripts
    <script src="/admin_assets/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="/admin_assets/assets/js/bootstrap.bundle.min.js"></script>

    <script src="/admin_assets/assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="/admin_assets/assets/js/pages/dashboard.js"></script>
    <!-- jQuery (wajib) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script src="/admin_assets/assets/js/main.js"></script>
    @stack('js')


</body>

</html>
