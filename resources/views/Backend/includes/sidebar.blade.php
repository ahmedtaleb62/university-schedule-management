
{{-- <div class="sidebar">
    <div class="scrollbar-inner sidebar-wrapper">
        <div class="user">
            <div class="photo">
                <img src="assets/img/profile.jpg">
            </div>
            <div class="info">
                <a class="" data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                    <span>
                        Hizrian
                        <span class="user-level">Administrator</span>
                        <span class="caret"></span>
                    </span>
                </a>
                <div class="clearfix"></div>

                <div class="collapse in" id="collapseExample" aria-expanded="true" style="">
                    <ul class="nav">
                        <li>
                            <a href="#profile">
                                <span class="link-collapse">My Profile</span>
                            </a>
                        </li>
                        <li>
                            <a href="#edit">
                                <span class="link-collapse">Edit Profile</span>
                            </a>
                        </li>
                        <li>
                            <a href="#settings">
                                <span class="link-collapse">Settings</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <ul class="nav">
            <li class="nav-item active">
                <a href="{{route('specialites.index')}}">
                    <i class="la la-dashboard"></i>
                    <p>Spécialite</p>

                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('matieres.index')}}">
                    <i class="la la-table"></i>
                    <p>Matiere</p>

                </a>
            </li>



            <li class="nav-item">
                <a href="{{route('emplois-du-temps.index')}}">
                    <i class="la la-keyboard-o"></i>
                    <p>Emplois</p>

                </a>
            </li>


            <li class="nav-item">
                <a href="{{route('seances.index')}}">
                    <i class="la la-keyboard-o"></i>
                    <p>Seance</p>

                </a>
            </li>



            <li class="nav-item">
                <a href="{{route('showem')}}">
                    <i class="la la-keyboard-o"></i>
                    <p>Tous les émplois</p>

                </a>
            </li>


            <li class="nav-item">
                <a href="{{route('contact-messages.index')}}">
                    <i class="la la-keyboard-o"></i>
                    <p>Messages</p>

                </a>
            </li>



        </ul>
    </div>
</div> --}}

<div class="sidebar">
    <div class="scrollbar-inner sidebar-wrapper">
        <!-- قسم معلومات المستخدم -->
        <div class="user">
            <div class="photo">
                <img src="assets/img/profile.jpg" class="rounded-circle border border-light" style="width: 50px; height: 50px; object-fit: cover;">
            </div>
            <div class="info">
                <a class="d-flex align-items-center" data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                    <span class="user-info">
                        <span class="user-name">
                            {{Auth::user()->name}}
                        </span>
                        <span class="user-level">Admin</span>
                    </span>
                    <i class="las la-angle-down ml-auto"></i>
                </a>
                <div class="clearfix"></div>

                <div class="collapse in" id="collapseExample" aria-expanded="true" style="">
                    <ul class="nav flex-column user-menu">
                        <li class="nav-item">
                            <a href="#profile" class="nav-link">
                                <i class="las la-user-circle mr-2"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#edit" class="nav-link">
                                <i class="las la-edit mr-2"></i>
                                <span>Edit Profile</span>
                            </a>
                        </li>
                        <li class="nav-item">
                           <form class="nav-item" action="{{route('logout')}}" method="POST">
                            @csrf
                                <i class="las la-cog mr-2"></i>
                               <button class="nav-link">Log out</button>
                           </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- قائمة التنقل الرئيسية -->
        <ul class="nav flex-column main-menu">
            <li class="nav-item active">
                <a href="{{route('specialites.index')}}" class="nav-link">
                    <i class="las la-graduation-cap"></i>
                    <p>Spécialités</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('matieres.index')}}" class="nav-link">
                    <i class="las la-book-open"></i>
                    <p>Matières</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('emplois-du-temps.index')}}" class="nav-link">
                    <i class="las la-calendar-alt"></i>
                    <p>Emplois du temps</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('seances.index')}}" class="nav-link">
                    <i class="las la-clock"></i>
                    <p>Séances</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('showem')}}" class="nav-link">
                    <i class="las la-list-ol"></i>
                    <p>Tous les emplois</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('contact-messages.index')}}" class="nav-link">
                    <i class="las la-envelope"></i>
                    <p>Messages</p>
                    <span class="badge badge-notification">3</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- أضف هذه المكتبات في نهاية الملف قبل </body> -->
<link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
<style>
    /* تأكد من أن الخط مضاف */
    @font-face {
        font-family: 'Line Awesome Free';
        font-style: normal;
        font-weight: 900;
        font-display: auto;
        src: url("https://maxst.icons8.com/vue-static/landings/line-awesome/fonts/la-solid-900.woff2") format("woff2");
    }

    .las {
        font-family: 'Line Awesome Free';
        font-weight: 900;
    }

    /* بقية الأنماط */
    :root {
        --sidebar-bg: #2f4050;
        --sidebar-text: #a7b1c2;
        --sidebar-active: #293846;
        --primary-color: #1ab394;
        --secondary-color: #23c6c8;
    }

    .sidebar {
        background: var(--sidebar-bg);
        color: var(--sidebar-text);
    }

    .user {
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding: 15px;
    }

    .user-name {
        color: white;
        font-weight: 600;
        display: block;
    }

    .user-level {
        color: var(--primary-color);
        font-size: 12px;
        display: block;
    }

    .nav-link {
        color: var(--sidebar-text);
        padding: 12px 15px;
        margin: 2px 0;
        border-left: 3px solid transparent;
        transition: all 0.3s;
        display: flex;
        align-items: center;
    }

    .nav-link:hover,
    .nav-link:focus {
        color: white;
        background: rgba(255,255,255,0.05);
        border-left-color: var(--primary-color);
    }

    .nav-link.active {
        background: var(--sidebar-active);
        color: white;
        border-left-color: var(--secondary-color);
    }

    .nav-link i {
        font-size: 16px;
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    .badge-notification {
        background: var(--primary-color);
        color: white;
        font-size: 10px;
        padding: 3px 6px;
        border-radius: 10px;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
    }

    .user-menu .nav-link {
        padding: 8px 15px 8px 40px;
        font-size: 13px;
        border-left: none;
    }

    .user-menu .nav-link:hover {
        background: rgba(255,255,255,0.03);
    }
</style>
