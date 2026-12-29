<header class="main-header dark-header fs-header sticky">
    @yield('data-header')
    <div class="header-inner">
        <div class="logo-holder " id="manager-logo-content">
            <a href="
                 {{$urlManagerPage}} ">
                @if(false)
                    <img src="{{ URL::asset($themePath.'images/logo.png')}}" alt="">
                @else
                    @if(env('allowAllInOne'))
                        @if(env('allowCustomerLogo') && isset($dataManagerPage["logoMain"]) &&  $dataManagerPage["logoMain"]!=null)
                            {{$dataManagerPage["logoMain"]}}
                        @else
                            @if(false)
                                <img src="{{ URL::asset($themePath.'images/logo-light.png')}}" alt="">
                            @else
                                <div class="content-name-business ">{{env('userNameFirst')}}<span
                                        class="content-name-business__second">{{env('userNameSecond')}}</span>
                                </div>
                            @endif

                        @endif
                    @else

                    @endif
                @endif
            </a>
        </div>
        @if(env("allowCustomerSearchTop"))
            <div class="header-search vis-header-search not-view">
                <form role="search" method="get" action="{{route('search',app()->getLocale())}}"
                      class="list-search-header-form">

                    <div class="header-search-input-item">
                        <input name="keywords" id="hero_search_loc" type="text"
                               placeholder="{{__('frontend.menu.home.filters.keywords')}}" value=""/>
                    </div>
                    @if(isset($dataManagerPage['categoriesBusiness']))
                        <div class="header-search-select-item not-view header-search__categories">
                            <select name="category" id="category_list"
                                    data-placeholder="All Categories" class="chosen-select">
                                <option val="0">{{__('frontend.menu.home.filters.category')}}</option>
                                @foreach ($dataManagerPage['categoriesBusiness'] as $row)
                                    <option val="{{$row->id}}">{{$row->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <button class="header-search-button"
                            type="submit">{{__('frontend.menu.home.filters.button')}} <i class="fa fa-search"></i>
                    </button>
                </form>

            </div>
        @endif

        @include('layouts.cityBook.typeHtml.buttonsManager',['type'=>'managerUserTop'])
        <!--  navigation -->

        <div class="nav-holder main-menu main-manager-current">
            <nav>


                @include('layouts.cityBook.typeHtml.menu',$paramsMenu)

            </nav>
        </div>
        <!-- navigation  end -->
    </div>
</header>
