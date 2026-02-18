
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="index.html" class="logo logo-dark">
                    <span class="logo-sm"> 
                        <img src="assets/logos/logo.jpeg" alt="" height="">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('assets/logos/logo.jpeg') }}" alt="" height="">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="index.html" class="logo logo-light">
                    <span class="logo-sm"> 
                        <img src="{{ asset('assets/logos/logo.jpeg') }}" alt="" height="">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('assets/logos/logo.jpeg') }}" alt="" height="40">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>  
  <div id="scrollbar">  
    
                <div class="container-fluid">

                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                       <li class="nav-item">
                            <a  class="nav-link menu-link"  href="{{ route('dashboard.console') }}" role="button">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboards</span>
                            </a>
                        </li>  <!--end Dashboard Menu -->
                          <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarUtilisateur" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards">
                                <i class="ri-account-circle-line"></i> <span data-key="t-authentication">Gestion Utilisateurs</span>
                            </a>
                              <div class="collapse menu-dropdown" id="sidebarUtilisateur">
                                <ul class="nav nav-sm flex-column">
                                     <li class="nav-item">
                                        <a href="{{ route('list.user') }}" class="nav-link" data-key="t-analytics"> Utilisateurs </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('list.equipe') }}" class="nav-link" data-key="t-analytics"> Equipe </a>
                                    </li>
                           
                                </ul>
                            </div>
                        
                          </li>
                          <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarDashboards" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Opportunites</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarDashboards">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('list.opportunity') }}" class="nav-link" data-key="t-analytics"> lists Opportunitées </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('opportunity.gobackup') }}" class="nav-link" data-key="t-analytics"> Nouvelle Opportunité </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                      

                  

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

        