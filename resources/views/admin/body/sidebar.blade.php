<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->
      @if(Auth::user()->hasRole("Admin") || Auth::user()->hasAnyPermission(['create-role', 'edit-role','show-role', 'delete-role']))

      @canany(['create-role', 'edit-role','show-role', 'delete-role'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Roles</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            
             <a href="{{ route('roles.index') }}">
              <i class="bi bi-circle"></i><span>Manage Roles</span>
            </a>
           
            
          </li>
         
         </ul>
      </li><!-- End Components Nav -->
      @endcanany
      
      @endif
     
      @if(Auth::user()->hasRole('Super Admin'))
      @canany(['create-user', 'edit-user', 'delete-user'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Admins</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav2" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
          
             <a href="{{ route('users.index') }}">
              <i class="bi bi-circle"></i><span>Manage Admins</span>
            </a>
           
          </li>
         
         </ul>
      </li><!-- End Components Nav -->
    @endif
      @endcanany
      @if(Auth::user()->hasRole('Super Admin'))
      @canany(['create-event', 'edit-event', 'delete-event'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav-event" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Events</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav-event" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
          
             <a href="{{ route('event.index') }}">
              <i class="bi bi-circle"></i><span>Manage Events</span>
            </a>
           
          </li>
         
         </ul>
      </li><!-- End Components Nav -->
    @endif
      @endcanany
      @if(Auth::user()->hasRole("Admin") || Auth::user()->hasAnyPermission(['create-permission', 'edit-permission','show-permission', 'delete-permission']))
      @canany(['create-permission', 'edit-permission','show-permission','delete-permission'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav3" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Permission</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav3" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
          
             <a href="{{ route('permission.index') }}">
              <i class="bi bi-circle"></i><span>Manage Permissions</span>
            </a>
           
          </li>
         
         </ul>
      </li><!-- End Components Nav -->
      @endcanany
      @endif
      
      @if(Auth::user()->hasRole("Admin") || Auth::user()->hasPermissionTo('view-school'))
      @canany(['view-school'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav4" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>School</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav4" class="nav-content collapse " data-bs-parent="#sidebar-nav">
      @if(Auth::user()->hasRole("Admin") || Auth::user()->hasAnyPermission(['create-class', 'edit-class', 'delete-class','show-class']))
          
          @canany(['create-class', 'edit-class', 'delete-class','show-class'] )
          <li>
          
             <a href="{{ route('schoolclass.view') }}">
              <i class="bi bi-circle"></i><span>Manage Class</span>
            </a>
           
          </li>
          @endcanany
          @endif
          @if(Auth::user()->hasRole("Admin") || Auth::user()->hasAnyPermission(['create-subject', 'edit-subject', 'delete-subject']))

          @canany(['create-subject', 'edit-subject', 'delete-subject'])
          <li>
          
            <a href="{{ route('schoolsubject.view') }}">
             <i class="bi bi-circle"></i><span>Manage Subject</span>
           </a>
          
         </li>
         @endcanany
         @endif
         @if(auth()->user()->hasRole('Admin') ||auth()->user()->hasAnyPermission(['create-assignsubject','edit-assignsubject','delete-assignsubject','show-assignsubject']))
         @canany(['create-assignsubject', 'edit-assignsubject', 'delete-assignsubject','show-assignsubject'])
         <li>
          
          <a href="{{ route('assignsubject.view') }}">
           <i class="bi bi-circle"></i><span>Assign Subject</span>
         </a>
        </li>
        @endcanany
        @endif
        @if(Auth()->user()->hasRole("Admin")||auth()->user()->hasAnyPermission(['create-assignclass', 'edit-assignclass','show-assignclass', 'delete-assignclass']))
        @canany(['create-assignclass', 'edit-assignclass','show-assignclass', 'delete-assignclass'])
         <li>
          
          <a href="{{ route('assignclass.view') }}">
           <i class="bi bi-circle"></i><span>Assign Class</span>
         </a>
        
       </li>
       @endcanany
       @endif
       @if(Auth()->user()->hasRole("Admin")||auth()->user()->hasAnyPermission(['create-assignteacherclass', 'edit-assignteacherclass','show-assignteacherclass', 'delete-assignteacherclass']))
       
       @canany(['create-assignteacherclass', 'edit-assignteacherclass','show-assignteacherclass', 'delete-assignteacherclass'])
         <li>
          
          <a href="{{ route('assignteacherclass.view') }}">
           <i class="bi bi-circle"></i><span>Assign Teacher Class</span>
         </a>
        
       </li>
       @endcanany
       @endif
       @if(Auth()->user()->hasRole("Admin")||auth()->user()->hasAnyPermission(['create-classtimetable', 'edit-classtimetable','show-classtimetable', 'delete-classtimetable']))
      
      
       @canany(['create-classtimetable', 'edit-classtimetable','show-classtimetable', 'delete-classtimetable'])
       <li>
          
        <a href="{{ route('ClassTimetable.view') }}">
         <i class="bi bi-circle"></i><span>Class Timetable</span>
       </a>
      
     </li>
     @endcanany
     @endif
     @if(Auth()->user()->hasRole("Admin")||auth()->user()->hasAnyPermission(['create-fee', 'edit-fee','show-fee', 'delete-fee']))

     @canany(['create-fee', 'edit-fee','show-fee', 'delete-fee'])
         <li>
          
          
            <a href="{{ route('schoolfee.view') }}">
             <i class="bi bi-circle"></i><span>Manage Fees</span>
           </a>
          
        
         <li>
          @endcanany
          @endif
     @if(Auth()->user()->hasRole("Admin")||auth()->user()->hasAnyPermission(['create-exam', 'edit-exam','show-exam', 'delete-exam']))

          @canany(['create-exam', 'edit-exam','show-exam', 'delete-exam'])
          <li>
          
            <a href="{{ route('schoolsubject.view') }}">
             <i class="bi bi-circle"></i><span>Manage Exam</span>
           </a>
          
          </li>
          @endcanany
          @endif
         
         </ul>
      </li><!-- End Components Nav -->
      @endcanany
      @endif
            @if(Auth::user()->hasRole("Admin") || Auth::user()->hasAnyPermission(['create-teacher', 'edit-teacher','show-teacher' , 'delete-teacher']))

      @canany(['create-teacher', 'edit-teacher','show-teacher' ,'delete-teacher'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav5" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Teacher</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav5" class="nav-content collapse " data-bs-parent="#sidebar-nav">
         
          <li>
          
             <a href="{{ route('teacher.index') }}">
              <i class="bi bi-circle"></i><span>Manage Teacher</span>
            </a>
           
          </li>
         
          
         </ul>
      </li><!-- End Components Nav -->
      @endcanany
      @endif
      
      @if(auth::user()->hasRole('Admin') ||auth::user()->hasRole('Teacher'))
      @canany(['create-attendance', 'edit-attendance', 'delete-attendance','show-attendance'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav_attendance" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Attendance</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav_attendance" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        
          @php
            $access=false;
            if(auth::user()->hasRole('Admin')) {

              $access=true;
            } 
            else if(auth::user()->hasRole('Teacher')){
              $teacher =auth::user();
              $assignSubject = \App\Models\Teacherassignclass::where('teacher_id', $teacher->id)->first();

              
              if($assignSubject){
                $access=true;

              }

            }
          @endphp
          @if($access)
          @canany(['create-attendance', 'edit-attendance', 'delete-attendance','show-attendance'])
          <li>
          
            <a href="{{ route('studentattendance.view') }}">
             <i class="bi bi-circle"></i><span>Student Attendance</span>
           </a>
          
         </li>
         @endcanany
         @endif
        
       
         
         </ul>
      </li><!-- End Components Nav -->
      @endcanany
      @endif
      
      {{-- @if(Auth::user()->hasRole("Admin")) --}}
      @if(Auth::user()->hasRole("Admin")|| Auth::user()->hasAnyPermission(['create-student', 'edit-student','show-student', 'delete-student']) )

      @canany(['create-student', 'edit-student','show-student', 'delete-student'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav6" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Student</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav6" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          
          <li>
          
             <a href="{{ route('student.index') }}">
              <i class="bi bi-circle"></i><span>Manage Student</span>
            </a>
           
          </li>
          
         </ul>
      </li>
      @endcanany
      <!-- End Components Nav -->
      @endif
  
     @if(auth::user()->hasRole('Teacher') ||auth::user()->hasRole('Student') )
      @canany(['create-assignment', 'edit-assignment', 'delete-assignment','show-assignment'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav7" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Manage Assignment</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav7" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
          
             <a href="{{ route('assigment.view') }}">
              <i class="bi bi-circle"></i><span>Assign Assignmets</span>
            </a>
           
          </li>
          @if(Auth::user()->hasRole("Teacher"))
          <li>
          
            <a href="{{ route('submit.assigment.view') }}">
             <i class="bi bi-circle"></i><span>Submit Assignmets</span>
           </a>
          
         </li>
         @endif
         
         </ul>
      </li><!-- End Components Nav -->
      @endcanany
      @endif
      @if(Auth::user()->hasRole("Admin"))
      @canany(['create-parent', 'edit-parent', 'delete-parent','show-parent'])
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav7" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Parents </span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav7" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
          
             <a href="">
              <i class="bi bi-circle"></i><span>Manage Parents</span>
            </a>
           
          </li>
         
         </ul>
      </li><!-- End Components Nav -->
      @endcanany
      @endif
      

    </ul>

  </aside>