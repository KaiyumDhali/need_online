                  <style>
                    .menu-link i,
                    .menu-link .menu-title,
                    .menu-link .menu-arrow {
                        color: white !important;
                    }

                    .menu-link {
                        color: white !important;
                    }

                    .menu-bullet .bullet-dot {
                        background-color: white !important;
                    }

                    /* NRB Blue Metronic-style menu */
                    .menu-link {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        padding: 0.75rem 1rem;
                        border-radius: 0.65rem;
                        font-weight: 500;
                        color: #1d1d1d;
                        transition: all 0.25s ease;
                        /* background-color: #148FB8; */
                        /* background: linear-gradient(90deg, #1d439a 0%, #2b5fd3 100%); */
                    }

                    /* Hover state */
                    .menu-link:hover {
                        background-color: #148FB8;
                        /* light blue hover background */
                        color: #dbe6ff;
                        /* NRB primary blue */
                    }

                      /* Active state */
                        .menu-link.active {
                            background-color: #148FB8 !important;
                            color: #ffffff !important; /* white text for contrast */
                            box-shadow: 0 4px 12px rgba(20, 143, 184, 0.3); /* optional shadow with same tone */
                        }


                    /* Icon style */
                    .menu-icon {
                        width: 38px;
                        height: 38px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border-radius: 0.65rem;
                        background-color: #f2f3f8;
                        transition: all 0.25s ease;
                        font-size: 1.3rem;
                        color: #1d439a;
                    }

                    /* Hover and active icon color */
                    .menu-link:hover .menu-icon {
                        background-color: #dbe6ff;
                        color: #000000;
                    }

                    .menu-link.active .menu-icon {
                        background-color: rgba(255, 255, 255, 0.2);
                        color: #ffffff;
                    }

                    .menu-title {
                        font-size: 1rem;
                        letter-spacing: 0.2px;
                        color: #dbe6ff;
                    }

                    .menu-item>a {
                        margin: 0.15rem 0;
                    }

                    [data-kt-app-layout="dark-sidebar"] .app-sidebar .menu>.menu-item .menu-sub .menu-item .menu-link .menu-title {
                        color: #dbe6ff;
                    }

                    [data-kt-app-layout="dark-sidebar"] .app-sidebar {
                        background-color: #fff;
                        border-right: 0;
                        /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); */
                        /* box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25); */

                    }
                    /* Force all sidebar menu arrows to stay white */
                    .menu-item .menu-arrow::after {
                      background-color: white !important;
                      -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='white'%3E%3Cpath d='M1 3l4 4 4-4'/%3E%3C/svg%3E");
                      mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='white'%3E%3Cpath d='M1 3l4 4 4-4'/%3E%3C/svg%3E");
                      -webkit-mask-repeat: no-repeat;
                      mask-repeat: no-repeat;
                      -webkit-mask-position: center;
                      mask-position: center;
                      transition: none !important;
                      opacity: 1 !important;
                    }
                </style>


