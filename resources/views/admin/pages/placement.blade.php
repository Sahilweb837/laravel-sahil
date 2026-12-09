{{-- ============================================================
     PLACEMENT PORTAL & PLACED STUDENTS MANAGER
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <div>
            <h2><i class="fa-solid fa-briefcase" style="color: var(--primary-color);"></i> Placement &amp; Candidate Applications Manager</h2>
            <p style="margin:4px 0 0;font-size:0.84rem;color:#64748b;">Manage Wall of Fame placed alumni, candidate applications from /lms/placement, and direct student enrollments.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <a href="{{ url('/lms/placement') }}" target="_blank" class="btn-action-top" style="text-decoration:none;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
            </a>
            <button type="button" class="btn-publish" onclick="openAddPlacedStudentModal()">
                <i class="fa-solid fa-user-plus"></i> Add Placed Student
            </button>
        </div>
    </div>

    @php
        $totalPlaced = $placedStudentsList->count();
        $totalApps = $placementApplications->count();
        $shortlistedApps = $placementApplications->whereIn('status', ['shortlisted', 'interview_scheduled', 'placed'])->count();
        $submittedApps = $placementApplications->where('status', 'submitted')->count();
    @endphp

    {{-- Stats Grid --}}
    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon stat-purple"><i class="fa-solid fa-user-graduate"></i></div>
            <div class="stat-details">
                <h3>{{ $totalPlaced }}</h3>
                <p>Placed Alumni (Wall of Fame)</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-orange"><i class="fa-solid fa-file-signature"></i></div>
            <div class="stat-details">
                <h3>{{ $totalApps }}</h3>
                <p>Total Placement Applications</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-teal"><i class="fa-solid fa-handshake"></i></div>
            <div class="stat-details">
                <h3 style="color:#059669;">{{ $shortlistedApps }}</h3>
                <p>Shortlisted / In Interviews</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-indigo" style="background:rgba(255,85,50,0.1);color:#ff5532;"><i class="fa-solid fa-award"></i></div>
            <div class="stat-details">
                <h3 style="color:#ff5532;">₹12.5 LPA</h3>
                <p>Highest CTC Secured</p>
            </div>
        </div>
    </div>

    {{-- Segment Switcher Tabs --}}
    <div style="display:flex;gap:8px;margin-bottom:20px;border-bottom:2px solid #e2e8f0;padding-bottom:12px;">
        <button type="button" id="btnPlacementAppsSubTab" onclick="switchPlacementSubTab('apps')" class="btn-action-top active" style="font-weight:750;">
            <i class="fa-solid fa-inbox"></i> Candidate Applications ({{ $totalApps }})
        </button>
        <button type="button" id="btnPlacedStudentsSubTab" onclick="switchPlacementSubTab('students')" class="btn-action-top" style="font-weight:750;">
            <i class="fa-solid fa-award"></i> Wall of Fame Placed Students ({{ $totalPlaced }})
        </button>
    </div>

    {{-- ============================================================
         SECTION 1: PLACEMENT CANDIDATE APPLICATIONS
         ============================================================ --}}
    <div id="placementAppsSection" style="display: block;">
        <div class="blogs-table-card">
            <div class="crud-toolbar">
                <div style="position: relative; flex: 1; min-width: 220px; max-width: 360px;">
                    <i class="fa-solid fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none;"></i>
                    <input type="text" id="appSearchInput" class="crud-search" placeholder="Search applicant name, email, phone..." onkeyup="filterApplications()">
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <select id="appStatusFilter" class="crud-filter-select" onchange="filterApplications()">
                        <option value="">All Application Statuses</option>
                        <option value="submitted">Submitted / New</option>
                        <option value="shortlisted">Shortlisted</option>
                        <option value="interview_scheduled">Interview Scheduled</option>
                        <option value="placed">Placed</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>

            <div id="applicationsTableBody">
                @forelse($placementApplications as $app)
                    @php
                        $st = strtolower($app->status ?? 'submitted');
                        $badgeBg = '#f1f5f9';
                        $badgeColor = '#475569';
                        if ($st === 'submitted') { $badgeBg = '#eff6ff'; $badgeColor = '#1d4ed8'; }
                        elseif ($st === 'shortlisted') { $badgeBg = '#fef3c7'; $badgeColor = '#b45309'; }
                        elseif ($st === 'interview_scheduled') { $badgeBg = '#ede9fe'; $badgeColor = '#6d28d9'; }
                        elseif ($st === 'placed') { $badgeBg = '#f0fdf4'; $badgeColor = '#15803d'; }
                        elseif ($st === 'rejected') { $badgeBg = '#fef2f2'; $badgeColor = '#b91c1c'; }
                    @endphp
                    <div class="blog-row-item app-row"
                         data-name="{{ strtolower($app->full_name) }}"
                         data-email="{{ strtolower($app->email) }}"
                         data-phone="{{ strtolower($app->phone) }}"
                         data-role="{{ strtolower($app->target_role ?? '') }}"
                         data-status="{{ $st }}"
                         style="padding: 18px 20px; gap: 16px; border-bottom: 1px solid #f1f5f9;">

                        {{-- Candidate Info --}}
                        <div style="display: flex; align-items: flex-start; gap: 14px; flex: 1.2; min-width: 280px;">
                            <div style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.15rem; flex-shrink: 0; box-shadow: 0 4px 12px rgba(59,130,246,0.25);">
                                {{ strtoupper(substr($app->full_name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight: 750; font-size: 0.98rem; color: var(--text-main); display: flex; align-items: center; gap: 8px; flex-wrap:wrap;">
                                    <span>{{ $app->full_name }}</span>
                                    <span style="font-size: 0.72rem; padding: 2px 8px; border-radius: 99px; background: {{ $badgeBg }}; color: {{ $badgeColor }}; font-weight: 800; text-transform:uppercase;">
                                        {{ str_replace('_', ' ', $st) }}
                                    </span>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center; gap: 10px; margin-top: 4px; flex-wrap: wrap;">
                                    <span><i class="fa-solid fa-envelope" style="color:#64748b;"></i> {{ $app->email }}</span>
                                    <span><i class="fa-solid fa-phone" style="color:#64748b;"></i> {{ $app->phone }}</span>
                                    @if(!empty($app->location))
                                        <span><i class="fa-solid fa-location-dot" style="color:#64748b;"></i> {{ $app->location }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Track & Qualification --}}
                        <div style="flex: 1; min-width: 180px;">
                            <div style="font-size: 0.86rem; font-weight: 700; color: #1e293b;">
                                <i class="fa-solid fa-graduation-cap" style="color:var(--primary-color);margin-right:4px;"></i>
                                {{ $app->target_role ?: '100% Placement Track' }}
                            </div>
                            <div style="font-size: 0.78rem; color: #64748b; margin-top: 3px;">
                                <span>Qual: {{ $app->highest_qualification ?: 'Graduate / Pursuing' }}</span>
                                <span style="margin-left:6px;font-weight:600;color:#059669;">• {{ ucfirst($app->preferred_track ?? 'online') }}</span>
                            </div>
                            @if(!empty($app->notes))
                                <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 3px; max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $app->notes }}">
                                    Note: {{ $app->notes }}
                                </div>
                            @endif
                        </div>

                        {{-- Status & Actions --}}
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            {{-- Change Status Form --}}
                            <form method="POST" action="{{ route('admin.placement.application.status', $app->id) }}" style="margin:0;">
                                @csrf
                                <select name="status" onchange="this.form.submit()" style="padding: 6px 10px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.78rem; font-weight: 650; color: #334155; background: #fff; cursor: pointer;">
                                    <option value="submitted" {{ $st === 'submitted' ? 'selected' : '' }}>Submitted</option>
                                    <option value="shortlisted" {{ $st === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                    <option value="interview_scheduled" {{ $st === 'interview_scheduled' ? 'selected' : '' }}>Interview Scheduled</option>
                                    <option value="placed" {{ $st === 'placed' ? 'selected' : '' }}>Placed 🎉</option>
                                    <option value="rejected" {{ $st === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </form>

                            {{-- Enroll Student Button --}}
                            <form method="POST" action="{{ route('admin.placement.application.enroll', $app->id) }}" style="margin:0;" onsubmit="return confirm('Enroll {{ addslashes($app->full_name) }} into LMS course portal?');">
                                @csrf
                                <button type="submit" class="btn-action-top" style="padding: 6px 12px; font-size: 0.78rem; background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;" title="Auto-enroll candidate in active LMS course">
                                    <i class="fa-solid fa-user-check"></i> Enroll in LMS
                                </button>
                            </form>

                            {{-- Delete Application --}}
                            <form method="POST" action="{{ route('admin.placement.application.destroy', $app->id) }}" style="margin:0;" onsubmit="return confirm('Delete application for {{ addslashes($app->full_name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-top" style="padding: 6px 10px; font-size: 0.78rem; color: #ef4444; border-color: #fecaca;" title="Delete Application">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div style="padding: 40px; text-align: center; color: #64748b;">
                        <i class="fa-solid fa-inbox" style="font-size: 2.2rem; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                        <p style="font-weight: 650; font-size: 1rem; margin: 0 0 6px;">No placement candidate applications yet</p>
                        <p style="font-size: 0.85rem; margin: 0;">Applications submitted via <a href="{{ url('/lms/placement') }}" target="_blank" style="color:var(--primary-color);">/lms/placement</a> will automatically appear here with complete candidate details.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ============================================================
         SECTION 2: WALL OF FAME PLACED STUDENTS
         ============================================================ --}}
    <div id="placedStudentsSection" style="display: none;">
        <div class="blogs-table-card">
            <div class="crud-toolbar">
                <div style="position: relative; flex: 1; min-width: 220px; max-width: 360px;">
                    <i class="fa-solid fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none;"></i>
                    <input type="text" id="placedSearchInput" class="crud-search" placeholder="Search placed alumni by name, company, role..." onkeyup="filterPlacedStudents()">
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <button type="button" class="btn-publish" onclick="openAddPlacedStudentModal()">
                        <i class="fa-solid fa-plus"></i> Add New Placed Student
                    </button>
                </div>
            </div>

            <div id="placedStudentsTableBody">
                @forelse($placedStudentsList as $student)
                    <div class="blog-row-item placed-row"
                         data-name="{{ strtolower($student->name) }}"
                         data-company="{{ strtolower($student->company_name) }}"
                         data-role="{{ strtolower($student->role) }}"
                         data-batch="{{ strtolower($student->batch ?? '') }}"
                         style="padding: 18px 20px; gap: 16px; border-bottom: 1px solid #f1f5f9;">

                        {{-- Student Avatar & Details --}}
                        <div style="display: flex; align-items: center; gap: 14px; flex: 1.2; min-width: 280px;">
                            <img height="90" width="90" src="{{ $student->student_image_url }}" alt="{{ $student->name }}" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid #ff5532; box-shadow: 0 4px 10px rgba(0,0,0,0.1); flex-shrink: 0;" onerror="this.src='{{ asset('images/abhishek.webp') }}'">
                            <div>
                                <div style="font-weight: 750; font-size: 0.98rem; color: var(--text-main); display:flex; align-items:center; gap:8px;">
                                    <span>{{ $student->name }}</span>
                                    @if($student->is_featured)
                                        <span style="font-size: 0.7rem; padding: 2px 7px; border-radius: 99px; background: #fef3c7; color: #b45309; font-weight: 800;">FEATURED</span>
                                    @endif
                                </div>
                                <div style="font-size: 0.82rem; color: #ff5532; font-weight: 650; margin-top: 2px;">
                                    {{ $student->role }}
                                </div>
                                <div style="font-size: 0.75rem; color: #64748b; margin-top: 2px;">
                                    {{ $student->course_name ?: 'Full Stack Web Development' }} • {{ $student->batch ?: date('Y') . ' Batch' }}
                                </div>
                            </div>
                        </div>

                        {{-- Company & Package --}}
                        <div style="flex: 1; min-width: 180px; display:flex; align-items:center; gap:12px;">
                            <img height="1129" width="2534" src="{{ $student->company_logo_url }}" alt="{{ $student->company_name }}" style="width: 36px; height: 36px; object-fit: contain; border-radius: 8px; background: #fff; padding: 3px; border: 1px solid #e2e8f0;" onerror="this.src='{{ asset('images/logo.webp') }}'">
                            <div>
                                <div style="font-weight: 750; font-size: 0.9rem; color: #1e293b;">
                                    {{ $student->company_name }}
                                </div>
                                <div style="display:inline-block; margin-top:3px; padding: 2px 8px; border-radius: 6px; background: #ecfdf5; color: #047857; font-size: 0.78rem; font-weight: 800;">
                                    <i class="fa-solid fa-indian-rupee-sign" style="font-size:0.7rem;"></i> {{ $student->package_ctc }}
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <button type="button" class="btn-action-top" onclick="openEditPlacedStudentModal({{ $student->id }})" title="Edit Details">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <form method="POST" action="{{ route('admin.placement.student.destroy', $student->id) }}" style="margin:0;" onsubmit="return confirm('Remove {{ addslashes($student->name) }} from placed students?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-top" style="color: #ef4444; border-color: #fecaca;" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div style="padding: 40px; text-align: center; color: #64748b;">
                        <i class="fa-solid fa-award" style="font-size: 2.2rem; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                        <p style="font-weight: 650; font-size: 1rem; margin: 0 0 6px;">No placed students in the database yet</p>
                        <button type="button" class="btn-publish" onclick="openAddPlacedStudentModal()" style="margin-top: 10px;">
                            <i class="fa-solid fa-plus"></i> Add First Placed Student
                        </button>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     MODAL: ADD NEW PLACED STUDENT
     ============================================================ --}}
<div id="addPlacedStudentModal" class="custom-modal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:20px; width:100%; max-width:640px; max-height:90vh; overflow-y:auto; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="padding:20px 24px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0; font-size:1.15rem; font-weight:800; color:#0f172a;"><i class="fa-solid fa-user-plus" style="color:var(--primary-color);"></i> Add Placed Student</h3>
            <button type="button" onclick="closeAddPlacedStudentModal()" style="background:none; border:none; font-size:1.2rem; cursor:pointer; color:#94a3b8;"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.placement.student.store') }}" enctype="multipart/form-data" style="padding:24px;">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">STUDENT NAME *</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Sahil Sandhu">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">HIRED ROLE / DESIGNATION *</label>
                    <input type="text" name="role" class="form-control" required placeholder="e.g. Full Stack Developer">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">COMPANY NAME *</label>
                    <input type="text" name="company_name" class="form-control" required placeholder="e.g. Amazon, Swiggy">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">PACKAGE CTC *</label>
                    <input type="text" name="package_ctc" class="form-control" required placeholder="e.g. 12.5 LPA">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">COURSE / PROGRAM</label>
                    <input type="text" name="course_name" class="form-control" placeholder="e.g. MERN Full Stack Track" value="Full Stack Web Development">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">BATCH / YEAR</label>
                    <input type="text" name="batch" class="form-control" placeholder="e.g. 2026 Batch" value="{{ date('Y') }} Batch">
                </div>
            </div>

            <div style="margin-top:16px; display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">STUDENT PHOTO (UPLOAD / PATH)</label>
                    <input type="file" name="student_image_file" class="form-control" accept="image/*">
                    <input type="text" name="student_image" class="form-control" style="margin-top:6px;" placeholder="Or path: images/abhishek.png">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">COMPANY LOGO (UPLOAD / PATH)</label>
                    <input type="file" name="company_logo_file" class="form-control" accept="image/*">
                    <input type="text" name="company_logo" class="form-control" style="margin-top:6px;" placeholder="Or path: images/logo.png">
                </div>
            </div>

            <div style="margin-top:16px;">
                <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">STUDENT TESTIMONIAL / SUCCESS STORY</label>
                <textarea name="testimonial" class="form-control" rows="3" placeholder="Share how Netcoder training helped this student secure placement..."></textarea>
            </div>

            <div style="margin-top:16px; display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">LINKEDIN PROFILE URL (OPTIONAL)</label>
                    <input type="url" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/in/username">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">SORT ORDER</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
            </div>

            <div style="margin-top:16px; display:flex; align-items:center; gap:8px;">
                <input type="checkbox" name="is_featured" value="1" id="addFeatured" checked style="accent-color:var(--primary-color);">
                <label for="addFeatured" style="font-size:0.85rem; font-weight:650; color:#334155;">Show as Featured on Wall of Fame</label>
            </div>

            <div style="margin-top:24px; display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn-action-top" onclick="closeAddPlacedStudentModal()">Cancel</button>
                <button type="submit" class="btn-publish"><i class="fa-solid fa-check"></i> Save Placed Student</button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
     MODAL: EDIT PLACED STUDENT
     ============================================================ --}}
<div id="editPlacedStudentModal" class="custom-modal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:20px; width:100%; max-width:640px; max-height:90vh; overflow-y:auto; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="padding:20px 24px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0; font-size:1.15rem; font-weight:800; color:#0f172a;"><i class="fa-solid fa-pen-to-square" style="color:var(--primary-color);"></i> Edit Placed Student</h3>
            <button type="button" onclick="closeEditPlacedStudentModal()" style="background:none; border:none; font-size:1.2rem; cursor:pointer; color:#94a3b8;"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editPlacedStudentForm" method="POST" action="" enctype="multipart/form-data" style="padding:24px;">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">STUDENT NAME *</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">ROLE / DESIGNATION *</label>
                    <input type="text" id="edit_role" name="role" class="form-control" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">COMPANY NAME *</label>
                    <input type="text" id="edit_company_name" name="company_name" class="form-control" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">PACKAGE CTC *</label>
                    <input type="text" id="edit_package_ctc" name="package_ctc" class="form-control" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">COURSE NAME</label>
                    <input type="text" id="edit_course_name" name="course_name" class="form-control">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">BATCH</label>
                    <input type="text" id="edit_batch" name="batch" class="form-control">
                </div>
            </div>

            <div style="margin-top:16px; display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">STUDENT PHOTO</label>
                    <input type="file" name="student_image_file" class="form-control" accept="image/*">
                    <input type="text" id="edit_student_image" name="student_image" class="form-control" style="margin-top:6px;">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">COMPANY LOGO</label>
                    <input type="file" name="company_logo_file" class="form-control" accept="image/*">
                    <input type="text" id="edit_company_logo" name="company_logo" class="form-control" style="margin-top:6px;">
                </div>
            </div>

            <div style="margin-top:16px;">
                <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">TESTIMONIAL</label>
                <textarea id="edit_testimonial" name="testimonial" class="form-control" rows="3"></textarea>
            </div>

            <div style="margin-top:16px; display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">LINKEDIN URL</label>
                    <input type="url" id="edit_linkedin_url" name="linkedin_url" class="form-control">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:750; color:#334155; margin-bottom:6px;">SORT ORDER</label>
                    <input type="number" id="edit_sort_order" name="sort_order" class="form-control">
                </div>
            </div>

            <div style="margin-top:16px; display:flex; align-items:center; gap:8px;">
                <input type="checkbox" name="is_featured" value="1" id="edit_is_featured" style="accent-color:var(--primary-color);">
                <label for="edit_is_featured" style="font-size:0.85rem; font-weight:650; color:#334155;">Featured on Wall of Fame</label>
            </div>

            <div style="margin-top:24px; display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn-action-top" onclick="closeEditPlacedStudentModal()">Cancel</button>
                <button type="submit" class="btn-publish"><i class="fa-solid fa-check"></i> Update Student</button>
            </div>
        </form>
    </div>
</div>

<script>
function switchPlacementSubTab(sub) {
    const btnApps = document.getElementById('btnPlacementAppsSubTab');
    const btnStudents = document.getElementById('btnPlacedStudentsSubTab');
    const secApps = document.getElementById('placementAppsSection');
    const secStudents = document.getElementById('placedStudentsSection');

    if (sub === 'apps') {
        btnApps.classList.add('active');
        btnStudents.classList.remove('active');
        secApps.style.display = 'block';
        secStudents.style.display = 'none';
    } else {
        btnStudents.classList.add('active');
        btnApps.classList.remove('active');
        secStudents.style.display = 'block';
        secApps.style.display = 'none';
    }
}

function filterApplications() {
    const q = (document.getElementById('appSearchInput').value || '').toLowerCase().trim();
    const stFilter = (document.getElementById('appStatusFilter').value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('.app-row');

    rows.forEach(r => {
        const name = r.getAttribute('data-name') || '';
        const email = r.getAttribute('data-email') || '';
        const phone = r.getAttribute('data-phone') || '';
        const role = r.getAttribute('data-role') || '';
        const status = r.getAttribute('data-status') || '';

        const matchQ = !q || name.includes(q) || email.includes(q) || phone.includes(q) || role.includes(q);
        const matchSt = !stFilter || status === stFilter;

        r.style.display = (matchQ && matchSt) ? 'flex' : 'none';
    });
}

function filterPlacedStudents() {
    const q = (document.getElementById('placedSearchInput').value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('.placed-row');

    rows.forEach(r => {
        const name = r.getAttribute('data-name') || '';
        const comp = r.getAttribute('data-company') || '';
        const role = r.getAttribute('data-role') || '';
        const batch = r.getAttribute('data-batch') || '';

        const match = !q || name.includes(q) || comp.includes(q) || role.includes(q) || batch.includes(q);
        r.style.display = match ? 'flex' : 'none';
    });
}

function openAddPlacedStudentModal() {
    const m = document.getElementById('addPlacedStudentModal');
    m.style.display = 'flex';
}

function closeAddPlacedStudentModal() {
    document.getElementById('addPlacedStudentModal').style.display = 'none';
}

function openEditPlacedStudentModal(id) {
    fetch('{{ admin_url("placement/student/data") }}/' + id)
        .then(r => r.json())
        .then(res => {
            if (res.success && res.data) {
                const s = res.data;
                document.getElementById('edit_name').value = s.name || '';
                document.getElementById('edit_role').value = s.role || '';
                document.getElementById('edit_company_name').value = s.company_name || '';
                document.getElementById('edit_package_ctc').value = s.package_ctc || '';
                document.getElementById('edit_course_name').value = s.course_name || '';
                document.getElementById('edit_batch').value = s.batch || '';
                document.getElementById('edit_student_image').value = s.student_image || '';
                document.getElementById('edit_company_logo').value = s.company_logo || '';
                document.getElementById('edit_testimonial').value = s.testimonial || '';
                document.getElementById('edit_linkedin_url').value = s.linkedin_url || '';
                document.getElementById('edit_sort_order').value = s.sort_order || 0;
                document.getElementById('edit_is_featured').checked = !!s.is_featured;

                const form = document.getElementById('editPlacedStudentForm');
                form.action = '{{ admin_url("placement/student/update") }}/' + id;

                document.getElementById('editPlacedStudentModal').style.display = 'flex';
            } else {
                alert('Could not load student data.');
            }
        })
        .catch(err => {
            alert('Error loading placed student details: ' + err.message);
        });
}

function closeEditPlacedStudentModal() {
    document.getElementById('editPlacedStudentModal').style.display = 'none';
}

// Close modals on clicking overlay backdrop
window.addEventListener('click', function(e) {
    const addM = document.getElementById('addPlacedStudentModal');
    const editM = document.getElementById('editPlacedStudentModal');
    if (e.target === addM) closeAddPlacedStudentModal();
    if (e.target === editM) closeEditPlacedStudentModal();
});
</script>
