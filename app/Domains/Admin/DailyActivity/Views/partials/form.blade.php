<div class="form_area">

    <div class="daily_activity_top mb-26px">
        <div class="total_time_box">
            <span class="total_title">Total</span>
            <span class="total_time">N/A</span>
        </div>
    </div>


    <div class="activity_date_project mb-26px">
        <div class="activity_date_project_inner">
            <div class="activity_bg_area">
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label class="form-label">Reporting Date</label>
                            <input type="text"
                                id="report_date"
                                name="report_date"
                                class="form-control"
                                placeholder="Select Date Range"
                                readonly
                                required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group select2_parent mb-0">
                            <label class="form-label">Projects</label>

                            <select name="project_id"
                                    id="project_id"
                                    class="form-control select2_field user_role_select2 default_select outline_gray"
                                    required>
                                <option value="">Select Project</option>

                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}">
                                        {{ $project->title }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <div class="work_log_area w-100 mb-26px">

        <div class="work_log_top">

            <h2 class="mb-0">Work Log</h2>

            <div class="dropdown">

                {{-- <button class="btn btn-secondary dropdown-toggle"
                        type="button"
                        id="dropdownMenuButton1"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                    <!-- SVG (UNCHANGED) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="13" viewBox="0 0 16 13" fill="none">
                        <path d="M15.5292 10.3528H11.7645C11.6397 10.3528 11.52 10.3032 11.4318 10.215C11.3435 10.1267 11.2939 10.007 11.2939 9.8822C11.2939 9.7574 11.3435 9.6377 11.4318 9.54945C11.52 9.4612 11.6397 9.41162 11.7645 9.41162H15.5292C15.654 9.41162 15.7737 9.4612 15.862 9.54945C15.9502 9.6377 15.9998 9.7574 15.9998 9.8822C15.9998 10.007 15.9502 10.1267 15.862 10.215C15.7737 10.3032 15.654 10.3528 15.5292 10.3528Z" fill="white"/>
                        <path d="M13.6464 12.2351C13.5216 12.2351 13.4019 12.1855 13.3136 12.0973C13.2254 12.009 13.1758 11.8893 13.1758 11.7645V7.99988C13.1758 7.87507 13.2254 7.75538 13.3136 7.66713C13.4019 7.57888 13.5216 7.5293 13.6464 7.5293C13.7712 7.5293 13.8909 7.57888 13.9791 7.66713C14.0674 7.75538 14.1169 7.87507 14.1169 7.99988V11.7645C14.1169 11.8893 14.0674 12.009 13.9791 12.0973C13.8909 12.1855 13.7712 12.2351 13.6464 12.2351Z" fill="white"/>
                        <path d="M15.5293 4.70581H0.470584C0.345777 4.70581 0.226082 4.65623 0.137831 4.56798C0.0495793 4.47973 0 4.36004 0 4.23523C0 4.11042 0.0495793 3.99073 0.137831 3.90248C0.226082 3.81423 0.345777 3.76465 0.470584 3.76465H15.5293C15.6541 3.76465 15.7738 3.81423 15.862 3.90248C15.9503 3.99073 15.9998 4.11042 15.9998 4.23523C15.9998 4.36004 15.9503 4.47973 15.862 4.56798C15.7738 4.65623 15.6541 4.70581 15.5293 4.70581Z" fill="white"/>
                        <path d="M15.5293 0.941165H0.470584C0.345777 0.941165 0.226082 0.891585 0.137831 0.803334C0.0495793 0.715083 0 0.595388 0 0.470582C0 0.345776 0.0495793 0.226082 0.137831 0.13783C0.226082 0.0495792 0.345777 0 0.470584 0H15.5293C15.6541 0 15.7738 0.0495792 15.862 0.13783C15.9503 0.226082 15.9998 0.345776 15.9998 0.470582C15.9998 0.595388 15.9503 0.715083 15.862 0.803334C15.7738 0.891585 15.6541 0.941165 15.5293 0.941165Z" fill="white"/>
                        <path d="M8.94109 8.47046H0.470584C0.345777 8.47046 0.226082 8.42088 0.137831 8.33263C0.0495793 8.24438 0 8.12469 0 7.99988C0 7.87507 0.0495793 7.75538 0.137831 7.66713C0.226082 7.57888 0.345777 7.5293 0.470584 7.5293H8.94109C9.0659 7.5293 9.18559 7.57888 9.27384 7.66713C9.3621 7.75538 9.41167 7.87507 9.41167 7.99988C9.41167 8.12469 9.3621 8.24438 9.27384 8.33263C9.18559 8.42088 9.0659 8.47046 8.94109 8.47046Z" fill="white"/>
                        <path d="M8.94109 12.2351H0.470584C0.345777 12.2351 0.226082 12.1855 0.137831 12.0973C0.0495793 12.009 0 11.8893 0 11.7645C0 11.6397 0.0495793 11.52 0.137831 11.4318C0.226082 11.3435 0.345777 11.2939 0.470584 11.2939H8.94109C9.0659 11.2939 9.18559 11.3435 9.27384 11.4318C9.3621 11.52 9.41167 11.6397 9.41167 11.7645C9.41167 11.8893 9.3621 12.009 9.27384 12.0973C9.18559 12.1855 9.0659 12.2351 8.94109 12.2351Z" fill="white"/>
                    </svg>

                    Select Category
                </button> --}}

                {{-- <ul class="dropdown-menu dropdown-menu-end" style="max-height: 300px; overflow-y: auto;">
                    @foreach($categories as $category)

                        <li>
                            <a href="#"
                            class="dropdown-item add-category"
                            data-id="{{ $category->id }}"
                            data-name="{{ $category->name }}">
                                {{ $category->name }}
                            </a>
                        </li>

                        @if($category->children && $category->children->count())

                            @foreach($category->children as $child)

                                <li style="">
                                    <a href="#"
                                    class="dropdown-item add-category"
                                    data-id="{{ $child->id }}"
                                    data-name="{{ $child->name }}">
                                        {{ $child->name }}
                                    </a>
                                </li>

                            @endforeach

                        @endif

                    @endforeach
                </ul> --}}

                {{-- <select class="form-control select2_category default_select outline_gray" name="category_id">
                        <option value="">       
                            
                    Select Category
                </option>

                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }}
                        </option>

                        @if($cat->children && $cat->children->count())
                            @foreach($cat->children as $child)
                                <option value="{{ $child->id }}">
                                    {{ $child->name }}
                                </option>
                            @endforeach
                        @endif
                    @endforeach
                </select> --}}

                <select class="form-control select2_category add-category default_select outline_gray" name="category_id">
                    <option value="">Select Category</option>

                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }}
                        </option>

                        @if($cat->children && $cat->children->count())
                            @foreach($cat->children as $child)
                                <option value="{{ $child->id }}">
                                    {{ $child->name }}
                                </option>
                            @endforeach
                        @endif
                    @endforeach
                </select>

            </div>

        </div>


        <div class="work_log_result" id="work_log_result">


            <!-- ITEM 0 -->
            <div class="work_log_item">

                <div class="work_log_item_top">
                    <div class="work_log_item_left">
                        <span class="work_log_title blue_text">Development</span>
                        <span class="work_log_time">4.5 hrs</span>
                    </div>

                    <button type="button" class="work_item_delete">
                        <!-- SVG unchanged -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                            <path d="M7.21951 1.17073C6.4558 1.17073 5.80457 1.65856 5.56322 2.34141C5.45548 2.64622 5.12105 2.80599 4.81623 2.69825C4.51142 2.59051 4.35166 2.25608 4.4594 1.95127C4.86091 0.81529 5.94427 0 7.21951 0C8.49483 0 9.57815 0.81529 9.97971 1.95127C10.0874 2.25608 9.92765 2.59051 9.62287 2.69825C9.31801 2.80599 8.98357 2.64622 8.87586 2.34141C8.63454 1.65856 7.98322 1.17073 7.21951 1.17073Z" fill="#cfb7b9"/>
                            <path d="M0 3.70744C0 3.38415 0.26208 3.12207 0.585366 3.12207H13.8537C14.177 3.12207 14.4391 3.38415 14.4391 3.70744C14.4391 4.03072 14.177 4.2928 13.8537 4.2928H0.585366C0.26208 4.2928 0 4.03072 0 3.70744Z" fill="#cfb7b9"/>
                            <path d="M2.47023 5.61969C2.44873 5.29712 2.1698 5.05306 1.84723 5.07456C1.52466 5.09606 1.28059 5.37499 1.3021 5.69757L1.66382 11.1233C1.73054 12.1245 1.78444 12.9332 1.91086 13.5678C2.04229 14.2275 2.26584 14.7786 2.72758 15.2106C3.1893 15.6426 3.75403 15.8289 4.42107 15.9162C5.06266 16.0001 5.87318 16.0001 6.87657 16.0001H7.56246C8.56586 16.0001 9.37632 16.0001 10.018 15.9162C10.685 15.8289 11.2497 15.6426 11.7115 15.2106C12.1732 14.7786 12.3967 14.2275 12.5282 13.5678C12.6545 12.9332 12.7085 12.1245 12.7752 11.1233L13.1369 5.69757C13.1584 5.37499 12.9143 5.09606 12.5918 5.07456C12.2692 5.05306 11.9902 5.29712 11.9688 5.61969L11.6098 11.0043C11.5397 12.0564 11.4896 12.7883 11.38 13.339C11.2735 13.8733 11.125 14.156 10.9116 14.3557C10.6982 14.5553 10.4062 14.6847 9.86607 14.7554C9.30927 14.8282 8.57562 14.8294 7.52133 14.8294H6.9177C5.86342 14.8294 5.12972 14.8282 4.57292 14.7554C4.03282 14.6847 3.7408 14.5553 3.5274 14.3557C3.314 14.156 3.16545 13.8733 3.05903 13.339C2.94932 12.7883 2.89935 12.0564 2.82922 11.0043L2.47023 5.61969Z" fill="#cfb7b9"/>
                            <path d="M5.20978 7.02736C5.53147 6.9952 5.81828 7.2299 5.85051 7.55161L6.24076 11.4541C6.27291 11.7757 6.03822 12.0626 5.71651 12.0948C5.39484 12.1269 5.10797 11.8922 5.07581 11.5705L4.68557 7.66806C4.65339 7.34642 4.8881 7.05952 5.20978 7.02736Z" fill="#cfb7b9"/>
                            <path d="M9.75346 7.66806C9.78561 7.34642 9.55092 7.05952 9.22921 7.02736C8.90757 6.9952 8.62066 7.2299 8.5885 7.55161L8.19826 11.4541C8.1661 11.7757 8.4008 12.0626 8.72251 12.0948C9.04415 12.1269 9.33098 11.8922 9.36321 11.5705L9.75346 7.66806Z" fill="#cfb7b9"/>
                        </svg>
                    </button>
                </div>

                <div class="work_log_item_body">

                    <input type="hidden" name="logs[0][category_id]" value="1">

                    <div class="work_log_itemRow">

                        <div class="work_log_input">
                            <input type="text"
                                   name="logs[0][task_name]"
                                   class="form-control"
                                   placeholder="Enter you task">
                        </div>

                        <div class="work_log_hours">
                            <select name="logs[0][hours]" class="form-control task-hours select2_time default_select outline_gray min-w-auto bg-light-theme arrow_none">
                                <option value="">Select Time</option>

                                @for ($h = 0; $h <= 12; $h++)
                                    @for ($m = 0; $m < 60; $m++)

                                        <option value="{{ sprintf('%02d:%02d', $h, $m) }}">
                                            {{ sprintf('%02d:%02d', $h, $m) }}
                                        </option>

                                    @endfor
                                @endfor
                            </select>

                            <span class="work_log_timeInfo">H</span>
                        </div>

                        <div class="work_log_close">
                            <button type="button" class="work_log_cancel">
                                <!-- SVG unchanged -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <g clip-path="url(#clip0_2127_5)">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.256282 0.256282C0.59799 -0.0854272 1.15201 -0.0854272 1.49372 0.256282L7 5.76256L12.5063 0.256282C12.848 -0.0854272 13.402 -0.0854272 13.7437 0.256282C14.0854 0.59799 14.0854 1.15201 13.7437 1.49372L8.23744 7L13.7437 12.5063C14.0854 12.848 14.0854 13.402 13.7437 13.7437C13.402 14.0854 12.848 14.0854 12.5063 13.7437L7 8.23744L1.49372 13.7437C1.15201 14.0854 0.59799 14.0854 0.256282 13.7437C-0.0854272 13.402 -0.0854272 12.848 0.256282 12.5063L5.76256 7L0.256282 1.49372C-0.0854272 1.15201 -0.0854272 0.59799 0.256282 0.256282Z" fill="#cfb7b9"/>
                                    </g>
                                </svg>
                            </button>
                        </div>

                    </div>

                     <div class="new_task_block">
                        {{-- <button type="button" class="new_task_addBtn"> --}}
                            <button type="button"  class="new_task_addBtn"  data-category-id="1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <g clip-path="url(#clip0_402_25)">
                                    <path d="M13.4531 6.45312H7.54688V0.546875C7.54688 0.244836 7.30204 0 7 0C6.69796 0 6.45312 0.244836 6.45312 0.546875V6.45312H0.546875C0.244836 6.45312 0 6.69796 0 7C0 7.30204 0.244836 7.54688 0.546875 7.54688H6.45312V13.4531C6.45312 13.7552 6.69796 14 7 14C7.30204 14 7.54688 13.7552 7.54688 13.4531V7.54688H13.4531C13.7552 7.54688 14 7.30204 14 7C14 6.69796 13.7552 6.45312 13.4531 6.45312Z" fill="white" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_402_25">
                                        <rect width="14" height="14" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                            Add Task
                        </button>
                    </div>

                </div>
            </div>


            <!-- ITEM 1 -->
            {{-- <div class="work_log_item">

                <div class="work_log_item_top">
                    <div class="work_log_item_left">
                        <span class="work_log_title red_text">Bug Fixing</span>
                        <span class="work_log_time">4.5 hrs</span>
                    </div>

                   <button type="button" class="work_item_delete">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                            <path d="M7.21951 1.17073C6.4558 1.17073 5.80457 1.65856 5.56322 2.34141C5.45548 2.64622 5.12105 2.80599 4.81623 2.69825C4.51142 2.59051 4.35166 2.25608 4.4594 1.95127C4.86091 0.81529 5.94427 0 7.21951 0C8.49483 0 9.57815 0.81529 9.97971 1.95127C10.0874 2.25608 9.92765 2.59051 9.62287 2.69825C9.31801 2.80599 8.98357 2.64622 8.87586 2.34141C8.63454 1.65856 7.98322 1.17073 7.21951 1.17073Z" fill="#cfb7b9" />
                            <path d="M0 3.70744C0 3.38415 0.26208 3.12207 0.585366 3.12207H13.8537C14.177 3.12207 14.4391 3.38415 14.4391 3.70744C14.4391 4.03072 14.177 4.2928 13.8537 4.2928H0.585366C0.26208 4.2928 0 4.03072 0 3.70744Z" fill="#cfb7b9" />
                            <path d="M2.47023 5.61969C2.44873 5.29712 2.1698 5.05306 1.84723 5.07456C1.52466 5.09606 1.28059 5.37499 1.3021 5.69757L1.66382 11.1233C1.73054 12.1245 1.78444 12.9332 1.91086 13.5678C2.04229 14.2275 2.26584 14.7786 2.72758 15.2106C3.1893 15.6426 3.75403 15.8289 4.42107 15.9162C5.06266 16.0001 5.87318 16.0001 6.87657 16.0001H7.56246C8.56586 16.0001 9.37632 16.0001 10.018 15.9162C10.685 15.8289 11.2497 15.6426 11.7115 15.2106C12.1732 14.7786 12.3967 14.2275 12.5282 13.5678C12.6545 12.9332 12.7085 12.1245 12.7752 11.1233L13.1369 5.69757C13.1584 5.37499 12.9143 5.09606 12.5918 5.07456C12.2692 5.05306 11.9902 5.29712 11.9688 5.61969L11.6098 11.0043C11.5397 12.0564 11.4896 12.7883 11.38 13.339C11.2735 13.8733 11.125 14.156 10.9116 14.3557C10.6982 14.5553 10.4062 14.6847 9.86607 14.7554C9.30927 14.8282 8.57562 14.8294 7.52133 14.8294H6.9177C5.86342 14.8294 5.12972 14.8282 4.57292 14.7554C4.03282 14.6847 3.7408 14.5553 3.5274 14.3557C3.314 14.156 3.16545 13.8733 3.05903 13.339C2.94932 12.7883 2.89935 12.0564 2.82922 11.0043L2.47023 5.61969Z" fill="#cfb7b9" />
                            <path d="M5.20978 7.02736C5.53147 6.9952 5.81828 7.2299 5.85051 7.55161L6.24076 11.4541C6.27291 11.7757 6.03822 12.0626 5.71651 12.0948C5.39484 12.1269 5.10797 11.8922 5.07581 11.5705L4.68557 7.66806C4.65339 7.34642 4.8881 7.05952 5.20978 7.02736Z" fill="#cfb7b9" />
                            <path d="M9.75346 7.66806C9.78561 7.34642 9.55092 7.05952 9.22921 7.02736C8.90757 6.9952 8.62066 7.2299 8.5885 7.55161L8.19826 11.4541C8.1661 11.7757 8.4008 12.0626 8.72251 12.0948C9.04415 12.1269 9.33098 11.8922 9.36321 11.5705L9.75346 7.66806Z" fill="#cfb7b9" />
                        </svg>
                    </button>
                </div>

                <div class="work_log_item_body">

                    <input type="hidden" name="logs[1][category_id]" value="2">

                    <div class="work_log_itemRow">

                        <div class="work_log_input">
                            <input type="text"
                                   name="logs[1][task_name]"
                                   class="form-control"
                                   placeholder="Enter you task">
                        </div>

                        <div class="work_log_hours">
                            <input type="text"
                                   name="logs[1][hours]"
                                   class="form-control"
                                   placeholder="Time">
                            <span class="work_log_timeInfo">H</span>
                        </div>

                        <div class="work_log_close">
                                               <button type="button" class="work_log_cancel">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <g clip-path="url(#clip0_2127_5)">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.256282 0.256282C0.59799 -0.0854272 1.15201 -0.0854272 1.49372 0.256282L7 5.76256L12.5063 0.256282C12.848 -0.0854272 13.402 -0.0854272 13.7437 0.256282C14.0854 0.59799 14.0854 1.15201 13.7437 1.49372L8.23744 7L13.7437 12.5063C14.0854 12.848 14.0854 13.402 13.7437 13.7437C13.402 14.0854 12.848 14.0854 12.5063 13.7437L7 8.23744L1.49372 13.7437C1.15201 14.0854 0.59799 14.0854 0.256282 13.7437C-0.0854272 13.402 -0.0854272 12.848 0.256282 12.5063L5.76256 7L0.256282 1.49372C-0.0854272 1.15201 -0.0854272 0.59799 0.256282 0.256282Z" fill="#cfb7b9" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_2127_5">
                                            <rect width="14" height="14" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</div>
<input type="hidden" name="user_id" value="{{ auth()->user()->id ?? '' }}">
<div class="card-footer">
    <div class="form_btn d-flex gap-2 justify-content-end p-0">
        <button type="button" class="def-btn" data-bs-dismiss="modal">
            Close
        </button>
        <button type="submit" class="submitBtn fill-btn">
            Save
        </button>
    </div>

</div>


<script>
$(document).ready(function () {
    $('#report_date').daterangepicker({
        parentEl: '.modal',
        autoUpdateInput: false,
        singleDatePicker: true,
        showDropdowns: true,

        locale: {
            format: 'DD-MMMM-YYYY', // 27-April-2026
            cancelLabel: 'Clear'
        },

        minDate: moment().subtract(1, 'days'),
        maxDate: moment(),
        startDate: moment()
    });

    $('#report_date').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(
            picker.startDate.format('DD-MMMM-YYYY')
        );
    });

    $('#report_date').on('cancel.daterangepicker', function() {
        $(this).val('');
    });
});
</script>
