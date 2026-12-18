<div class="page-sidebar">
    <div class="logo-box"><a href="#" class="logo-text">Dashboard</a><a href="#" id="sidebar-close"><i class="material-icons">close</i></a> <a href="#" id="sidebar-state"><i class="material-icons">adjust</i><i class="material-icons compact-sidebar-icon">panorama_fish_eye</i></a></div>
    <div class="page-sidebar-inner slimscroll">
        <ul class="accordion-menu" id="accordion-menu">

            <li>
                <a href="{{route('admin.dashboard.index')}}">
                    <i class="material-icons">dashboard</i>
                    dashboard
                </a>

            </li>
            @if ((int) (Auth::user()->role ?? 1) === 3)
            <li>
                <a href="{{route('teacher.dashboard')}}">
                    <i class="material-icons">dashboard</i>
                    Dashboard
                </a>
            </li>
            @if (config('app.attendance', true))
            <li>
                <a href="{{route('teacher.my-attendance.index')}}">
                    <i class="material-icons">person</i>
                    My Attendance
                </a>
            </li>
            <li>
                <a href="{{route('teacher.attendance.index')}}">
                    <i class="material-icons">groups</i>
                    Student Attendance
                </a>
            </li>
            <li>
                <a href="{{route('teacher.report.index')}}">
                    <i class="material-icons">assessment</i>
                    Attendance Report
                </a>
            </li>
            @endif
            @else
            <li>
                <a href="{{route('admin.profile.index')}}">
                    <i class="material-icons">person</i>
                    Profile
                </a>
            </li>
            <li>
                <a href="{{route('admin.manual.index')}}">
                    <i class="material-icons">menu_book</i>
                    User Manual
                </a>
            </li>
            <li>
                <a href="{{route('admin.mcp-tokens.index')}}">
                    <i class="material-icons">vpn_key</i>
                    MCP Tokens
                </a>
            </li>
            @if (config('app.school', false))
            <li class="sidebar-title">School Attendance</li>
            @if (config('app.attendance', true))
            <li>
                <a href="{{route('admin.student.attendance.index')}}">
                    <i class="material-icons">event_available</i>
                    Student Attendance
                </a>
            </li>
            <li>
                <a href="{{route('admin.teacherattendance.index')}}">
                    <i class="material-icons">supervisor_account</i>
                    Teacher Attendance
                </a>
            </li>
            @endif
            <li>
                <a href="{{route('admin.teacher.index')}}">
                    <i class="material-icons">people</i>
                    Teachers &amp; Classes
                </a>
            </li>
            <li>
                <a href="{{route('admin.course.index')}}">
                    <i class="material-icons">school</i>
                    Courses
                </a>
            </li>
            @if (config('app.attendance', true))
            <li>
                <a href="{{route('admin.holiday.index')}}">
                    <i class="material-icons">event</i>
                    Holidays
                </a>
            </li>
            <li>
                <a href="{{route('admin.attendance-report.index')}}">
                    <i class="material-icons">assessment</i>
                    Attendance Report
                </a>
            </li>
            @endif
            @endif
            @if (config('app.billing', false))
            <li class="sidebar-title">Billing</li>
            <li><a href="{{route('admin.billing.index')}}"><i class="material-icons">account_balance_wallet</i> Billing Dashboard</a></li>
            <li><a href="{{route('admin.billing.structures')}}"><i class="material-icons">price_change</i> Fee Structures</a></li>
            <li><a href="{{route('admin.billing.schemes')}}"><i class="material-icons">local_offer</i> Discount Schemes</a></li>
            <li><a href="{{route('admin.billing.discounts')}}"><i class="material-icons">percent</i> Student Discounts</a></li>
            <li><a href="{{route('admin.billing.generate.form')}}"><i class="material-icons">receipt_long</i> Generate Dues</a></li>
            <li><a href="{{route('admin.billing.payments')}}"><i class="material-icons">payments</i> Payments / Receipts</a></li>
            <li><a href="{{route('admin.billing.ledger')}}"><i class="material-icons">book</i> Student Ledger</a></li>
            <li><a href="{{route('admin.billing.defaulters')}}"><i class="material-icons">warning</i> Defaulters</a></li>
            @endif
            @if (config('app.accounting', false))
            <li class="sidebar-title">Accounting</li>
            <li><a href="{{route('admin.accounting.index')}}"><i class="material-icons">calculate</i> Accounts Dashboard</a></li>
            <li><a href="{{route('admin.accounting.accounts')}}"><i class="material-icons">account_balance</i> Chart of Accounts</a></li>
            <li><a href="{{route('admin.accounting.parties')}}"><i class="material-icons">people</i> Parties</a></li>
            <li><a href="{{route('admin.accounting.vouchers')}}"><i class="material-icons">receipt_long</i> Vouchers</a></li>
            <li><a href="{{route('admin.accounting.vouchers.add')}}"><i class="material-icons">add_circle</i> New Voucher</a></li>
            <li><a href="{{route('admin.accounting.trial-balance')}}"><i class="material-icons">balance</i> Trial Balance</a></li>
            <li><a href="{{route('admin.accounting.ledger')}}"><i class="material-icons">book</i> Account Ledger</a></li>
            <li><a href="{{route('admin.accounting.statements.income-expenditure')}}"><i class="material-icons">trending_up</i> Income &amp; Expenditure</a></li>
            <li><a href="{{route('admin.accounting.statements.balance-sheet')}}"><i class="material-icons">account_balance</i> Balance Sheet</a></li>
            <li><a href="{{route('admin.accounting.statements.receipts-payments')}}"><i class="material-icons">receipt_long</i> Receipts &amp; Payments</a></li>
            <li><a href="{{route('admin.accounting.statements.day-book')}}"><i class="material-icons">menu_book</i> Day Book</a></li>
            <li><a href="{{route('admin.accounting.statements.party')}}"><i class="material-icons">people</i> Party Statement</a></li>
            <li><a href="{{route('admin.accounting.statements.tax')}}"><i class="material-icons">percent</i> VAT &amp; TDS</a></li>
            <li><a href="{{route('admin.accounting.statements.goswara')}}"><i class="material-icons">today</i> Goswara Register</a></li>
            <li><a href="{{route('admin.accounting.assets')}}"><i class="material-icons">inventory_2</i> Fixed Assets</a></li>
            <li><a href="{{route('admin.documents.index')}}"><i class="material-icons">folder_zip</i> Document Vault</a></li>
            @endif
            @if (config('app.all', false))
            <li class="sidebar-title">School</li>

            <li>
                <a  href="{{route('admin.assessment.index')}}" >
                    <i class="material-icons">dashboard</i>
                    Assessments
                </a>
            </li>
            <li>
                <a  href="{{route('admin.exam.index')}}" >
                    <i class="material-icons">dashboard</i>
                    Exam
                </a>
            </li>

            <li >
                <a href="#">
                    <i class="material-icons">settings</i>
                    Student
                    <i class="material-icons has-sub-menu">add</i>
                </a>
                <ul class="sub-menu">
                    <li class="sub-item">
                        <a  href="{{route('admin.student.index')}}" >List</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.student.add')}}" >Add New</a>
                    </li>
                    @if (config('app.attendance', true))
                    <li class="sub-item">
                        <a  href="{{route('admin.student.attendance.index')}}" >Attendance</a>
                    </li>
                    @endif
                    <li class="sub-item">
                        <a  href="{{route('admin.student.mass-add')}}" >Mass Add</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.house.index')}}" >Houses</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.id-cards.index')}}" >ID Card Generator</a>
                    </li>
                    @if (config('app.massinsert', false))
                        <li class="sub-item">
                            <a  href="{{route('admin.student.massinsert')}}" >Mass Insert</a>
                        </li>
                        <li class="sub-item">
                            <a  href="{{route('admin.student.approve')}}" >Approve Data</a>
                        </li>
                    @endif
                </ul>
            </li>
            <li >
                <a href="#">
                    <i class="material-icons">supervisor_account</i>
                    HR
                    <i class="material-icons has-sub-menu">add</i>
                    </a>
                <ul class="sub-menu">
                    {{-- {{-- <li class="sub-item">
                        <a  href="{{route('admin.setting.category.index')}}" >Services</a>
                    </li> --}}
                    <li class="sub-item">
                        <a  href="{{route('admin.employee.index')}}" >Employees</a>
                    </li>
                    <li class="sub-item">
                        <a href="#">Employee Assessment</a>
                    </li>
                </ul>
            </li>
            <li >
                <a href="#">
                    <i class="material-icons">settings</i>
                    Settings
                    <i class="material-icons has-sub-menu">add</i>
                </a>
                <ul class="sub-menu">
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.level.index')}}" >Level</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.academicyear.index')}}" >Academic Years</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.caste')}}" >Caste</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.religion')}}" >Religions</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.category')}}" >Categories</a>
                    </li>
                </ul>
            </li>
            @endif
            @if (config('app.front'))
            <li class="sidebar-title">Website</li>
            <li>
                <a href="{{route('admin.setting.gallery.type.index')}}">
                    <i class="material-icons">collections</i>
                    Gallery
                </a>

            </li>
            <li>
                <a href="{{route('admin.download.type.index')}}">
                    <i class="material-icons">download</i>
                    Downloads
                </a>
            </li>
            <li>
                <a href="{{route('admin.team.type.index')}}">
                    <i class="material-icons">people</i>
                    Teams
                </a>
            </li>
            @foreach (\App\Data::pageTypes as $key=>$pagetype)
            <li >
                <a href="#">
                    <i class="material-icons">space_dashboard</i>
                    {{$pagetype[1]}}
                    <i class="material-icons has-sub-menu">add</i>
                </a>
                <ul class="sub-menu">
                    <li class="sub-item">
                        <a  href="{{route('admin.page.add',['type'=>$key])}}" >Add {{$pagetype[0]}}</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.page.index',['type'=>$key])}}" >List {{$pagetype[1]}}</a>
                    </li>
                  
                </ul>
            </li>
            @endforeach
            <li >
                <a href="#">
                    <i class="material-icons">event</i>
                    Events
                    <i class="material-icons has-sub-menu">add</i>
                </a>
                <ul class="sub-menu">
                    <li class="sub-item">
                        <a  href="{{route('admin.event.add')}}" >Add Event</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.event.index')}}" >List Events</a>
                    </li>
                  
                </ul>
            </li>
            <li >
                <a href="#">
                    <i class="material-icons">settings</i>
                    Front Setting
                    <i class="material-icons has-sub-menu">add</i>
                </a>
                <ul class="sub-menu">
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.meta')}}" >Sharing</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.homepage')}}" >HomePage</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.contact')}}" >Contact</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.faq.index')}}" >Faqs</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.index',['type'=>'top'])}}" >Header</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.menu.index')}}" >Menus</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.slider.index')}}" >sliders</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.footer.index')}}" >Footer</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.popup.index')}}" >Popups</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.index',['type'=>'social'])}}" >Social Links</a>
                    </li>
                    <li class="sub-item">
                        <a  href="{{route('admin.setting.index',['type'=>'copy'])}}" >Copyright</a>
                    </li>
                </ul>
            </li>
            @endif
            @endif
        </ul>
        <br>
        <br>
    </div>
</div>
