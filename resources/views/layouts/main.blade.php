<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>@yield('title')</title>


    <!-- ===============================================-->
    <!--    Favicons-->
    <!-- ===============================================-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{URL('/')}}/upload/PBB_icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{URL('/')}}/upload/PBB_icon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{URL('/')}}/upload/PBB_icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="{{URL('/')}}/upload/PBB_icon.png">
    <link rel="manifest" href="{{URL('/')}}/assets_admin_v2/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="{{URL('/')}}/assets_admin_v2/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">
    <script src="{{URL('/')}}/assets_admin_v2/js/config.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/overlayscrollbars/OverlayScrollbars.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/countup/countUp.umd.js"></script>


    <link rel="stylesheet" type="text/css" href="{{URL('/')}}/assets_admin/dualist/icon_font/css/icon_font.css" />
    <link rel="stylesheet" type="text/css" href="{{URL('/')}}/assets_admin/dualist/css/jquery.transfer.css?v=0.0.3" />
    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link href="{{URL('/')}}/assets_admin_v2/vendors/glightbox/glightbox.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/vendors/plyr/plyr.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/vendors/overlayscrollbars/OverlayScrollbars.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/vendors/fullcalendar/main.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/css/theme-rtl.min.css" rel="stylesheet" id="style-rtl">
    <link href="{{URL('/')}}/assets_admin_v2/css/theme.min.css" rel="stylesheet" id="style-default">
    <link href="{{URL('/')}}/assets_admin_v2/css/user-rtl.min.css" rel="stylesheet" id="user-style-rtl">
    <link href="{{URL('/')}}/assets_admin_v2/css/user.min.css" rel="stylesheet" id="user-style-default">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/DataTables-1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/AutoFill-2.6.0/css/autoFill.bootstrap5.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/Buttons-2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/ColReorder-1.7.0/css/colReorder.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/DateTime-1.5.1/css/dataTables.dateTime.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/FixedColumns-4.3.0/css/fixedColumns.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/FixedHeader-3.4.0/css/fixedHeader.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/KeyTable-2.11.0/css/keyTable.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/Responsive-2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/RowGroup-1.4.1/css/rowGroup.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/RowReorder-1.4.1/css/rowReorder.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/Scroller-2.3.0/css/scroller.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/SearchBuilder-1.6.0/css/searchBuilder.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/SearchPanes-2.2.0/css/searchPanes.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/Select-1.7.0/css/select.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/datatable_bs5/StateRestore-1.3.0/css/stateRestore.bootstrap5.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/vendors/dropzone/dropzone.min.css" rel="stylesheet" />

    <link href="{{URL('/')}}/assets_admin/css/table.css" rel="stylesheet" type="text/css" media="all">
    <link rel="stylesheet" href="{{URL('/')}}/assets_admin/js/lib/dist/sweetalert.css" type="text/css" />
    <link rel="stylesheet" href="{{URL('/')}}/assets_admin/css/token-input.css" type="text/css" />
    <link type="text/css" rel="stylesheet" href="{{URL('/')}}/assets_admin/css/responsive-tabs.css" />
    <link href="{{URL('/')}}/assets_admin/tags/bootstrap-tagsinput.css" rel='stylesheet' type='text/css' />
    <!-- <link rel="stylesheet" href="{{ asset('assets_admin/css/select2.min.css') }}" /> -->

    <link href="{{URL('/')}}/assets_admin_v2/select-2-bs-5/css/select2.min.css" rel="stylesheet">
    <link href="{{URL('/')}}/assets_admin_v2/select-2-bs-5/css/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="{{URL('/')}}/assets_admin/css/jquery.datetimepicker.css"/>
    <!-- <link rel="stylesheet" href="{{URL('/')}}/assets_admin/css/jquery-ui.css"> -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <link rel="stylesheet" href="{{URL('/')}}/assets_admin/css/daterangepicker.css" type="text/css" />
    <link media="all" type="text/css" rel="stylesheet" href="{{URL('/')}}/assets_admin/css/MonthPicker.min.css">
    <!-- <link media="all" type="text/css" rel="stylesheet" href="{{URL('/')}}/assets_admin/css/jquery-ui-1.8.2.custom.css"> -->

    <link href="{{URL('/')}}/assets_admin_v2/vendors/choices/choices.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{URL('/')}}/assets_admin_v2/vendors/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="{{URL('/')}}/assets_admin/css/monthly.css">
    <link rel="stylesheet" href="{{URL('/')}}/assets_admin/js/owl/assets/owl.carousel.min.css" />
    <link rel="stylesheet" type="text/css" href="{{URL('/')}}/assets_admin/css/jquery.orgchart.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.0/font/bootstrap-icons.css" />
      <script>
        var isRTL = JSON.parse(localStorage.getItem('isRTL'));
        if (isRTL) {
          var linkDefault = document.getElementById('style-default');
          var userLinkDefault = document.getElementById('user-style-default');
          linkDefault.setAttribute('disabled', true);
          userLinkDefault.setAttribute('disabled', true);
          document.querySelector('html').setAttribute('dir', 'rtl');
        } else {
          var linkRTL = document.getElementById('style-rtl');
          var userLinkRTL = document.getElementById('user-style-rtl');
          linkRTL.setAttribute('disabled', true);
          userLinkRTL.setAttribute('disabled', true);
        }
      </script>
      <style>
        /*  
         *  Pure CSS star rating that works without reversing order
         *  of inputs
         *  -------------------------------------------------------
         *  NOTE: For the styling to work, there needs to be a radio
         *        input selected by default. There also needs to be a
         *        radio input before the first star, regardless of
         *        whether you offer a 'no rating' or 0 stars option
         *  
         *  This codepen uses FontAwesome icons
         */

        #full-stars-example {

          /* use display:inline-flex to prevent whitespace issues. alternatively, you can put all the children of .rating-group on a single line */
          .rating-group {
            display: inline-flex;
          }
          
          /* make hover effect work properly in IE */
          .rating__icon {
            pointer-events: none;
          }
          
          /* hide radio inputs */
          .rating__input {
           position: absolute !important;
           left: -9999px !important;
          }

          /* set icon padding and size */
          .rating__label {
            cursor: pointer;
            padding: 0 0.1em;
            font-size: 2rem;
          }
          
          /* set default star color */
          .rating__icon--star {
            color: orange;
          }
          
          /* set color of none icon when unchecked */
          .rating__icon--none {
            color: #eee;
          }

          /* if none icon is checked, make it red */
          .rating__input--none:checked + .rating__label .rating__icon--none {
            color: red;
          }

          /* if any input is checked, make its following siblings grey */
          .rating__input:checked ~ .rating__label .rating__icon--star {
            color: #ddd;
          }

          /* make all stars orange on rating group hover */
          .rating-group:hover .rating__label .rating__icon--star {
            color: orange;
          }

          /* make hovered input's following siblings grey on hover */
          .rating__input:hover ~ .rating__label .rating__icon--star {
            color: #ddd;
          }
          
          /* make none icon grey on rating group hover */
          .rating-group:hover .rating__input--none:not(:hover) + .rating__label .rating__icon--none {
             color: #eee;
          }

          /* make none icon red on hover */
          .rating__input--none:hover + .rating__label .rating__icon--none {
            color: red;
          }
        }

        #half-stars-example {

          /* use display:inline-flex to prevent whitespace issues. alternatively, you can put all the children of .rating-group on a single line */
          .rating-group {
            display: inline-flex;
          }
          
          /* make hover effect work properly in IE */
          .rating__icon {
            pointer-events: none;
          }
          
          /* hide radio inputs */
          .rating__input {
           position: absolute !important;
           left: -9999px !important;
          }

          /* set icon padding and size */
          .rating__label {
            cursor: pointer;
            /* if you change the left/right padding, update the margin-right property of .rating__label--half as well. */
            padding: 0 0.1em;
            font-size: 2rem;
          }

          /* add padding and positioning to half star labels */
          .rating__label--half {
            padding-right: 0;
            margin-right: -0.6em;
            z-index: 2;
          }
          
          /* set default star color */
          .rating__icon--star {
            color: orange;
          }
          
          /* set color of none icon when unchecked */
          .rating__icon--none {
            color: #eee;
          }

          /* if none icon is checked, make it red */
          .rating__input--none:checked + .rating__label .rating__icon--none {
            color: red;
          }

          /* if any input is checked, make its following siblings grey */
          .rating__input:checked ~ .rating__label .rating__icon--star {
            color: #ddd;
          }
          
          /* make all stars orange on rating group hover */
          .rating-group:hover .rating__label .rating__icon--star,
          .rating-group:hover .rating__label--half .rating__icon--star {
            color: orange;
          }

          /* make hovered input's following siblings grey on hover */
          .rating__input:hover ~ .rating__label .rating__icon--star,
          .rating__input:hover ~ .rating__label--half .rating__icon--star {
            color: #ddd;
          }
          
          /* make none icon grey on rating group hover */
          .rating-group:hover .rating__input--none:not(:hover) + .rating__label .rating__icon--none {
             color: #eee;
          }

          /* make none icon red on hover */
          .rating__input--none:hover + .rating__label .rating__icon--none {
            color: red;
          }
        }

        #full-stars-example-two {

          /* use display:inline-flex to prevent whitespace issues. alternatively, you can put all the children of .rating-group on a single line */
          .rating-group {
            display: inline-flex;
          }
          
          /* make hover effect work properly in IE */
          .rating__icon {
            pointer-events: none;
          }
          
          /* hide radio inputs */
          .rating__input {
           position: absolute !important;
           left: -9999px !important;
          }
          
          /* hide 'none' input from screenreaders */
          .rating__input--none {
            display: none
          }

          /* set icon padding and size */
          .rating__label {
            cursor: pointer;
            padding: 0 0.1em;
            font-size: 2rem;
          }
          
          /* set default star color */
          .rating__icon--star {
            color: orange;
          }

          /* if any input is checked, make its following siblings grey */
          .rating__input:checked ~ .rating__label .rating__icon--star {
            color: #ddd;
          }
          
          /* make all stars orange on rating group hover */
          .rating-group:hover .rating__label .rating__icon--star {
            color: orange;
          }

          /* make hovered input's following siblings grey on hover */
          .rating__input:hover ~ .rating__label .rating__icon--star {
            color: #ddd;
          }
        }

      </style>
      <style>
        .btn {
          font-size: 12px !important;
        }

        .well {
          min-height: 20px;
          padding: 10px;
          margin-bottom: 20px;
          background-color: #f5f5f5;
          border: 1px solid #e3e3e3;
          border-radius: 4px;
          -webkit-box-shadow: inset 0 1px 1px rgb(0 0 0 / 5%);
          box-shadow: inset 0 1px 1px rgb(0 0 0 / 5%);
      }

      div.dt-button-collection .dt-button {
          min-width: 188px;
          max-width: 188px;
      }
    </style>
    <style>

      .active1 {
        color: var(--falcon-navbar-light-active-color) !important;
        font-weight: bold;
      }

      .select2-selection__rendered{
        min-width: 100px;
      }

      body {
        padding: 0px 0;
      }

      .myHover{
        font-size: 0.8rem !important;
/*        transition: all 0.3s ease-in-out 0.1s;*/
      }
      .myHover:hover{
/*        font-size: 1rem !important;*/
      }

      .myNavbar {
        background-image: linear-gradient(370deg, rgba(55, 51, 84, 0.86), #036767), url('{{URL('/')}}/assets_admin_v2/img/generic/bg-navbar.png') !important;
        background-position: center !important;
        background-size: cover !important;
        background-repeat: no-repeat !important;
        -webkit-backface-visibility: hidden;
        background-color: unset !important;
      }

    </style>
    @yield('style')

    <!-- <script src="{{URL('/')}}/assets_admin_v2/js/babel.min.js"></script> -->
    <script src="{{URL('/')}}/assets_admin_v2/js/vue.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/axios.min.js"></script>

    <!-- <style>
      .cke_top {
        background: var(--falcon-input-bg) !important;
    }
      .cke_bottom {
        background: var(--falcon-input-bg) !important;
    }
    </style>

    @yield('style')
  </head>


  <body>

    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="main" id="top">
      <nav class="myNavbar navbar navbar-standard navbar-expand-lg fixed-top navbar-dark">
        <div class="container">
          <a class="navbar-brand" href="{{URL('/')}}">
            <img style="width: 200px;" src="{{URL('/')}}/upload/logo.png"/>
            <span class="text-white dark__text-white"><i class="fa fa-qrcode"></i> <span>Gen</span>
              @if(config('app.env') != "production")
                <sup style="
                    position: absolute;
                    font-size: 13px;
                    color: #f7d928;
                    top: 3em;
                    left: 17em;
                  ">Staging</sup>
                @endif
            </span>
          </a>
          <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarStandard" aria-controls="navbarStandard" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
          <div class="collapse navbar-collapse scrollbar" id="navbarStandard">

            @if(Auth::check())
              @yield('myMenu')
            @endif
            <ul class="navbar-nav ms-auto">
              @if(!Auth::check())
              <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" id="navbarDropdownLogin" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Login</a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-card" aria-labelledby="navbarDropdownLogin">
                  <div class="card shadow-none navbar-card-login">
                    <div class="card-body fs--1 p-4 fw-normal">
                      <div class="row text-start justify-content-between align-items-center mb-2">
                        <div class="col-auto">
                          <h5 class="mb-0">Log in</h5>
                        </div>
                      </div>
                      <hr>
                      <form action="{{URL('/authenticate')}}" method="POST">
                        @csrf
                        <div class="mb-3">
                          <input class="form-control" type="text" name="username" value="{{Session::get('username')}}" class="text" placeholder="Username" required="required">
                        </div>
                        <div class="mb-3">
                          <input class="form-control" type="password" name="password" placeholder="Password" required="required">
                        </div>
                        <div class="row flex-between-center">
                          <!-- <div class="col-auto">
                            <div class="form-check mb-0">
                              <input class="form-check-input" type="checkbox" id="modal-checkbox" />
                              <label class="form-check-label mb-0" for="modal-checkbox">Remember me</label>
                            </div>
                          </div> -->
                          <!-- <div class="col-auto"><a class="fs--1" href="{{URL('/')}}/assets_admin_v2/pages/authentication/simple/forgot-password.html">Forgot Password?</a></div> -->
                        </div>
                        <div class="mb-3">
                          <button class="btn btn-primary d-block w-100 mt-3" type="submit" name="submit">Log in</button>
                        </div>
                      </form>
                      <!-- <div class="position-relative mt-4">
                        <hr class="bg-300" />
                        <div class="divider-content-center">or log in with</div>
                      </div>
                      <div class="row g-2 mt-2">
                        <div class="col-sm-6"><a class="btn btn-outline-google-plus btn-sm d-block w-100" href="#"><span class="fab fa-google-plus-g me-2" data-fa-transform="grow-8"></span> google</a></div>
                        <div class="col-sm-6"><a class="btn btn-outline-facebook btn-sm d-block w-100" href="#"><span class="fab fa-facebook-square me-2" data-fa-transform="grow-8"></span> facebook</a></div>
                      </div> -->
                    </div>
                  </div>
                </div>
              </li>
              @else
              <li class="nav-item dropdown"><a class="nav-link" id="navbarDropdownLogin" class="nav-link" href="{{URL('/logout')}}" role="button">Logout</a></li>
              @endif
            </ul>
          </div>
        </div>
      </nav>
      <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-body p-4">
              <div class="row text-start justify-content-between align-items-center mb-2">
                <div class="col-auto">
                  <h5 id="modalLabel">Register</h5>
                </div>
                <div class="col-auto">
                  <p class="fs--1 text-600 mb-0">Have an account? <a href="{{URL('/')}}/assets_admin_v2/pages/authentication/simple/login.html">Login</a></p>
                </div>
              </div>
              <form>
                <div class="mb-3">
                  <input class="form-control" type="text" autocomplete="on" placeholder="Name" />
                </div>
                <div class="mb-3">
                  <input class="form-control" type="email" autocomplete="on" placeholder="Email address" />
                </div>
                <div class="row gx-2">
                  <div class="mb-3 col-sm-6">
                    <input class="form-control" type="password" autocomplete="on" placeholder="Password" />
                  </div>
                  <div class="mb-3 col-sm-6">
                    <input class="form-control" type="password" autocomplete="on" placeholder="Confirm Password" />
                  </div>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="modal-register-checkbox" />
                  <label class="form-label" for="modal-register-checkbox">I accept the <a href="#!">terms </a>and <a href="#!">privacy policy</a></label>
                </div>
                <div class="mb-3">
                  <button class="btn btn-primary d-block w-100 mt-3" type="submit" name="submit">Register</button>
                </div>
              </form>
              <div class="position-relative mt-4">
                <hr class="bg-300" />
                <div class="divider-content-center">or register with</div>
              </div>
              <div class="row g-2 mt-2">
                <div class="col-sm-6"><a class="btn btn-outline-google-plus btn-sm d-block w-100" href="#"><span class="fab fa-google-plus-g me-2" data-fa-transform="grow-8"></span> google</a></div>
                <div class="col-sm-6"><a class="btn btn-outline-facebook btn-sm d-block w-100" href="#"><span class="fab fa-facebook-square me-2" data-fa-transform="grow-8"></span> facebook</a></div>
              </div>
            </div>
          </div>
        </div>
      </div>


      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="py-0 overflow-hidden light" id="banner">

        <div class="bg-holder overlay" style="background-image:url({{URL('/')}}/assets_admin_v2/img/generic/bg-1.jpg);background-position: center bottom;">
        </div>
        <!--/.bg-holder-->

        <div class="container">
          @if($banner != "")
            <div class="row flex-center pt-8 pt-lg-9 pb-lg-9 pb-xl-0">
          @else
            <div class="row flex-center pt-8 pt-lg-6 pb-lg-9 pb-xl-0">
          @endif
            @yield('banner')
          </div>
        </div>
        @if($banner != "")
        <section class="py-3 bg-light shadow-sm">
          <div class="container">
            <div class="row flex-center">
              <div class="col-3 col-sm-auto my-1 my-sm-3 px-card"><img class="landing-cta-img" width="240" src="{{URL('/')}}/upload/store/penshoppe.png" alt="" /></div>
              <div class="col-3 col-sm-auto my-1 my-sm-3 px-card"><img class="landing-cta-img" height="45" src="{{URL('/')}}/upload/store/oxygn.png" alt="" /></div>
              <div class="col-3 col-sm-auto my-1 my-sm-3 px-card"><img class="landing-cta-img" height="30" src="{{URL('/')}}/upload/store/forme.png" alt="" /></div>
              <div class="col-3 col-sm-auto my-1 my-sm-3 px-card"><img class="landing-cta-img" height="30" src="{{URL('/')}}/upload/store/memo.png" alt="" /></div>
              <div class="col-3 col-sm-auto my-1 my-sm-3 px-card"><img class="landing-cta-img" height="35" src="{{URL('/')}}/upload/store/regatta.png" alt="" /></div>
              <div class="col-3 col-sm-auto my-1 my-sm-3 px-card"><img class="landing-cta-img" height="40" src="{{URL('/')}}/upload/store/bocu.png" alt="" /></div>
            </div>
          </div>

        </section>
        @endif
        <!-- end of .container-->

      </section>

      <section class="p-4">

        <div class="container">

        
       @yield('content')
        </div>

      </section>




      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="py-0 bg-dark light">

        <div>
          <hr class="my-0 text-600 opacity-25" />
          <div class="container py-3">
            <div class="row justify-content-between fs--1">
              <div class="col-12 col-sm-auto text-center">
                <p className="mb-0 text-600 opacity-85">&copy; 2025 Philippine Business Bank. All rights reserved.</p>
              </div>
              <div class="col-12 col-sm-auto text-center">
                <p class="mb-0 text-600">{{ env('APP_VER') }}</p>
              </div>
            </div>
          </div>
        </div>
        <!-- end of .container-->

      </section>



    @if(Session::has('error'))
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 5">
      <div class="toast show fade mb-2" id="liveToast" data-autohide="true" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-danger text-white"><strong class="me-auto">Errors!</strong><small></small>
          <button class="btn-close btn-close-white" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
          <p>{!! Session::get('error') !!}</p>
        </div>
      </div>
    </div>
    @endif
      <!-- <section> close ============================-->
      <!-- ============================================-->
    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->


    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="{{URL('/')}}/assets_admin/vendor/jquery/jquery.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/popper/popper.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/bootstrap/bootstrap.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/anchorjs/anchor.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/is/is.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/fullcalendar/main.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/flatpickr.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/dayjs/dayjs.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/emoji-button.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/glightbox/glightbox.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/emoji-button.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/plyr/plyr.polyfilled.min.js"></script>
    <!-- <script src="{{URL('/')}}/assets_admin_v2/vendors/echarts/echarts.min.js"></script> -->
    <script src="{{URL('/')}}/assets_admin_v2/vendors/fontawesome/all.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/lodash/lodash.min.js"></script>
    <!-- <script src="https://polyfill.io/v3/polyfill.min.js?features=window.scroll"></script> -->
    <script src="{{URL('/')}}/assets_admin_v2/vendors/list.js/list.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/theme.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/dropzone/dropzone.min.js"></script>

    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/JSZip-3.10.1/jszip.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/pdfmake-0.2.7/pdfmake.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/pdfmake-0.2.7/vfs_fonts.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/DataTables-1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/DataTables-1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/AutoFill-2.6.0/js/dataTables.autoFill.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/AutoFill-2.6.0/js/autoFill.bootstrap5.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Buttons-2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Buttons-2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Buttons-2.4.2/js/buttons.colVis.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Buttons-2.4.2/js/buttons.html5.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Buttons-2.4.2/js/buttons.print.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/ColReorder-1.7.0/js/dataTables.colReorder.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/DateTime-1.5.1/js/dataTables.dateTime.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/FixedColumns-4.3.0/js/dataTables.fixedColumns.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/FixedHeader-3.4.0/js/dataTables.fixedHeader.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/KeyTable-2.11.0/js/dataTables.keyTable.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Responsive-2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Responsive-2.5.0/js/responsive.bootstrap5.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/RowGroup-1.4.1/js/dataTables.rowGroup.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/RowReorder-1.4.1/js/dataTables.rowReorder.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Scroller-2.3.0/js/dataTables.scroller.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/SearchBuilder-1.6.0/js/dataTables.searchBuilder.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/SearchBuilder-1.6.0/js/searchBuilder.bootstrap5.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/SearchPanes-2.2.0/js/dataTables.searchPanes.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/SearchPanes-2.2.0/js/searchPanes.bootstrap5.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/Select-1.7.0/js/dataTables.select.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/StateRestore-1.3.0/js/dataTables.stateRestore.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/StateRestore-1.3.0/js/stateRestore.bootstrap5.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/loadingoverlay.min.js"></script>
    <script src="{{URL('/')}}/assets_admin/js/lib/dist/sweetalert.min1.js"></script>
    <script type="text/javascript" src="{{URL('/')}}/assets_admin/js/jquery.tokeninput.js"></script>
    <script src="{{URL('/')}}/assets_admin/js/responsive-tabs.js"> </script>
    <script type="text/javascript" src="{{URL('/')}}/assets_admin/tags/bootstrap-tagsinput.min.js"></script>
    <script src="{{URL('/')}}/assets_admin/js/jquery.datetimepicker.js"></script>
    <script src="{{URL('/')}}/assets_admin/js/jquery-ui.js"></script>
    <!-- <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script> -->
    <!-- <script src="{{URL('/')}}/assets_admin/js/select2.min.js"></script> -->
    <script src="{{URL('/')}}/assets_admin_v2/select-2-bs-5/js/select2.min.js"> </script>
    <script src="{{URL('/')}}/assets_admin_v2/select-2-bs-5/js/select2.full.min.js"> </script>
    <script src="{{URL('/')}}/assets_admin/js/MonthPicker.min.js"></script>
    <script type="text/javascript" src="{{URL('/')}}/assets_admin/js/moment.min.js"></script>
    <script type="text/javascript" src="{{URL('/')}}/assets_admin/js/daterangepicker.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/ckeditor/ckeditor.js"></script>
    <script src="{{URL('assets_admin_v2/js')}}/Sortable.min.js"></script>
    <script src="{{URL('assets_admin_v2/js')}}/jquery-sortable.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/choices/choices.min.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/tinymce/tinymce.min.js"></script>
    <!-- <script src="{{URL('/')}}/assets_admin_v2/vendors/chart/chart.js"></script> -->
    <!-- <script src="{{URL('/')}}/assets_admin_v2/js/chart-utils.min.js"></script> -->
    <!-- <script src="{{URL('/')}}/assets_admin_v2/vendors/chart/chartjs-plugin-colorschemes.js"></script> -->
    <!-- <script src="{{URL('/')}}/assets_admin/js/flatpickr.js"></script> -->
    <script src="{{URL('/')}}/assets_admin/js/monthly.js"></script>
    <script src="{{URL('/')}}/assets_admin/js/owl/owl.carousel.min.js"></script>
    <script type="text/javascript" src="{{URL('/')}}/assets_admin/dualist/js/jquery.transfer.js?v=0.0.6"></script>
    
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script> -->
    <!-- <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script> -->
    
    <script src="{{URL('/')}}/assets_admin_v2/datatable_bs5/datetime-moment.js"></script>

    <!-- <script src="https://code.jquery.com/jquery-3.7.0.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/luxon/1.25.0/luxon.min.js"></script> -->
    <!-- <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/luxon/1.25.0/luxon.min.jscdn.datatables.net/plug-ins/1.10.24/sorting/datetime-luxon.js"></script> -->

    <script src="{{URL('/')}}/assets_admin/js/jquery.orgchart.js"></script>
    <script src="{{URL('/')}}/assets_admin/js/html2canvas.js"></script>

    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/core.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/charts.js"></script>

    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/themes/animated.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/themes/material.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/themes/amcharts.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/themes/amchartsdark.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/themes/dark.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/themes/spiritedaway.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/themes/patterns.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/themes/kelly.js"></script>
    <script src="{{URL('/')}}/assets_admin_v2/vendors/typed.js/typed.js"></script>

    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/lang/de_DE.js"></script>
    <!-- <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/geodata/germanyLow.js"></script> -->
    <script src="{{URL('/')}}/assets_admin_v2/js/amcharts4/fonts/notosans-sc.js"></script>
    <script>
      $(function(){
        // $('#messengerSideMenu').addClass('active');
      });

      // var SOCKET_IO = "http://172.0.3.213:7777";
      // var socket = io.connect(SOCKET_IO);

      // var socket = io.connect('http://172.0.3.213:7777/');

      // var messages = document.getElementById('messages');
      // var form = document.getElementById('form');
      // var input = document.getElementById('input');

      // form.addEventListener('submit', function(e) {
      //   e.preventDefault();
      //   if (input.value) {
      //     socket.emit('chat message', input.value);
      //     input.value = '';
      //   }
      // });

      // socket.on('chat message', function(msg) {
      //   // msg.replace(/(?:\r\n|\r|\n)/g, '<br>');
      //   var item = document.createElement('li');
      //   item.textContent = msg;
      //   messages.appendChild(item);
      //   // item = '<div class="chat-message bg-200 p-2 rounded-2">'+msg+'</div>'
      //   messages.appendChild(item);
      //   // document.getElementById('messages').innerHTML += item;
      //   window.scrollTo(0, document.body.scrollHeight);
      // });
    </script>

    <script>
      //   $(".home-select").select2({
      //     // dropdownParent: $('.modal')
      // });

      $(".home-select").select2({
          theme: 'bootstrap-5',
      });

      // const $projectDropdown = new Choices(".home-select", {
      //   shouldSort: false
      // })
    </script>
    @yield('page-script')
    <script>
      $(function(){
        $(".btn-secondary").toggleClass('btn-secondary');
        $(".datatable_button").toggleClass('btn-outline-secondary');
      });
    </script>
  </body>

</html>