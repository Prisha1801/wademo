<ul class="nav nav-pills nav-fill flex-column flex-md-row">
    @foreach ($tabs as $tab)
        <li class="nav-item">
            <a class="nav-link mb-sm-3 mb-md-0 {{$tab['active']}}" href="{{route($tab['route'])}}">
                {{$tab['label']}}</a>
        </li>    
    @endforeach
</ul>