<div class="topbar d-flex justify-content-between  " style="background-color: white; margin-top:0; height:80px ">

    <h4 class=" mx-3 text-start">Dashboard</h4>
    <div class="dropdown text end mx-6 mt-6">
        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          Settings
        </button>
        <ul class="dropdown-menu ">
          <li><a class="dropdown-item" href="#">Change Password</a></li>
          <li><a class="dropdown-item" href="#">Profile Settings</a></a></li>
          <li><a class="dropdown-item" href="{{ route('admin.logout') }}">Logout</a></li>
        </ul>
      </div>


  </div>
