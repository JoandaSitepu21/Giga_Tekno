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

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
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
          <li class="active">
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
          Data Pengguna
          <small>Pengguna</small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="#">Pengguna</a></li>
          <li class="active"> Data Pengguna</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <div class="box">
              <div class="box-header">
                <h3 class="box-title">Data Pengguna</h3>
                <div class="pull-right">
                  <a class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><span class="fa fa-user-plus"></span> Add Pengguna</a>
                </div>
              </div><!-- /.box-header -->
              <div class="box-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th style="width:10px;;">No</th>
                      <th>Nama</th>
                      <th>Email</th>
                      <th>Jenis Kelamin</th>
                      <th>Username</th>
                      <th>Kontak</th>
                      <th>Level</th>
                      <th>Photo</th>
                      <th class="text-center">Options</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 0;
                    foreach ($data->result_array() as $i) :
                      $no++;
                      $pengguna_id = $i['pengguna_id'];
                      $pengguna_nama = $i['pengguna_nama'];
                      $pengguna_jenkel = $i['pengguna_jenkel'];
                      $pengguna_email = $i['pengguna_email'];
                      $pengguna_username = $i['pengguna_username'];
                      $pengguna_password = $i['pengguna_password'];
                      $pengguna_nohp = $i['pengguna_nohp'];
                      $pengguna_level = $i['pengguna_level'];
                      $pengguna_photo = $i['pengguna_photo'];
                    ?>
                      <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $pengguna_nama; ?></td>
                        <td><?php echo $pengguna_email; ?></td>
                        <?php if ($pengguna_jenkel == 'L'): ?>
                          <td>Laki-Laki</td>
                        <?php else: ?>
                          <td>Perempuan</td>
                        <?php endif; ?>
                        <td><?php echo $pengguna_username; ?></td>
                        <td><?php echo $pengguna_nohp; ?></td>
                        <?php if ($pengguna_level == '1'): ?>
                          <td>Administrator</td>
                        <?php else: ?>
                          <td>Author</td>
                        <?php endif; ?>
                        <?php if (empty($pengguna_photo)): ?>
                          <td><img width="40" height="40" class="img-circle" src="<?php echo base_url() . 'template/images/user_blank.png'; ?>"></td>
                        <?php else: ?>
                          <td><img width="40" height="40" class="img-circle" src="<?php echo base_url() . 'template/images/' . $pengguna_photo; ?>"></td>
                        <?php endif; ?>
                        <td style="text-align:center;">
                          <a class="btn btn-primary btn-flat btn-sm" data-toggle="modal" data-target="#ModalEdit<?php echo $pengguna_id; ?>"><span class="fa fa-pencil"></span></a>
                          <a class="btn btn-info btn-flat btn-sm" href="<?php echo base_url() . 'admin/pengguna/reset_password/' . $pengguna_id; ?>"><span class="fa fa-refresh"></span></a>
                          <a class="btn btn-danger btn-flat btn-sm " data-toggle="modal" data-target="#ModalHapus<?php echo $pengguna_id; ?>"><span class="fa fa-trash"></span></a>
                        </td>

                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div><!-- /.box-body -->
            </div><!-- /.box -->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </section><!-- /.content -->
    </div><!-- /.content-wrapper -->
    <footer class="main-footer">
      <div class="pull-right hidden-xs">
        <b>Version</b> 1
      </div>
      <strong>Copyright &copy; <?php echo date("Y"); ?> <a href="https://www.instagram.com/joanda_sitepu/" target="_blank">KUROTAMA</a>.</strong> All rights reserved.
    </footer>

    <!--Modal Add Pengguna-->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Add Pengguna</h4>
          </div>
          <form class="form-horizontal" action="<?php echo base_url() . 'admin/pengguna/simpan_pengguna' ?>" method="post" enctype="multipart/form-data">
            <div class="modal-body">

              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Nama</label>
                <div class="col-sm-7">
                  <input type="text" name="xnama" class="form-control" id="inputUserName" placeholder="Nama Lengkap" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputEmail3" class="col-sm-4 control-label">Email</label>
                <div class="col-sm-7">
                  <input type="email" name="xemail" class="form-control" id="inputEmail3" placeholder="Email" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Jenis Kelamin</label>
                <div class="col-sm-7">
                  <div class="radio radio-info radio-inline">
                    <input type="radio" id="inlineRadio1" value="L" name="xjenkel" checked>
                    <label for="inlineRadio1"> Laki-Laki </label>
                  </div>
                  <div class="radio radio-info radio-inline">
                    <input type="radio" id="inlineRadio1" value="P" name="xjenkel">
                    <label for="inlineRadio2"> Perempuan </label>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Username</label>
                <div class="col-sm-7">
                  <input type="text" name="xusername" class="form-control" id="inputUserName" placeholder="Username" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputPassword3" class="col-sm-4 control-label">Password</label>
                <div class="col-sm-7">
                  <input type="password" name="xpassword" class="form-control" id="inputPassword3" placeholder="Password" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputPassword4" class="col-sm-4 control-label">Ulangi Password</label>
                <div class="col-sm-7">
                  <input type="password" name="xpassword2" class="form-control" id="inputPassword4" placeholder="Ulangi Password" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Kontak Person</label>
                <div class="col-sm-7">
                  <input type="text" name="xkontak" class="form-control" id="inputUserName" placeholder="Kontak Person" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Level</label>
                <div class="col-sm-7">
                  <select class="form-control" name="xlevel" required>
                    <option value="1">Administrator</option>
                    <option value="2">Author</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Photo</label>
                <div class="col-sm-7">
                  <input type="file" name="filefoto" required />
                </div>
              </div>


            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary btn-flat" id="simpan">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>


    <?php foreach ($data->result_array() as $i) :
      $pengguna_id = $i['pengguna_id'];
      $pengguna_nama = $i['pengguna_nama'];
      $pengguna_jenkel = $i['pengguna_jenkel'];
      $pengguna_email = $i['pengguna_email'];
      $pengguna_username = $i['pengguna_username'];
      $pengguna_password = $i['pengguna_password'];
      $pengguna_nohp = $i['pengguna_nohp'];
      $pengguna_level = $i['pengguna_level'];
      $pengguna_photo = $i['pengguna_photo'];
    ?>
      <!--Modal Edit Pengguna-->
      <div class="modal fade" id="ModalEdit<?php echo $pengguna_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span class="fa fa-close"></span></span></button>
              <h4 class="modal-title" id="myModalLabel">Edit Pengguna</h4>
            </div>
            <form class="form-horizontal" action="<?php echo base_url() . 'admin/pengguna/update_pengguna' ?>" method="post" enctype="multipart/form-data">
              <div class="modal-body">

                <div class="form-group">
                  <label for="inputUserName" class="col-sm-4 control-label">Nama</label>
                  <div class="col-sm-7">
                    <input type="hidden" name="kode" value="<?php echo $pengguna_id; ?>" />
                    <input type="text" name="xnama" class="form-control" id="inputUserName" value="<?php echo $pengguna_nama; ?>" placeholder="Nama Lengkap" required>
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-4 control-label">Email</label>
                  <div class="col-sm-7">
                    <input type="email" name="xemail" class="form-control" value="<?php echo $pengguna_email; ?>" id="inputEmail3" placeholder="Email" required>
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputUserName" class="col-sm-4 control-label">Jenis Kelamin</label>
                  <div class="col-sm-7">
                    <?php if ($pengguna_jenkel == 'L'): ?>
                      <div class="radio radio-info radio-inline">
                        <input type="radio" id="inlineRadio1" value="L" name="xjenkel" checked>
                        <label for="inlineRadio1"> Laki-Laki </label>
                      </div>
                      <div class="radio radio-info radio-inline">
                        <input type="radio" id="inlineRadio1" value="P" name="xjenkel">
                        <label for="inlineRadio2"> Perempuan </label>
                      </div>
                    <?php else: ?>
                      <div class="radio radio-info radio-inline">
                        <input type="radio" id="inlineRadio1" value="L" name="xjenkel">
                        <label for="inlineRadio1"> Laki-Laki </label>
                      </div>
                      <div class="radio radio-info radio-inline">
                        <input type="radio" id="inlineRadio1" value="P" name="xjenkel" checked>
                        <label for="inlineRadio2"> Perempuan </label>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputUserName" class="col-sm-4 control-label">Username</label>
                  <div class="col-sm-7">
                    <input type="text" name="xusername" class="form-control" value="<?php echo $pengguna_username; ?>" id="inputUserName" placeholder="Username" required>
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputPassword3" class="col-sm-4 control-label">Password</label>
                  <div class="col-sm-7">
                    <input type="password" name="xpassword" class="form-control" id="inputPassword3" placeholder="Password">
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputPassword4" class="col-sm-4 control-label">Ulangi Password</label>
                  <div class="col-sm-7">
                    <input type="password" name="xpassword2" class="form-control" id="inputPassword4" placeholder="Ulangi Password">
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputUserName" class="col-sm-4 control-label">Kontak Person</label>
                  <div class="col-sm-7">
                    <input type="text" name="xkontak" class="form-control" value="<?php echo $pengguna_nohp; ?>" id="inputUserName" placeholder="Kontak Person" required>
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputUserName" class="col-sm-4 control-label">Level</label>
                  <div class="col-sm-7">
                    <select class="form-control" name="xlevel" required>
                      <?php if ($pengguna_level == '1'): ?>
                        <option value="1" selected>Administrator</option>
                        <option value="2">Author</option>
                      <?php else: ?>
                        <option value="1">Administrator</option>
                        <option value="2" selected>Author</option>
                      <?php endif; ?>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputUserName" class="col-sm-4 control-label">Photo</label>
                  <div class="col-sm-7">
                    <input type="file" name="filefoto" />
                  </div>
                </div>


              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary btn-flat" id="simpan">Update</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <?php foreach ($data->result_array() as $i) :
      $pengguna_id = $i['pengguna_id'];
      $pengguna_nama = $i['pengguna_nama'];
      $pengguna_jenkel = $i['pengguna_jenkel'];
      $pengguna_email = $i['pengguna_email'];
      $pengguna_username = $i['pengguna_username'];
      $pengguna_password = $i['pengguna_password'];
      $pengguna_nohp = $i['pengguna_nohp'];
      $pengguna_level = $i['pengguna_level'];
      $pengguna_photo = $i['pengguna_photo'];
    ?>
      <!--Modal Hapus Pengguna-->
      <div class="modal fade" id="ModalHapus<?php echo $pengguna_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span class="fa fa-close"></span></span></button>
              <h4 class="modal-title" id="myModalLabel">Hapus Pengguna</h4>
            </div>
            <form class="form-horizontal" action="<?php echo base_url() . 'admin/pengguna/hapus_pengguna' ?>" method="post" enctype="multipart/form-data">
              <div class="modal-body">
                <input type="hidden" name="kode" value="<?php echo $pengguna_id; ?>" />
                <p>Apakah Anda yakin mau menghapus Pengguna <b><?php echo $pengguna_nama; ?></b> ?</p>

              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary btn-flat" id="simpan">Hapus</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!--Modal Reset Password-->
    <div class="modal fade" id="ModalResetPassword" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Reset Password</h4>
          </div>

          <div class="modal-body">

            <table>
              <tr>
                <th style="width:120px;">Username</th>
                <th>:</th>
                <th><?php echo $this->session->flashdata('uname'); ?></th>
              </tr>
              <tr>
                <th style="width:120px;">Password Baru</th>
                <th>:</th>
                <th><?php echo $this->session->flashdata('upass'); ?></th>
              </tr>
            </table>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>

        </div>
      </div>
    </div>
    <!-- /.modal -->
  </div>
  <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
  </div><!-- ./wrapper -->

  <!-- jQuery 2.1.4 -->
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
  <?php if ($this->session->flashdata('msg') == 'error'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Error',
        text: "Password dan Ulangi Password yang Anda masukan tidak sama.",
        showHideTransition: 'slide',
        icon: 'error',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#FF4859'
      });
    </script>

  <?php elseif ($this->session->flashdata('msg') == 'success'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Success',
        text: "Data Berhasil disimpan ke database.",
        showHideTransition: 'slide',
        icon: 'success',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#7EC857'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'info'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Info',
        text: "Data berhasil di update",
        showHideTransition: 'slide',
        icon: 'info',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#00C9E6'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'success-hapus'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Success',
        text: "Data Berhasil dihapus.",
        showHideTransition: 'slide',
        icon: 'success',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#7EC857'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'show-modal'): ?>
    <script type="text/javascript">
      $('#ModalResetPassword').modal('show');
    </script>
  <?php else: ?>

  <?php endif; ?>
</body>

</html>