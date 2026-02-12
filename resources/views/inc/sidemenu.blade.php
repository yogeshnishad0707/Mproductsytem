<div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                    <a href="index.html" class="logo">
                        <img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}" alt="navbar brand"
                            class="navbar-brand" height="20" />
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
                    <button class="topbar-toggler more">
                        <i class="gg-more-vertical-alt"></i>
                    </button>

                </div>
                <!-- End Logo Header -->
            </div>
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <ul class="nav nav-secondary">
                        <li class="nav-item ">
                            <a data-bs-toggle="collapse" href="#dashboard">
                                <i class="fas fa-home"></i>
                                <p>Dashboard</p>
                                
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pcategory.index') }}">
                                <i class="fas fa-layer-group"></i>
                                <p>Product Category</p>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a  href="{{ route('psubcategory.index') }}">
                                <i class="fas fa-th-list"></i>
                                <p>Product Sub-Category</p>
                                
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a  href="{{ route('mcity.index') }}">
                                <i class="fas fa-th-list"></i>
                                <p>City Master</p>
                                
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarLayouts">
                                <i class="fas fa-th-list"></i>
                                <p>Sidebar Layouts</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="sidebarLayouts">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="sidebar-style-2.html">
                                            <span class="sub-item">Sidebar Style 2</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="icon-menu.html">
                                            <span class="sub-item">Icon Menu</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#forms">
                                <i class="fas fa-pen-square"></i>
                                <p>Forms</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="forms">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="forms/forms.html">
                                            <span class="sub-item">Basic Form</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item ">
                            <a data-bs-toggle="collapse" href="#dashboard">
                                <i class="fas fa-home"></i>
                                <p>Dashboard</p>
                                
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a data-bs-toggle="collapse" href="#dashboard">
                                <i class="fas fa-th-list"></i>
                                <p>Dashboard</p>
                                
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a data-bs-toggle="collapse" href="#dashboard">
                                <i class="fas fa-table"></i>
                                <p>Tables</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>