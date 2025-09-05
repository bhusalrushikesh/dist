<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Car Rental System - Manage Cars, Customers and Bookings">
  <meta name="keywords" content="Car, Rental, Booking, System">
  <title>Car Rental System</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

  <!-- AdminLTE 4 (lightweight theme) -->
  <link href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Source Sans Pro', sans-serif;
    }
    .table thead th {
      background-color: #c5c5c5;
    }
  </style>
</head>
<body class="hold-transition layout-fixed sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Home</a>
      </li>
    </ul>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" data-bs-toggle="dropdown" href="#">
          <img src="dist/img/avatar5.png" alt="User Avatar" class="img-size-32 img-circle me-2">
          Agency Name
        </a>
        <div class="dropdown-menu dropdown-menu-end">
          <div class="dropdown-item text-center">
            <img src="dist/img/avatar5.png" class="img-circle mb-2" width="80" alt="User avatar">
            <p>Agency Name<br><small>Member since Nov 2022</small></p>
          </div>
          <div class="dropdown-divider"></div>
          <a href="index.php" class="dropdown-item dropdown-footer btn btn-danger">
            <i class="fa fa-sign-out-alt"></i> Log Out
          </a>
        </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="carreview.php" class="brand-link">
      <i class="fa fa-cab"></i>
      <span class="brand-text fw-bold">CarRental</span>
    </a>

    <div class="sidebar">
      <div class="user-panel d-flex mt-3 pb-3 mb-3 border-bottom">
        <div class="image">
          <img src="dist/img/avatar5.png" class="img-circle elevation-2" alt="User Avatar">
        </div>
        <div class="info">
          <a href="#" class="d-block">Agency Name</a>
        </div>
      </div>

      <nav>
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
          <li class="nav-header">Navigation</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="fa fa-laptop nav-icon"></i>
              <p>Encoding<i class="fas fa-angle-left right"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i> Car</a></li>
              <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i> Customer</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link"><i class="fa fa-cab nav-icon"></i><p>Rental</p></a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>
  <!-- /.sidebar -->

  <!-- Content Wrapper -->
  <div class="content-wrapper p-3">
    <section class="content-header text-center mb-3">
      <h1><i class="fa fa-keyboard"></i> Car Rental Service</h1>
    </section>

    <section class="content">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3><i class="fa fa-car"></i> Recently Booked Cars</h3>
          <a href="addCar.php" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Add Car
          </a>
        </div>
        <div class="card-body">
          <table id="carTable" class="table table-striped table-bordered nowrap" style="width:100%">
            <thead>
              <tr>
                <th>Name</th>
                <th>Model</th>
                <th>Capacity</th>
                <th>Plate Number</th>
                <th>Rate</th>
                <th>Customer</th>
                <th>Contact</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Tata</td>
                <td>Safari</td>
                <td>7 Seater</td>
                <td>MH14DC1111</td>
                <td><span class="badge bg-info">500</span></td>
                <td>Jericho</td>
                <td>899-999-8888</td>
                <td><span class="badge bg-success">Confirmed</span></td>
              </tr>
              <tr>
                <td>Mahindra</td>
                <td>Thar</td>
                <td>5 Seater</td>
                <td>MH14FF0987</td>
                <td><span class="badge bg-info">300</span></td>
                <td>Rorito</td>
                <td>899-000-8888</td>
                <td><span class="badge bg-warning">Pending</span></td>
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <th>Name</th>
                <th>Model</th>
                <th>Capacity</th>
                <th>Plate Number</th>
                <th>Rate</th>
                <th>Customer</th>
                <th>Contact</th>
                <th>Status</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </section>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
  $(document).ready(function() {
    $('#carTable').DataTable({
      responsive: true,
      dom: 'Bfrtip',
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
  });
</script>
</body>
</html>
