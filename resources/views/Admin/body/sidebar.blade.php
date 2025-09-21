<div class="heading px-2 pt-4 portalLogo">
    <!--<h4>AKFP Volunteer</h4>-->
    <img class="logoImg" src="{{asset('/public/img/AKFP_Mobile_Logo.png')}}" alt="Alkhidmat Foundation Pakistan"/>

</div>
<div class="sidebar">
    <nav class="sidebar">
        <ul class="nav flex-column">
                  <li class="nav-item  ">
                    <a class="nav-link {{ (request()->is('admin/home')) ? 'active' : '' }} " href="{{ route('admin.home') }}"> Dashboard </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link {{ (request()->is('eventTemplate')) ? 'active' : '' }}" href="{{ route('eventTemplate.index') }}"> Template </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link {{ (request()->is('eventDetail')) ? 'active' : '' }} " href="{{ route('eventDetail.index') }}"> Event Details </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link {{ (request()->is('import-data')) ? 'active' : '' }}" href="{{route('import-data')}}"> Import Data</a>
                  </li>
        </ul>
    </nav>
</div>



