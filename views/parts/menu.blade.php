
<div class="menu-div" id="menu-div">

    <div class="main-menu">

    
        @foreach ($mainmenu as $menu_item)
        <ul class="menu-ul">
            <li class="menu-li @if (isset($menu_item['children'])) dropdown @endif">



                <a class="menu-link 
                    @if (isset($menu_item['here'])) active @endif 
                    @if (isset($menu_item['children'])) dropdown-toggle @endif" @if (isset($menu_item['children']))
                    data-bs-toggle="dropdown" @endif href="{{ $menu_item['url'] }}">

                
                    {{ $menu_item['pagetitle'] }}
                </a>

                @if (isset($menu_item['children']))
                    <div class="dropdown">
                        <ul class="dropdown-ul">
                            @foreach ($menu_item['children'] as $child)
                                <li class="dropdown-li"><a class="dropdown-link"
                                        href="{{ $child['url'] }}">{{ $child['pagetitle'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </li>
        </ul>
        @endforeach

    </div>


    <div class="sticky" id="menu">


        @foreach ($mainmenu as $menu_item)
        <ul class="menu-ul">
            <li class="menu-li @if (isset($menu_item['children'])) dropdown @endif">



                <a class="menu-link 
                    @if (isset($menu_item['here'])) active @endif 
                    @if (isset($menu_item['children'])) dropdown-toggle @endif" @if (isset($menu_item['children']))
                    data-bs-toggle="dropdown" @endif href="{{ $menu_item['url'] }}">

                    {{ $menu_item['pagetitle'] }}
                </a>

                @if (isset($menu_item['children']))
                    <div class="dropdown">
                        <ul class="dropdown-ul">
                            @foreach ($menu_item['children'] as $child)
                                <li class="dropdown-li"><a class="dropdown-link"
                                        href="{{ $child['url'] }}">{{ $child['pagetitle'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </li>
        </ul>
        @endforeach

    </div>

</div>