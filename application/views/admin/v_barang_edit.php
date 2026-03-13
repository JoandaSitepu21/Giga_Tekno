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
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>template/dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>template/dist/css/skins/_all-skins.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <style>
    .barang_img {
      width: 120px;
      height: auto;
      margin: auto;
    }
  </style>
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
          <li>
            <a href="<?php echo base_url(); ?>admin/dashboard"><i class="fa fa-dashboard"></i> <span>Dashboard</span> </a>
          </li>
          <li class="header">Manejemen Barang</li>

          <li class="treeview active">
            <a href="#">
              <i class="fa fa-folder"></i>
              <span>Data Master</span>
              <i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu">
              <li class="active"><a href="<?php echo base_url(); ?>admin/data_master/barang"><i class="fa fa-cube"></i> Data barang</a></li>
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
          Barang
        </h1>
        <ol class="breadcrumb">
          <li><a href="<?php echo base_url(); ?>admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="<?php echo base_url(); ?>admin/data_master/barang">Barang</a></li>
          <li class="active">Ubah Data Barang</li>
        </ol>
      </section>
      <?php
        $b=$data->row_array();
    ?>
      <!-- Main content -->
      <section class="content">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- general form elements -->
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Ubah Data Barang</h3>
              </div><!-- /.box-header -->
              <!-- form start -->
              <form role="form" action="<?= base_url('admin/data_master/edit_barang/' . $b['barang_id']); ?>" method="post" enctype="multipart/form-data">
                <div class="box-body">
                  <div class="form-group">
                    <label>Kode Barang</label>
                    <input type="text" name="kodebarang" class="form-control"  value="<?php echo $b['barang_kode'];?>" readonly>
                    <input type="hidden" name="author" value="<?php echo $c['pengguna_nama']; ?>">
                  </div>
                  <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="namabarang" class="form-control" placeholder="Nama Barang" value="<?php echo $b['barang_nama'];?>">
                  </div>
                  <div class="form-group">
                    <label>Kategori Barang</label>
                    <select class="form-control" name="kategori" required>
                      <option value="<?php echo $b['kategori_id'];?>"><?php echo $b['kategori_nama'];?></option>
                      <?php $no = 1;
                      foreach ($kategori as $j): ?>
                        <option value="<?= $j->kategori_id; ?>"><?= $j->kategori_nama; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Sub Kategori Barang</label>
                    <select class="form-control" name="subkategori" required>
                      <option value="<?php echo $b['subkategori_id'];?>"><?php echo $b['subkategori_nama'];?></option>
                      <?php $no = 1;
                      foreach ($sub_kategori as $j): ?>
                        <option value="<?= $j->subkategori_id; ?>"><?= $j->subkategori_nama; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Satuan</label>
                    <select class="form-control" name="satuan" required>
                      <option value="<?php echo $b['satuan_id'];?>"><?php echo $b['satuan_nama'];?></option>
                      <?php $no = 1;
                      foreach ($satuan as $j): ?>
                        <option value="<?= $j->satuan_id; ?>"><?= $j->satuan_nama; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Harga Barang</label>
                    <input type="text" name="harga" class="form-control" value="<?php echo $b['barang_harga'];?>" placeholder="Rp.000">
                  </div>
                  <div class="form-group">
                    <label>Foto Barang </label>
                    <input type="hidden" name="fotolama" value="<?php echo $b['barang_foto'];?>">
                    <input type="file" name="foto" class="form-control" accept="image/png, image/jpeg, image/jpg, image/gif">
                     <?php if($b['barang_foto']==NULL):?>
                      <img src="<?php echo base_url() . 'template/images/barang/kosong.png'; ?>" class="barang_img">
                    <?php else:?>
                      <img src="<?php echo base_url(); ?>template/images/barang/<?php echo $b['barang_foto'];?>" class="barang_img">
                    <?php endif;?>
                  </div>
                  <div class="checkbox">
                    <label>
                      <input type="checkbox"> Check me out
                    </label>
                  </div>
                </div><!-- /.box-body -->
                <div class="box-footer">
                  <button type="submit" class="btn btn-primary btn-flat">Ubah Data</button>
                  <button type="reset" name="reset" class="btn btn-warning btn-flat pull-right">Reset</button>
                </div>
              </form>
            </div><!-- /.box -->
          </div><!--/.col (left) -->
          <!-- right column -->
        </div> <!-- /.row -->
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

  <!-- jQuery 2.1.4 -->
  <script src="<?php echo base_url(); ?>template/plugins/jQuery/jQuery-2.1.4.min.js"></script>
  <!-- Bootstrap 3.3.5 -->
  <script src="<?php echo base_url(); ?>template/bootstrap/js/bootstrap.min.js"></script>
  <!-- FastClick -->
  <script src="<?php echo base_url(); ?>template/plugins/fastclick/fastclick.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo base_url(); ?>template/dist/js/app.min.js"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="<?php echo base_url(); ?>template/dist/js/demo.js"></script>
</body>

</html>