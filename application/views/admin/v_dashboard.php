<?php
$id_admin = $this->session->userdata('idadmin');
$q = $this->db->query("SELECT * FROM tbl_pengguna WHERE pengguna_id='$id_admin'");
$c = $q->row_array();
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $titles; ?> </title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="shorcut icon" type="text/css" href="<?php echo base_url(); ?>template/images/icon/logo-1.ico">
  <!-- Bootstrap 3.3.5 -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>template/bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>template/plugins/datatables/dataTables.bootstrap.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>template/dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>template/dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>template/plugins/toast/jquery.toast.min.css" />
  <style>
    .table td {
      font-size: 14px;
    }

    .tb1 {
      width: 10px;
      text-align: center;
    }

    .tb2 {
      width: 50px;
      text-align: center;
    }

    .tb3 {
      width: 120px;
      text-align: center;
    }

    .tb4 {
      width: 150px;
      text-align: center;
    }

    .tb6 {
      width: 200px;
      text-align: center;
    }

    .barang_img {
      width: 120px;
      height: auto;
      margin: auto;
    }
  </style>
  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <header class="main-header">
      <!-- Logo -->
      <a href="<?php echo base_url(); ?>admin/dashboard" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><img src="<?php echo base_url(); ?>template/images/icon/logo-potrait.png" style="width: 100%;height: auto;"></span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><img src="<?php echo base_url(); ?>template/images/icon/logo-landscape.png" style="width: 100%;height: auto;"></span>
      </a>
      <!-- Header Navbar: style can be found in header.less -->
      <nav class="navbar navbar-static-top" role="navigation">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
          <span class="sr-only">Toggle navigation</span>
        </a>
        <!-- Navbar Right Menu -->
        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <!-- User Account: style can be found in dropdown.less -->
            <li class="dropdown user user-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <img src="<?php echo base_url() . 'template/images/' . $c['pengguna_photo']; ?>" class="user-image" alt="User Image">
                <span class="hidden-xs"><?php echo $c['pengguna_nama']; ?></span>
              </a>
              <ul class="dropdown-menu">
                <!-- User image -->
                <li class="user-header">
                  <img src="<?php echo base_url() . 'template/images/' . $c['pengguna_photo']; ?>" class="img-circle" alt="User Image">
                  <p>
                    <?php echo $c['pengguna_nama']; ?>
                    <small><?php if ($c['pengguna_level'] == '1'): ?>
                        Administrator
                      <?php else: ?>
                        Author
                      <?php endif; ?></small>
                  </p>
                </li>
                <!-- Menu Footer-->
                <li class="user-footer">
                  <div class="pull-left">
                    <a href="<?php echo base_url(); ?>admin/pengguna/profile/<?php echo $c['pengguna_id']; ?>" class="btn btn-default btn-flat">Profile</a>
                  </div>
                  <div class="pull-right">
                    <a href="<?php echo base_url() . 'administrator/logout' ?>" class="btn btn-default btn-flat">Sign out</a>
                  </div>
                </li>
              </ul>
            </li>
            <!-- Control Sidebar Toggle Button -->
          </ul>
        </div>
      </nav>
    </header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">
      <!-- sidebar: style can be found in sidebar.less -->
      <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
          <div class="pull-left image">
            <img src="<?php echo base_url() . 'template/images/' . $c['pengguna_photo']; ?>" class="img-circle" alt="User Image">
          </div>
          <div class="pull-left info">
            <p><?php echo $c['pengguna_nama']; ?></p>
            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
          </div>
        </div>
        <!-- search form -->
        <form action="#" method="get" class="sidebar-form">
          <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search...">
            <span class="input-group-btn">
              <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i></button>
            </span>
          </div>
        </form>
        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu">
          <li class="header">MAIN NAVIGATION</li>
          <li class="active">
            <a href="<?php echo base_url(); ?>admin/dashboard"><i class="fa fa-dashboard"></i> <span>Dashboard</span> </a>
          </li>
          <li class="header">Manejemen Barang</li>

          <li class="treeview">
            <a href="#">
              <i class="fa fa-folder"></i>
              <span>Data Master</span>
              <i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url(); ?>admin/data_master/barang"><i class="fa fa-cube"></i> Data barang</a></li>
              <li><a href="<?php echo base_url(); ?>admin/data_master/kategori"><i class="fa fa-circle-o"></i>Kategori</a></li>
              <li><a href="<?php echo base_url(); ?>admin/data_master/sub_kategori"><i class="fa fa-circle-o"></i>Sub Kategori</a></li>
              <li><a href="<?php echo base_url(); ?>admin/data_master/satuan"><i class="fa fa-circle-o"></i> Satuan</a></li>
              <li><a href="<?php echo base_url(); ?>admin/data_master/supplier"><i class="fa fa-circle-o"></i> Supplier</a></li>
            </ul>
          </li>
          <li class="treeview">
            <a href="#">
              <i class="fa fa-exchange" aria-hidden="true"></i>
              <span>Data Transaksi</span>
              <i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url(); ?>admin/transaksi/barang_masuk"><i class="fa fa-mail-forward"></i> Barang Masuk</a></li>
              <li> <a href="<?php echo base_url(); ?>admin/transaksi/barang_keluar"><i class="fa fa-reply"></i> Barang Keluar</a></li>
            </ul>
          </li>
          <li class="treeview">
            <a href="#">
              <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
              <span>Data laporan</span>
              <i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url(); ?>admin/laporan/stok"><i class="fa fa-file"></i> laporan Stok</a></li>
              <li><a href="<?php echo base_url(); ?>admin/laporan/laporan_masuk"><i class="fa fa-file-text" aria-hidden="true"></i> laporan Barang Masuk</a></li>
              <li> <a href="<?php echo base_url(); ?>admin/laporan/laporan_keluar"><i class="fa fa-file-text" aria-hidden="true"></i> laporan Barang Keluar</a></li>
            </ul>
          </li>

          <li class="header">Manajemen Pengguna</li>
          <li>
            <a href="<?php echo base_url(); ?>admin/pengguna"><i class="fa fa-user"></i> Data Pengguna</a>
          </li>
          <li><a href="<?php echo base_url(); ?>admin/dashboard/tentang"><i class="fa fa-book"></i> <span>Tentang Aplikasi</span></a></li>
        </ul>
      </section>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          Dashboard
          <small>Version 2.0</small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Dashboard</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">
        <!-- row 1  -->
        <div class="row">
          <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="info-box bg-blue">
              <span class="info-box-icon"><img src="<?php echo base_url(); ?>template/images/barang_icon.png" class="dahsboard_icon" style=""></span>
              <div class="info-box-content">
                <span class="info-box-text">Data Barang</span>
                <?php
                $query = $this->db->query("SELECT * FROM tbl_barang ORDER BY barang_id");
                $brg = $query->num_rows();
                ?>
                <span class="info-box-number"><?php echo $brg; ?></span>
                <div class="progress">
                  <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                  <a href="<?php echo base_url(); ?>admin/data_master/barang" style="color:white; margin-left:20%; font-size: 15px;">Tampilkan Data <i class="fa fa-arrow-circle-right"></i></a>
                </span>
              </div><!-- /.info-box-content -->
            </div><!-- /.info-box -->
          </div>
          <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="info-box bg-yellow">
              <span class="info-box-icon"><img src="<?php echo base_url(); ?>template/images/barang_masuk.png" class="dahsboard_icon" style=""></span>
              <div class="info-box-content">
                <span class="info-box-text">Data Barang Masuk</span>
                <?php
                $query = $this->db->query("SELECT * FROM tbl_barang_masuk ORDER BY barangmasuk_id");
                $msk = $query->num_rows();
                ?>
                <span class="info-box-number"><?php echo $msk; ?></span>
                <div class="progress">
                  <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                  <a href="<?php echo base_url(); ?>admin/transaksi/barang_masuk" style="color:white; margin-left:20%; font-size: 15px;">Tampilkan Data <i class="fa fa-arrow-circle-right"></i></a>
                </span>
              </div><!-- /.info-box-content -->
            </div><!-- /.info-box -->
          </div>
          <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="info-box bg-aqua">
              <span class="info-box-icon"><img src="<?php echo base_url(); ?>template/images/barang_keluar.png" class="dahsboard_icon" style=""></span>
              <div class="info-box-content">
                <span class="info-box-text">Data Barang Keluar</span>
                <?php
                $query = $this->db->query("SELECT * FROM tbl_barang_keluar ORDER BY barangkeluar_id");
                $klr = $query->num_rows();
                ?>
                <span class="info-box-number"><?php echo $klr; ?></span>
                <div class="progress">
                  <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                  <a href="<?php echo base_url(); ?>admin/transaksi/barang_keluar" style="color:white; margin-left:20%; font-size: 15px;">Tampilkan Data <i class="fa fa-arrow-circle-right"></i></a>
                </span>
              </div><!-- /.info-box-content -->
            </div><!-- /.info-box -->
          </div>
        </div>
        <div class="row">
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-green">
              <span class="info-box-icon"><img src="<?php echo base_url(); ?>template/images/kategori_icon.png" class="dahsboard_icon" style=""></span>
              <div class="info-box-content">
                <span class="info-box-text">Data Kategori </span>
                <?php
                $query = $this->db->query("SELECT * FROM tbl_kategori ORDER BY kategori_id");
                $ktr = $query->num_rows();
                ?>
                <span class="info-box-number"><?php echo $ktr; ?></span>
                <div class="progress">
                  <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                  <a href="<?php echo base_url(); ?>admin/data_master/kategori" style="color:white; margin-left:10%; font-size: 15px;">Tampilkan Data <i class="fa fa-arrow-circle-right"></i></a>
                </span>
              </div><!-- /.info-box-content -->
            </div><!-- /.info-box -->
          </div>

          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-teal">
              <span class="info-box-icon"><img src="<?php echo base_url(); ?>template/images/icon/satuan.png" class="dahsboard_icon" style=""></span>
              <div class="info-box-content">
                <span class="info-box-text">Data Satuan</span>
                <?php
                $query = $this->db->query("SELECT * FROM tbl_satuan ORDER BY satuan_id");
                $stn = $query->num_rows();
                ?>
                <span class="info-box-number"><?php echo $stn; ?></span>
                <div class="progress">
                  <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                  <a href="<?php echo base_url(); ?>admin/data_master/satuan" style="color:white; margin-left:10%; font-size: 15px;">Tampilkan Data <i class="fa fa-arrow-circle-right"></i></a>
                </span>
              </div><!-- /.info-box-content -->
            </div><!-- /.info-box -->
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-blue">
              <span class="info-box-icon"><img src="<?php echo base_url(); ?>template/images/pengguna.png" class="dahsboard_icon" style=""></span>
              <div class="info-box-content">
                <span class="info-box-text">Data Pengguna</span>
                <?php
                $query = $this->db->query("SELECT * FROM tbl_pengguna ORDER BY pengguna_id");
                $pgn = $query->num_rows();
                ?>
                <span class="info-box-number"><?php echo $pgn; ?></span>
                <div class="progress">
                  <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                  <a href="<?php echo base_url(); ?>admin/pengguna" style="color:white; margin-left:10%; font-size: 15px;">Tampilkan Data <i class="fa fa-arrow-circle-right"></i></a>
                </span>
              </div><!-- /.info-box-content -->
            </div><!-- /.info-box -->
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-aqua">
              <span class="info-box-icon"><img src="<?php echo base_url(); ?>template/images/supplier.png" class="dahsboard_icon" style=""></span>
              <div class="info-box-content">
                <span class="info-box-text">Data Supplier</span>
                <?php
                $query = $this->db->query("SELECT * FROM tbl_supplier ORDER BY supplier_id");
                $spr = $query->num_rows();
                ?>
                <span class="info-box-number"><?php echo $spr; ?></span>
                <div class="progress">
                  <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                  <a href="<?php echo base_url(); ?>admin/data_master/supplier" style="color:white; margin-left:10%; font-size: 15px;">Tampilkan Data <i class="fa fa-arrow-circle-right"></i></a>
                </span>
              </div><!-- /.info-box-content -->
            </div><!-- /.info-box -->
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <!-- Bar chart -->
            <div class="box box-primary">
              <div class="box-header with-border">
                <i class="fa fa-exclamation-circle"></i>
                <h3 class="box-title">Stok barang telah mencapai batas minimum</h3>
                <div class="box-tools pull-right">
                  <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                  <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                </div>
              </div>
              <div class="box-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th class="tb1">No</th>
                      <th>ID Barang</th>
                      <th>Nama Barang</th>
                      <th>Harga</th>
                      <th>Jumlah</th>
                      <th class="tb3">Foto barang</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php $no = 1;
                    foreach ($minimum as $z): ?>
                      <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $z->barang_kode; ?></td>
                        <td><?= $z->barang_nama; ?></td>
                        <td><?= $z->barang_harga; ?></td>
                        <td> <?= $z->barang_jumlah; ?> <?= $z->satuan_nama; ?></td>
                        <?php if (empty($z->barang_foto)): ?>
                          <td><img src="<?php echo base_url() . 'template/images/barang/kosong.png'; ?>" class="barang_img"></td>
                        <?php else: ?>
                          <td><img src="<?php echo base_url(); ?>template/images/barang/<?= $z->barang_foto; ?>" class="barang_img"></td>
                        <?php endif; ?>

                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div><!-- /.box-body-->
            </div><!-- /.box -->
          </div><!-- /.col -->

        </div>

        <!-- Main row -->
      </section><!-- /.content -->
    </div><!-- /.content-wrapper -->

    <footer class="main-footer">
      <div class="pull-right hidden-xs">
        <b>Version</b> 1
      </div>
      <strong>Copyright &copy; <?php echo date("Y"); ?> <a href="https://www.instagram.com/joanda_sitepu/" target="_blank">KUROTAMA</a>.</strong> All rights reserved.
    </footer>
    <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
    <div class="control-sidebar-bg"></div>

  </div><!-- ./wrapper -->
  <script src="<?php echo base_url(); ?>template/plugins/jQuery/jQuery-2.1.4.min.js"></script>
  <!-- Bootstrap 3.3.5 -->
  <script src="<?php echo base_url(); ?>template/bootstrap/js/bootstrap.min.js"></script>
  <!-- DataTables -->
  <script src="<?php echo base_url(); ?>template/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?php echo base_url(); ?>template/plugins/datatables/dataTables.bootstrap.min.js"></script>
  <!-- SlimScroll -->
  <script src="<?php echo base_url(); ?>template/plugins/slimScroll/jquery.slimscroll.min.js"></script>
  <!-- FastClick -->
  <script src="<?php echo base_url(); ?>template/plugins/fastclick/fastclick.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo base_url(); ?>template/dist/js/app.min.js"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="<?php echo base_url(); ?>template/dist/js/demo.js"></script>
  <script type="text/javascript" src='<?php echo base_url(); ?>template/plugins/toast/jquery.toast.min.js'></script>
  <!-- page script -->
  <script>
    $(function() {
      $("#example1").DataTable();
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false
      });
    });
  </script>
</body>

</html>