<!--begin::sidebar menu-->
<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
    <!--begin::Menu wrapper-->
    <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true"
        data-kt-scroll-activate="true" data-kt-scroll-height="auto"
        data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
        data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">

        @role('employee')
            <div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu"
                data-kt-menu="true" data-kt-menu-expand="false">

                <!--begin:Menu item-->
                <div class="menu-item menu-accordion {{ request()->routeIs('dashboard') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-fill fs-2"></i>
                        <span class="menu-title ms-4">Dashboards</span>
                        {{-- <span class="menu-arrow"></span> --}}
                    </a>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->

                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                <!--end:Menu item-->

                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('employee_profile.*') ? 'active' : '' }}"
                        href="{{ route('employee_profile') }}">
                        <i class="bi bi-person-bounding-box fs-2"></i>
                        <span class="menu-title ms-4">Employee Profile</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->

                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('single_employee_all_attendance_search.*') ? 'active' : '' }}"
                        href="{{ route('single_employee_all_attendance_search') }}">
                        {{-- <i class="bi bi-window-plus fs-2"></i> --}}
                        <i class="bi bi-card-list fs-2"></i>
                        <span class="menu-title ms-4">Attendance Report</span>
                    </a>
                    <!--end:Menu link-->
                </div>



                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('employee_profile_leave_entry.*') ? 'active' : '' }}"
                        href="{{ route('employee_profile_leave_entry') }}">
                        <i class="bi bi-window-plus fs-2"></i>
                        <span class="menu-title ms-4">Employee Leave</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->

                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('employee_profile_ledger.*') ? 'active' : '' }}"
                        href="{{ route('employee_profile_ledger') }}">
                        <i class="bi bi-card-checklist fs-2"></i>
                        <span class="menu-title ms-4">Ledgers Details</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->


            </div>
        @else
            <!--begin::Menu-->
            <div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu"
                data-kt-menu="true" data-kt-menu-expand="false">

                <style>
                    /* NRB Blue Metronic-style menu */
                    .menu-link {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        padding: 0.75rem 1rem;
                        border-radius: 0.65rem;
                        font-weight: 500;
                        color: #1d1d1d;
                        transition: all 0.25s ease;
                        background-color: #2b5fd3;
                        /* background: linear-gradient(90deg, #1d439a 0%, #2b5fd3 100%); */
                    }

                    /* Hover state */
                    .menu-link:hover {
                        background-color: #0d47b0;
                        /* light blue hover background */
                        color: #dbe6ff;
                        /* NRB primary blue */
                    }

                    /* Active state */
                    .menu-link.active {
                        background: linear-gradient(90deg, #1d439a 0%, #2b5fd3 100%);
                        color: #ffffff;
                        /* white text for contrast */
                        box-shadow: 0 4px 12px rgba(29, 67, 154, 0.3);
                    }

                    /* Icon style */
                    .menu-icon {
                        width: 38px;
                        height: 38px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border-radius: 0.65rem;
                        background-color: #f2f3f8;
                        transition: all 0.25s ease;
                        font-size: 1.3rem;
                        color: #1d439a;
                    }

                    /* Hover and active icon color */
                    .menu-link:hover .menu-icon {
                        background-color: #dbe6ff;
                        color: #000000;
                    }

                    .menu-link.active .menu-icon {
                        background-color: rgba(255, 255, 255, 0.2);
                        color: #ffffff;
                    }

                    .menu-title {
                        font-size: 1rem;
                        letter-spacing: 0.2px;
                        color: #dbe6ff;
                    }

                    .menu-item>a {
                        margin: 0.15rem 0;
                    }

                    [data-kt-app-layout="dark-sidebar"] .app-sidebar .menu>.menu-item .menu-sub .menu-item .menu-link .menu-title {
                        color: #dbe6ff;
                    }

                    [data-kt-app-layout="dark-sidebar"] .app-sidebar {
                        background-color: #fff;
                        border-right: 0;
                        /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); */
                        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);

                    }
                </style>

                <!--begin:Menu Dashboards -->
                <div class="menu-item menu-accordion {{ request()->routeIs('dashboard') ? 'here show' : '' }}">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-fill fs-2"></i>
                        <span class="menu-title ms-4">Dashboards</span>
                        {{-- <span class="menu-arrow"></span> --}}
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->

                {{-- Add: General Setting item --}}
                @canany(['read company setting'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('emp_company*', 'emp_branch*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-gear fs-2"></i>
                            <span class="menu-title ms-4"> General Setting</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read company setting')
                                    <a class="menu-link {{ request()->routeIs('emp_company.*') ? 'active' : '' }}"
                                        href="{{ route('emp_company.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Company Setting</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                {{-- @can('read employee branch')
                                <a class="menu-link {{ request()->routeIs('emp_branch.*') ? 'active' : '' }}"
                                    href="{{ route('emp_branch.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Branch </span>
                                </a>
                            @endcan --}}
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                {{-- @can('read employee department')
                                <a class="menu-link {{ request()->routeIs('emp_department.*') ? 'active' : '' }}"
                                    href="{{ route('emp_department.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title"> Department</span>
                                </a>
                            @endcan --}}
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                {{-- @can('read employee designation')
                                <a class="menu-link {{ request()->routeIs('emp_designation.*') ? 'active' : '' }}"
                                    href="{{ route('emp_designation.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title"> Designation</span>
                                </a>
                            @endcan --}}
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: General Setting item --}}

                {{-- Add: Supplier Menu item --}}
                @can('read supplier')
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('suppliers*', 'supplier_ledgers*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-person-video2 fs-2"></i>
                            <span class="menu-title ms-4"> Supplier</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read supplier')
                                    <a class="menu-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"
                                        href="{{ route('suppliers.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Supplier</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                {{-- @can('read supplier ledger')
                                <a class="menu-link {{ request()->routeIs('supplier_ledgers.*') ? 'active' : '' }}"
                                    href="{{ route('supplier_ledgers.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Supplier Ledgers</span>
                                </a>
                            @endcan --}}
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcan
                {{-- End: Supplier Menu item --}}

                {{-- Add: Customer Menu item --}}
                @can('read customer')
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('customers*', 'customer_type*', 'customer_ledgers*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-person-vcard-fill fs-2"></i>
                            <span class="menu-title ms-4">Customer</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read customer type')
                                    <a class="menu-link {{ request()->routeIs('customer_type.*') ? 'active' : '' }}"
                                        href="{{ route('customer_type.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Customer Type</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read customer')
                                    <a class="menu-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                                        href="{{ route('customers.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Customer</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                {{-- @can('read customer ledger')
                                <a class="menu-link {{ request()->routeIs('customer_ledgers.*') ? 'active' : '' }}"
                                    href="{{ route('customer_ledgers.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Customer Ledgers</span>
                                </a>
                            @endcan --}}
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcan
                {{-- End: Customer Menu item --}}

                {{-- Add: Product item --}}
                @canany(['read product'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs(
                            'products*',
                            'product_type*',
                            'product_fragrance*',
                            'categories.*',
                            'sub_category*',
                            'brands*',
                            'colors*',
                            'sizes*',
                            'units*',
                        )
                            ? 'here show'
                            : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-bag-check fs-2"></i>
                            <span class="menu-title ms-4"> Product</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read product')
                                    <a class="menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                                        href="{{ route('products.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Product</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read product type')
                                    <a class="menu-link {{ request()->routeIs('product_type.index*') ? 'active' : '' }}"
                                        href="{{ route('product_type.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Type</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read category')
                                    <a class="menu-link {{ request()->routeIs('categories.index*') ? 'active' : '' }}"
                                        href="{{ route('categories.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Category</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read sub category')
                                    <a class="menu-link {{ request()->routeIs('sub_category.*') ? 'active' : '' }}"
                                        href="{{ route('sub_category.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sub Category</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read brand')
                                    <a class="menu-link {{ request()->routeIs('brands.*') ? 'active' : '' }}"
                                        href="{{ route('brands.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Brand</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read product fragrance')
                                    <a class="menu-link {{ request()->routeIs('product_fragrance.*') ? 'active' : '' }}"
                                        href="{{ route('product_fragrance.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Fragrance</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read color')
                                    <a class="menu-link {{ request()->routeIs('colors.*') ? 'active' : '' }}"
                                        href="{{ route('colors.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Color</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read size')
                                    <a class="menu-link {{ request()->routeIs('sizes.*') ? 'active' : '' }}"
                                        href="{{ route('sizes.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Size</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read unit')
                                    <a class="menu-link {{ request()->routeIs('units.*') ? 'active' : '' }}"
                                        href="{{ route('units.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Unit</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Product Menu item --}}

                {{-- Add: Product item --}}
                @canany(['read requisition'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('products*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-journal-text fs-2"></i>

                            <span class="menu-title ms-4"> Requisition</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">

                                <!--begin:Menu link-->
                                @can('read product requisition')
                                    <a class="menu-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                                        href="{{ route('product_requisition.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Requisition</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->



                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Product Menu item --}}

                {{-- Add: Product purchase item --}}
                @canany(['read purchase', 'read purchase report'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('purchase*', 'purchase_invoice_return_list', 'purchase_invoice_edit', 'purchase_invoice_list*', 'supplier_wise_purchase_list*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-box fs-2"></i>

                            <span class="menu-title ms-4"> Purchase</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read purchase')
                                    <a class="menu-link {{ request()->routeIs('purchase.*') ? 'active' : '' }}"
                                        href="{{ route('purchase.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Purchase</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                
                                @can('read purchase report')
                                    <a class="menu-link {{ request()->routeIs('purchase_invoice_list*', 'purchase_invoice_edit*', 'purchase_invoice_details*') ? 'active' : '' }}"
                                        href="{{ route('purchase_invoice_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Invoice Wise Purchase Report</span>
                                    </a>
                                    
                                    
                                                 <a class="menu-link {{ request()->routeIs('report.purchase.details*') ? 'active' : '' }}"
                                        href="{{ route('report.purchase.details') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Purchase Details Report</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                @can('read purchase report')
                                    <a class="menu-link {{ request()->routeIs('supplier_wise_purchase_list*') ? 'active' : '' }}"
                                        href="{{ route('supplier_wise_purchase_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Supplier Wise Purchase Register Report</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                @can('read purchase report')
                                    <a class="menu-link {{ request()->routeIs('purchase_invoice_return_list*') ? 'active' : '' }}"
                                        href="{{ route('purchase_invoice_return_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Purchase Return Report</span>
                                    </a>
                                @endcan
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Product purchase Menu item --}}

                {{-- Add: Product sales item --}}
                @canany(['read sales', 'read sales report', 'sales report datewise', 'item wise profit'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('sales*', 'sales_invoice_return_list', 'sales_invoice_return_details', 'sales_invoice_edit', 'item_wise_profit_list', 'invoice_wise_profit_list', 'item_wise_sales_list', 'sales_invoice_list*', 'customer_wise_sales_list*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-cart fs-2"></i>

                            <span class="menu-title ms-4"> Sales</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">

                                <!--begin:Menu link-->
                                @can('read sales')
                                    <a class="menu-link {{ request()->routeIs('sales.*') ? 'active' : '' }}"
                                        href="{{ route('sales.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Sales</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read sales report')
                                    <a class="menu-link {{ request()->routeIs('sales_invoice_list*', 'sales_invoice_edit*', 'sales_invoice_details*') ? 'active' : '' }}"
                                        href="{{ route('sales_invoice_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Invoice Wise Sales Reports</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read sales report')
                                    <a class="menu-link {{ request()->routeIs('sales_challan_list*', 'sales_challan_details*') ? 'active' : '' }}"
                                        href="{{ route('sales_challan_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Challan Wise Sales Reports</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                @can('read sales report')
                                    <a class="menu-link {{ request()->routeIs('sales_invoice_return_list*', 'sales_invoice_return_details*') ? 'active' : '' }}"
                                        href="{{ route('sales_invoice_return_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Invoice Wise Sales Return Reports</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                @can('read sales report datewise')
                                    <a class="menu-link {{ request()->routeIs('customer_wise_sales_list*') ? 'active' : '' }}"
                                        href="{{ route('customer_wise_sales_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Customer Wise Sales Reports</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                {{-- @can('read sales report datewise')
                                    <a class="menu-link {{ request()->routeIs('item_wise_sales_list*') ? 'active' : '' }}"
                                        href="{{ route('item_wise_sales_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Item Wise Sales Reports</span>
                                    </a>
                                @endcan --}}
                                @can('read sales details report')
                                    <a class="menu-link {{ request()->routeIs('read sales details report*') ? 'active' : '' }}"
                                        href="{{ route('report.sales.details') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sales Details Reports</span>
                                    </a>
                                @endcan
                                @can('read sales details report')
                                    <a class="menu-link {{ request()->routeIs('read sales details report*') ? 'active' : '' }}"
                                        href="{{ route('report.sales.summary') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sales Summary Reports</span>
                                    </a>
                                @endcan
                                
                                @can('read sales details report')
                                    <a class="menu-link {{ request()->routeIs('report.product-type.summary*') ? 'active' : '' }}"
                                        href="{{ route('report.product-type.summary') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sales Summary product type wise Reports</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read item wise profit')
                                    <a class="menu-link {{ request()->routeIs('item_wise_profit_list*') ? 'active' : '' }}"
                                        href="{{ route('item_wise_profit_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Item Wise Profit Reports</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read invoice wise profit')
                                    <a class="menu-link {{ request()->routeIs('invoice_wise_profit_list*') ? 'active' : '' }}"
                                        href="{{ route('invoice_wise_profit_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Invoice Wise Profit Reports</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                @can('read customer wise profit')
                                    <a class="menu-link {{ request()->routeIs('report.customer-item-profit*') ? 'active' : '' }}"
                                        href="{{ route('report.customer-item-profit') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Item & Customer Wise Profit Reports</span>
                                    </a>
                                @endcan

                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Product sales Menu item --}}

                {{-- Add: Service --}}
                @canany([
                    'read product service',
                    'write product service',
                    'create product service',
                    'read pending product
                    service',
                    'read complete product service',
                    ])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('product_services*', 'pending_product_services*', 'complete_product_services*', 'service_invoice*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-gear fs-2"></i>
                            <span class="menu-title ms-4"> Service</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read product service')
                                    <a class="menu-link {{ request()->routeIs('product_services') ? 'active' : '' }}"
                                        href="{{ route('product_services') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Services</span>
                                    </a>
                                @endcan
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read pending product service')
                                    <a class="menu-link {{ request()->routeIs('pending_product_services*') ? 'active' : '' }}"
                                        href="{{ route('pending_product_services') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Pending Product Services</span>
                                    </a>
                                @endcan
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read complete product service')
                                    <a class="menu-link {{ request()->routeIs('complete_product_services*') ? 'active' : '' }}"
                                        href="{{ route('complete_product_services') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Complete Product Services</span>
                                    </a>
                                @endcan
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Service --}}

                {{-- Add: Service --}}
                {{-- @canany(['read company setting'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('product_services*','pending_product_services*' ) ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-gear fs-2"></i>
                            <span class="menu-title ms-4"> Service</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read company setting')
                                    <a class="menu-link {{ request()->routeIs('product_services*') ? 'active' : '' }}"
                                        href="{{ route('product_services') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Services</span>
                                    </a>
                                @endcan
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read company setting')
                                    <a class="menu-link {{ request()->routeIs('pending_product_services*') ? 'active' : '' }}"
                                        href="{{ route('pending_product_services') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Pending Product Services</span>
                                    </a>
                                @endcan
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany --}}
                {{-- End: Service --}}

                

                {{-- Add: Damage Product Entry --}}

                <div data-kt-menu-trigger="click"
                    class="menu-item menu-accordion {{ request()->routeIs('damage*') ? 'here show' : '' }}">
                    <!--begin:Menu link-->

                    <span class="menu-link">
                        <i class="bi bi-trash fs-2"></i>
                        <span class="menu-title ms-4">Damage/Wastage</span>
                        <span class="menu-arrow"></span>
                    </span>


                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->

                            <a class="menu-link {{ request()->routeIs('damage.*') ? 'active' : '' }}"
                                href="{{ route('damage.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Damage/Wastage Product Entry</span>
                            </a>

                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->

                </div>

                {{-- End: Damage Product Entry --}}

                {{-- Add: Product Stock item --}}
                @canany(['read stock report'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs(
                            'stock_report.*',
                            'finish_good_wise_stock_report*',
                            'material_wise_stock_report*',
                            'item_wise_stock_report*',
                            'stock.report*',
                        )
                            ? 'here show'
                            : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-building fs-2"></i>

                            <span class="menu-title ms-4"> Product Stock</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                {{-- @can('read stock report')
                                <a class="menu-link {{ request()->routeIs('stock_report.*') ? 'active' : '' }}"
                                    href="{{ route('stock_report') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Today Stock Report</span>
                                </a>
                            @endcan --}}
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read stock report')
                                <a class="menu-link {{ request()->routeIs('stock.report*') ? 'active' : '' }}"
                                        href="{{ route('stock.report') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Stock Ledger Report</span>
                                    </a>
                                    <a class="menu-link {{ request()->routeIs('finish_good_wise_stock_report*') ? 'active' : '' }}"
                                        href="{{ route('finish_good_wise_stock_report') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Stock Report Date Wise</span>
                                    </a>
                                    
                                    <a class="menu-link {{ request()->routeIs('stock_report_simple_view*') ? 'active' : '' }}"
                                        href="{{ route('stock_report_simple_view') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Stock Report Current</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read stock report')
                                    <!--<a class="menu-link {{ request()->routeIs('material_wise_stock_report*') ? 'active' : '' }}"-->
                                    <!--    href="{{ route('material_wise_stock_report') }}">-->
                                    <!--    <span class="menu-bullet">-->
                                    <!--        <span class="bullet bullet-dot"></span>-->
                                    <!--    </span>-->
                                    <!--    <span class="menu-title">RAW Material Stock</span>-->
                                    <!--</a>-->
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read stock report')
                                    <a class="menu-link {{ request()->routeIs('item_wise_stock_report*') ? 'active' : '' }}"
                                        href="{{ route('item_wise_stock_report') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Item Wise Stock Ledger</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Product Menu item --}}

                {{-- Add: Product warehouse --}}
                @canany(['read warehouse'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('warehouse*', 'stock_transfer*', 'invoice_wise_stock_transfer_list*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-building fs-2"></i>

                            <span class="menu-title ms-4"> Warehouse</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                @can('read warehouse')
                                    <a class="menu-link {{ request()->routeIs('warehouse*') ? 'active' : '' }}"
                                        href="{{ route('warehouse.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Warehouse</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read warehouse')
                                    <a class="menu-link {{ request()->routeIs('stock_transfer*') ? 'active' : '' }}"
                                        href="{{ route('stock_transfer') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Warehouse Stock Transfer</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read warehouse')
                                    <a class="menu-link {{ request()->routeIs('invoice_wise_stock_transfer_list*') ? 'active' : '' }}"
                                        href="{{ route('invoice_wise_stock_transfer_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Warehouse Stock Transfer List</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Product warehouse --}}

                {{-- Add: Production Menu item --}}
                @canany([
                    'read billofmaterials',
                    'read requisition',
                    'read requisition list',
                    'read requisition approved
                    list',
                    ])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('cost_sheet*', 'product_order*', 'billofmaterials*', 'requisitions*', 'additional_requisition_add*', 'production.requisition_list*', 'production.requisition_approved_list*', 'finalproductions*', 'production.finalproduction_report*', 'finalproduction_report_search*', 'finish_product_receive', 'receive_invoice_list', 'raw_material_consume', 'raw_material_invoice_list', 'daily_production_entry') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-tools fs-2"></i>
                            <span class="menu-title">Production</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                {{-- @can('read cost sheet')
                                <a class="menu-link {{ request()->routeIs('cost_sheet.*') ? 'active' : '' }}"
                                    href="{{ route('cost_sheet.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Cost Sheet</span>
                                </a>
                            @endcan --}}
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                {{-- @can('read product order')
                            <a class="menu-link {{ request()->routeIs('product_order.*') ? 'active' : '' }}"
                                href="{{ route('product_order.index') }}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Product Order</span>
                            </a>
                            @endcan --}}
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read billofmaterials')
                                    <a class="menu-link {{ request()->routeIs('billofmaterials.*') ? 'active' : '' }}"
                                        href="{{ route('billofmaterials.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Bill of Materials</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                {{-- @can('read finalproductions')
                                <a class="menu-link {{ request()->routeIs('finalproductions.*') ? 'active' : '' }}"
                                    href="{{ route('finalproductions.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Requisition</span>
                                </a>
                            @endcan --}}
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read requisition')
                                    <a class="menu-link {{ request()->routeIs('additional_requisition_add*') ? 'active' : '' }}"
                                        href="{{ route('additional_requisition_add') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Additional Requisition</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read requisition')
                                    <a class="menu-link {{ request()->routeIs('requisitions.*') ? 'active' : '' }}"
                                        href="{{ route('requisitions.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Requisition Add</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                @can('read requisition list')
                                    <a class="menu-link {{ request()->routeIs('production.requisition_list*') ? 'active' : '' }}"
                                        href="{{ route('production.requisition_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Requisition Pending List</span>
                                    </a>
                                @endcan
                                @can('read requisition approved list')
                                    <a class="menu-link {{ request()->routeIs('production.requisition_approved_list*') ? 'active' : '' }}"
                                        href="{{ route('production.requisition_approved_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Requisition Final Approved List</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                {{-- @can('read finalproduction report') --}}
                                @can('read requisition')
                                    <a class="menu-link {{ request()->routeIs('production.finalproduction_report*') ? 'active' : '' }}"
                                        href="{{ route('production.finalproduction_report') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Requisition Stock Out Report</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                {{-- Finish product receive --}}
                                @can('create finish product receive')
                                    <a class="menu-link {{ request()->routeIs('finish_product_receive') ? 'active' : '' }}"
                                        href="{{ route('finish_product_receive') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Finish Product Receive</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                {{-- Finish product receive --}}
                                @can('read finish product receive')
                                    <a class="menu-link {{ request()->routeIs('receive_invoice_list') ? 'active' : '' }}"
                                        href="{{ route('receive_invoice_list') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Finish Product Receive Invoice List</span>
                                    </a>
                                @endcan
                                <!--end:Menu link-->


                                <!--begin:Menu link-->
                                {{-- Finish product receive --}}
                                {{-- @can('read requisition') --}}
                                <a class="menu-link {{ request()->routeIs('raw_material_consume') ? 'active' : '' }}"
                                    href="{{ route('raw_material_consume') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Raw Material Consumed</span>
                                </a>
                                {{-- @endcan --}}
                                <!--end:Menu link-->


                                <!--begin:Menu link-->
                                {{-- Finish product receive --}}
                                {{-- @can('read requisition') --}}
                                <a class="menu-link {{ request()->routeIs('raw_material_invoice_list') ? 'active' : '' }}"
                                    href="{{ route('raw_material_invoice_list') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Raw Material Consumed Invoice List</span>
                                </a>
                                {{-- @endcan --}}
                                <!--end:Menu link-->


                                <!--begin:Menu link-->
                                {{-- Daily Production Entry --}}
                                {{-- @can('read dailyproduction') --}}
                                <a class="menu-link {{ request()->routeIs('daily_production_entry') ? 'active' : '' }}"
                                    href="{{ route('daily_production_entry') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Daily Production Entry</span>
                                </a>
                                {{-- @endcan --}}
                                <!--end:Menu link-->


                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Production Menu item --}}

                {{-- Add: Finance Menu item --}}
                @canany(['read general ledger'])
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('journal_voucher', 'cash_book_ledger', 'cash_book_ledger_search', 'bank_book_ledger', 'bank_book_ledger_search', 'total_customer_receivable_list', 'total_supplier_payable_list', 'received_voucher*', 'payment_voucher*', 'finances.index*', 'accounts.index*', 'general_ledger*', 'summary_report', 'summary_report_full') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-currency-exchange fs-2"></i>


                            <span class="menu-title ms-4">Accounts</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">

                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('finances.index*') ? 'active' : '' }}"
                                    href="{{ route('finances.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Add Group</span>
                                </a>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('accounts.index*') ? 'active' : '' }}"
                                    href="{{ route('accounts.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Add Account</span>
                                </a>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('general_ledger*') ? 'active' : '' }}"
                                    href="{{ route('general_ledger') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">General Ledger</span>
                                </a>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('cash_book_ledger*') ? 'active' : '' }}"
                                    href="{{ route('cash_book_ledger') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Cash Book Ledger</span>
                                </a>
                                
                                <a class="menu-link {{ request()->routeIs('cash.closing*') ? 'active' : '' }}"
                                    href="{{ route('cash.closing') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Cash Closing</span>
                                </a>
                                <a class="menu-link {{ request()->routeIs('cash.summary.report*') ? 'active' : '' }}"
                                    href="{{ route('cash.summary.report') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Cash summary report</span>
                                </a>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('bank_book_ledger*') ? 'active' : '' }}"
                                    href="{{ route('bank_book_ledger') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Bank Book Ledger</span>
                                </a>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('total_customer_receivable_list*') ? 'active' : '' }}"
                                    href="{{ route('total_customer_receivable_list') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Total Customer Receivable List</span>
                                </a>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('total_supplier_payable_list*') ? 'active' : '' }}"
                                    href="{{ route('total_supplier_payable_list') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Total Supplier Payable List</span>
                                </a>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('journal_voucher*') ? 'active' : '' }}"
                                    href="{{ route('journal_voucher') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Journal Voucher</span>
                                </a>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('received_voucher*') ? 'active' : '' }}"
                                    href="{{ route('received_voucher') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Received Voucher</span>
                                </a>
                                <!--end:Menu link-->
                                <a class="menu-link {{ request()->routeIs('payment_voucher*') ? 'active' : '' }}"
                                    href="{{ route('payment_voucher') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Payment Voucher</span>
                                </a>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('summary_report') ? 'active' : '' }}"
                                    href="{{ route('summary_report') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Summary Report</span>
                                </a>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('summary_report_full') ? 'active' : '' }}"
                                    href="{{ route('summary_report_full') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Summary Report Full</span>
                                </a>
                                <!--end:Menu link-->

                                <a class="menu-link {{ request()->routeIs('report.income-expense-detail') ? 'active' : '' }}"
                                    href="{{ route('report.income-expense-detail') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Income & Expense</span>
                                </a>
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                @endcanany
                {{-- End: Finance Menu item --}}

               

                <!--begin:Menu item-->
                <!--<div class="menu-item pt-5">-->
                    <!--begin:Menu content-->
                <!--    <div class="menu-content">-->
                <!--        <span class="menu-heading fw-bold text-uppercase fs-7">Apps</span>-->
                <!--    </div>-->
                    <!--end:Menu content-->
                <!--</div>-->
                <!--end:Menu item-->

                @can('write user management')
                    <!--begin:Menu item-->
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('user-management.*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-person-fill-gear fs-2"></i>
                            <span class="menu-title ms-4">User Management</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}"
                                    href="{{ route('user-management.users.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Users</span>
                                </a>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('user-management.roles.*') ? 'active' : '' }}"
                                    href="{{ route('user-management.roles.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Roles</span>
                                </a>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <a class="menu-link {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}"
                                    href="{{ route('user-management.permissions.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Permissions</span>
                                </a>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endcan
                <!--end:Menu item-->

                {{-- Add: DB Backup Menu item --}}
                @can('write dbbackup')
                    <div
                        class="menu-item menu-accordion {{ request()->routeIs('our_backup_database.*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ request()->routeIs('our_backup_database') ? 'active' : '' }}"
                            href="{{ route('our_backup_database') }}">
                            <i class="bi bi-database-check fs-2"></i>
                            <span class="menu-title ms-4">Database Backup</span>
                            {{-- <span class="menu-arrow"></span> --}}
                        </a>
                        <!--end:Menu link-->
                    </div>

                    {{-- <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('dbbackups.*') ? 'here show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-database-check fs-2"></i>
                            <span class="menu-title ms-4">Database</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->

                                <a class="menu-link {{ request()->routeIs('dbbackups.index*') ? 'active' : '' }}"
                                    href="{{ route('dbbackups.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Database Backup</span>
                                </a>

                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div> --}}
                @endcan
                {{-- End: DB Backup Menu item --}}

            </div>
        @endrole
        <!--end::Menu-->
    </div>
    <!--end::Menu wrapper-->
</div>
<!--end::sidebar menu-->
