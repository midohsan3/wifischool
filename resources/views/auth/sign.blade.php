<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="js">

<head>
    <meta charset="utf-8">
    <meta name="author" content="WifiSchool">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="A powerful and conceptual apps base dashboard template that especially build for developers and programmers.">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="{{url('imgs/logo.jpg')}}">
    <!-- Page Title  -->
    <title>{{__('general.Login')}} | WifiSchool</title>
    <!-- StyleSheets  -->
    @if(App::getLocale()=='ar')
    <link rel="stylesheet" href="{{asset('/assets/admin/css/dashlite.rtl.css?ver=2.4.0')}}">
    @else
    <link rel="stylesheet" href="{{asset('/assets/admin/css/dashlite.css?ver=2.4.0')}}">
    @endif
    
    <link id="skin-default" rel="stylesheet" href="{{asset('/assets/adimin/css/theme.css?ver=2.4.0')}}">
</head>

<body class="nk-body bg-white npc-default pg-auth">
    <div class="nk-app-root">
        <!-- main @s -->
        <div class="nk-main ">
            <!-- wrap @s -->
            <div class="nk-wrap nk-wrap-nosidebar">
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="nk-split nk-split-page nk-split-md">
                        <div class="nk-split-content nk-block-area nk-block-area-column nk-auth-container bg-white">
                            <div class="absolute-top-right d-lg-none p-3 p-sm-5">
                                <a href="#" class="toggle btn-white btn btn-icon btn-light" data-target="athPromo"><em class="icon ni ni-info"></em></a>
                            </div>
                            <div class="nk-block nk-block-middle nk-auth-body">
                                <div class="brand-logo pb-5">
                                    <a href="========" class="logo-link">
                                        <img class="logo-light logo-img logo-img-lg" src="{{url('imgs/logo.jpg')}}" srcset="{{url('imgs/logo.jpg')}} 2x" alt="logo">
                                        <img class="logo-dark logo-img logo-img-lg" src="{{url('imgs/logo.jpg')}}" srcset="{{url('imgs/logo.jpg')}} 2x" alt="logo-dark">
                                    </a>
                                </div>
                                <div class="nk-block-head">
                                    <div class="nk-block-head-content">
                                        <h5 class="nk-block-title">{{__('general.Login')}}</h5>
                                        <div class="nk-block-des">
                                            <p>{{__('general.Access the WifiSchool panel using your phone or ID and password.')}}</p>
                                        </div>
                                    </div>
                                </div><!-- .nk-block-head -->
                                <form method="POST" action="{{ route('login') }}">
                                @csrf
                                    <div class="form-group">
                                        <div class="form-label-group">
                                            <label class="form-label" for="default-01">{{__('general.Phone Number or Username')}}</label>
                                            <a class="link link-primary link-sm" tabindex="-1" href="#">{{__('general.Need Help?')}}</a>
                                        </div>
                                        <input type="text" class="form-control form-control-lg" name="email" id="default-01" placeholder="{{__('general.Enter your Phone Number or username')}}">
                                    </div><!-- .foem-group -->

                                    <div class="form-group">
                                        <div class="form-label-group">
                                            <label class="form-label" for="password">{{__('general.Password')}}</label>
                                            <a class="link link-primary link-sm" tabindex="-1" href="html/pages/auths/auth-reset.html">{{__('general.Forget Pssword')}}</a>
                                        </div>
                                        <div class="form-control-wrap">
                                            <a tabindex="-1" href="#" class="form-icon form-icon-right passcode-switch" data-target="password">
                                                <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                                <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                            </a>
                                            <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="{{__('general.Enter Your Password')}}">
                                        </div>
                                    </div><!-- .foem-group -->

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-lg btn-primary btn-block">{{__('general.Login')}}</button>
                                    </div>
                                </form><!-- form -->

                            <div class="form-note-s2 pt-4"> {{__('general.New on our platform?')}} <a href="======">{{__('general.Create an account')}}</a>
                            </div>
                               
                        </div><!-- .nk-block -->

                        <div class="nk-block nk-auth-footer">
                            <div class="nk-block-between">
                                <ul class="nav nav-sm">
                                    
                                    <li class="nav-item dropup">
                                        <a ><small>English</small></a>
                                     </li>
                                </ul><!-- .nav -->
                            </div>
                            <div class="mt-3">
                                <p>&copy; 2026 WifiSchool</p>
                            </div>
                        </div><!-- .nk-block -->

                    </div><!-- .nk-split-content -->

                    <div class="nk-split-content nk-split-stretch bg-lighter d-flex toggle-break-lg toggle-slide toggle-slide-right" data-content="athPromo" data-toggle-screen="lg" data-toggle-overlay="true">
                        <div class="slider-wrap w-100 w-max-550px p-3 p-sm-5 m-auto">
                            <div class="slider-init" data-slick='{"dots":true, "arrows":false}'>
                                   <div class="slider-item">
                                    <div class="nk-feature nk-feature-center">
                                        <div class="nk-feature-img">
                                            <img class="round" src="{{url('imgs/logo.jpg')}}" srcset="{{url('imgs/logo.jpg')}} 2x" alt="">
                                            </div>
                                            <div class="nk-feature-content py-4 p-sm-5">
                                                <h4>WifiSchool</h4>
                                                <p>You can start to create your products easily with its user-friendly design & most completed responsive layout.</p>
                                            </div>
                                        </div>
                                    </div><!-- .slider-item -->

                                    <div class="slider-item">
                                        <div class="nk-feature nk-feature-center">
                                            <div class="nk-feature-img">
                                                <img class="round" src="{{url('imgs/logo.jpg')}}" srcset="{{url('imgs/logo.jpg')}} 2x" alt="">
                                            </div>
                                            <div class="nk-feature-content py-4 p-sm-5">
                                                <h4>WifiSchool</h4>
                                                <p>You can start to create your products easily with its user-friendly design & most completed responsive layout.</p>
                                            </div>
                                        </div>
                                    </div><!-- .slider-item -->
                                    <div class="slider-item">
                                        <div class="nk-feature nk-feature-center">
                                            <div class="nk-feature-img">
                                                <img class="round" src="{{url('imgs/logo.jpg')}}" srcset="{{url('imgs/logo.jpg')}} 2x" alt="">
                                            </div>
                                            <div class="nk-feature-content py-4 p-sm-5">
                                                <h4>WifiSchool</h4>
                                                <p>You can start to create your products easily with its user-friendly design & most completed responsive layout.</p>
                                            </div>
                                        </div>
                                    </div><!-- .slider-item -->
                                </div><!-- .slider-init -->
                                <div class="slider-dots"></div>
                                <div class="slider-arrows"></div>
                            </div><!-- .slider-wrap -->
                        </div><!-- .nk-split-content -->
                    </div><!-- .nk-split -->
                </div>
                <!-- wrap @e -->
            </div>
            <!-- content @e -->
        </div>
        <!-- main @e -->
    </div>
    <!-- app-root @e -->
    <!-- JavaScript -->
    <script src="{{asset('/assets/admin/js/bundle.js?ver=2.4.0')}}"></script>
    <script src="{{asset('/assets/admin/js/scripts.js?ver=2.4.0')}}"></script>

</html>