<div class="nk-sidebar nk-sidebar-fixed is-light " data-content="sidebarMenu">
    <div class="nk-sidebar-element nk-sidebar-head">
        <div class="nk-sidebar-brand">
            <a href="=======" class="logo-link nk-sidebar-logo">
                <img class="logo-light logo-img" src="{{url('imgs/logo.jpg')}}" srcset="{{url('imgs/logo.jpg')}} 2x" alt="logo">
                <img class="logo-dark logo-img" src="{{url('imgs/logo.jpg')}}" srcset="{{url('imgs/logo.jpg')}} 2x" alt="logo-dark">
                <img class="logo-small logo-img logo-img-small" src="{{url('imgs/logo.jpg')}}" srcset="{{url('imgs/logo.jpg')}} 2x" alt="logo-small">
            </a>
        </div>
        <div class="nk-menu-trigger mr-n2">
            <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em class="icon ni ni-arrow-left"></em></a>
            <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
        </div>
    </div><!-- .nk-sidebar-element -->
    <div class="nk-sidebar-element">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">
                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">WifiSchool</h6>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="======" class="nk-menu-link">
                            <span class="nk-menu-icon"><i class="icom fas fa-tachometer-alt"></i></span>
                            <span class="nk-menu-text">{{__('general.Dashboard')}}</span><span class="nk-menu-badge badge-danger">HOT</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    
                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">{{__('general.Applications')}}</h6>
                    </li><!-- .nk-menu-heading -->
                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">{{__('general.Users')}}</h6>
                    </li><!-- .nk-menu-heading -->

                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb-fill"></em></span>
                            <span class="nk-menu-text">{{__('general.Teachers')}}</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="========" class="nk-menu-link"><span class="nk-menu-text">{{__('general.List')}}</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="======" class="nk-menu-link"><span class="nk-menu-text">{{__('general.New')}}</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                               
                                
                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">{{__('general.System Helpers')}}</h6>
                    </li><!-- .nk-menu-heading -->

                    <li class="nk-menu-item">
                        <a href="{{route('admin.subject.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><i class="icon fas fa-graduation-cap"></i></span>
                            <span class="nk-menu-text">{{__('general.Subjects')}}</span>
                        </a>
                    </li><!-- .nk-menu-item -->

                                
                </ul><!-- .nk-menu -->
            </div><!-- .nk-sidebar-menu -->
        </div><!-- .nk-sidebar-content -->
    </div><!-- .nk-sidebar-element -->
</div>