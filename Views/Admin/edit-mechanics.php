<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    }

    if (!(isset($_SESSION["userRole"]) and $_SESSION["userRole"] == "admin")){
        header("location:../Auth/login.php");
        die;
    }
    require_once "../../Controllers/MechanicController.php";
    require_once "../../Models/mechanic.php";
    $errMsg = "";
    $updated = false;
    $mechanicController = new MechanicController;
    $added = false;
    $errAdd = "";
    $deleted = false;
    if ($_SERVER["REQUEST_METHOD"] == "GET"){
        if (isset($_GET["location"]))
        $mechanics = $mechanicController->getMechanicsWithLocation($_GET['location']);
        else $mechanics = $mechanicController->getAllMechanics();
    }
    else $mechanics = $mechanicController->getAllMechanics();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if (isset($_POST["selectMechanic"])){

            foreach($_POST['selectMechanic'] as $id){
                if ($mechanicController->changeStatus($id)){
                    $updated = true;
                    header("Location: edit-mechanics.php");
                    die;
                }
                else $errMsg = $_SESSION['errMsg'];
            }
        }
        else if (isset($_POST["deleteMechanic"])){
            if ($mechanicController->deleteMechanic($_POST["deleteMechanic"])){
                $deleted = true;
                header("Location: edit-mechanics.php");
                die;
            }
            else $errMsg = $_SESSION['errMsg'];
        }
        else if (isset($_POST["name"])){
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $serviceArea = $_POST['serviceArea'];
            if ($mechanicController->addMechanic($name, $email, $password, $serviceArea)){
                $added = true;
            }
            else $errAdd = $_SESSION['errMsg'];
        }
    }
?>


<!DOCTYPE html>


<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Admin | Edit Mechanics</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../assets/js/config.js"></script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="index.php" class="app-brand-link">
              <span class="app-brand-logo demo">
                <svg
                  width="25"
                  viewBox="0 0 25 42"
                  version="1.1"
                  xmlns="http://www.w3.org/2000/svg"
                  xmlns:xlink="http://www.w3.org/1999/xlink"
                >
                  <defs>
                    <path
                      d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z"
                      id="path-1"
                    ></path>
                  </defs>
                </svg>
              </span>
              <span class="app-brand-text demo text-capitalize menu-text fw-bolder">Hello, <?=$_SESSION["userName"]?></span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item">
              <a href="index.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>

            <!-- Profile -->
            <li class="menu-item">
              <a href="profile.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Profile">Profile</div>
              </a>
            </li>
            <li class="menu-item active">
              <a href="edit-mechanics.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-edit"></i>
                <div data-i18n="Edit Mechanics">Edit Mechanics</div>
              </a>
            </li>
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                    <form class="d-flex">
                        <button type='submit' class="btn btn-outline-primary"><i class="bx bx-search fs-4 lh-0 "></i></button>
                        <input
                            type="text"
                            class="form-control border-0 shadow-none"
                            placeholder="Search With Location"
                            aria-label="Search..."
                            name="location";
                        />
                    </form>
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->


                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="../assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="#">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                              <img src="../assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <span class="fw-semibold d-block"><?php echo $_SESSION["userName"]; ?></span>
                            <small class="text-muted">Admin</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="profile.php">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="../Auth/logout.php">
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-fluid flex-grow-1 container-p-y">
              <!-- Layout Demo -->

              <div class="card mb-3">
                <h5 class="card-header">Mechanics</h5>
                <?php if (count($mechanics) > 0){?>

                <div class="table-responsive text-nowrap">
                <?php 
                        if ($errMsg != ""){

                        ?>
                            <div class="card bg-danger text-white mb-3">
                            <div class="card-body">
                                <p class="card-text"><?=$errMsg?></p>
                            </div>
                            </div>
                        <?php
                        }

                        if ($updated){
                        ?>
                            <div class="alert alert-success alert-dismissible" role="alert">
                                STATUS UPDATED
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php 
                        }

                        if ($deleted){
                        ?>
                            <div class="alert alert-success alert-dismissible" role="alert">
                                MECHANIC DELETED SUCCESSFULLY
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php 
                        }
                    ?>
                    <form method="POST" action="">
                    <table class="table">
                    <thead>
                      <tr>
                        <th>Select</th>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Order Price</th>
                        <th>Rating</th>
                        <th>Service Area</th>
                        <th>Delete</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    <?php foreach($mechanics as $mechanic){ ?> 
                        <tr>
                        <td><input type="checkbox" name="selectMechanic[]" value="<?=$mechanic['id']?>"></td>
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong><?=$mechanic['id']?></strong></td>
                        <td><?=$mechanic['name']?></td>
                        <td><?=$mechanic['email']?></td>
                        <?php if ($mechanic['status'] == 'active') {?>
                                <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <?php }else{?>
                                <td><span class="badge bg-label-warning me-1">Blocked</span></td>
                        <?php }?>
                        <td><?=$mechanic['orderPrice']?></td>
                        <td><?=$mechanic['rating']?></td>
                        <td><?=$mechanic['serviceArea']?></td>
                        <td>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="deleteMechanic" value="<?=$mechanic['id']?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </form>
                        </td>
                      </tr>
                        <?php }
                        ?>
                        </tbody>
                        </table>
                        <button type="submit" class="btn btn-primary m-3">Change Status</button>
                    </form>
                      <?php }else{ ?>  <div class="card bg-danger text-white mb-3">
                      <div class="card-body">
                        <p class="card-text">No Available Mechanics.</p>
                      </div>
                    </div><?php } ?>

                </div>
              </div>

                <div class="card mb-4">
                    <?php 
                        if ($errAdd != ""){

                        ?>
                            <div class="card bg-danger text-white mb-3">
                            <div class="card-body">
                                <p class="card-text"><?=$errAdd?></p>
                            </div>
                            </div>
                        <?php
                        }

                        if ($added){
                        ?>
                            <div class="alert alert-success alert-dismissible" role="alert">
                                MECHANIC ADDED
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php 
                        }
                    ?>
                            
                    <h5 class="card-header">Add New Mechanic</h5>
                    <div class="card-body">
                      <form method = "POST" action="edit-mechanics.php">
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Name</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="basic-default-name" placeholder="Mechanics Name" name ="name"/>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Email</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="basic-default-name" placeholder="Mechanics Email" name ="email"/>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Password</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="basic-default-name" placeholder="Mechanics Password" name ="password"/>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Service Area</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="basic-default-name" placeholder="Mechanics Service Area" name ="serviceArea"/>
                          </div>
                        </div>

                        <div class="row justify-content-end">
                          <div class="col-sm-10">
                            <button type="submit" class="btn btn-primary">Send</button>
                          </div>
                        </div>
                      </form>
                    </div>
                </div>
                </div>
              <!--/ Layout Demo -->
            </div>

            
            <!-- / Content -->


            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
