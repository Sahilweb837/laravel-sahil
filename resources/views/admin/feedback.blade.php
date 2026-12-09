<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Feedback Submissions | Netcoder Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary: #ff5532;
    --primary-grad: linear-gradient(135deg, #ff5532, #ff8568);
    --bg: #f8fafc;
    --card: #ffffff;
    --border: #e2e8f0;
    --text: #0f172a;
    --muted: #64748b;
    --indigo: #6366f1;
    --teal: #14b8a6;
    --green: #10b981;
    --red: #ef4444;
}

* { margin:0; padding:0; box-sizing:border-box; }

body {
    background: var(--bg);
    font-family: 'Inter', sans-serif;
    color: var(--text);
    min-height: 100vh;
    display: flex;
}

/* ── Sidebar ── */
.sidebar {
    width: 260px;
    background: var(--card);
    border-right: 1px solid var(--border);
    padding: 2rem 1.4rem;
    display: flex;
    flex-direction: column;
    position: fixed;
    height: 100vh;
    z-index: 100;
}
.sidebar-logo { text-align:center; margin-bottom:2rem; }
.sidebar-logo img { max-width:140px; }
.sidebar-menu { list-style:none; display:flex; flex-direction:column; gap:6px; }
.menu-link {
    display:flex; align-items:center; gap:12px;
    padding:12px 14px; border-radius:12px;
    color: var(--muted); text-decoration:none;
    font-size:.9rem; font-weight:500; cursor:pointer;
    transition:.2s;
}
.menu-link:hover { background:rgba(255,85,50,.06); color:var(--text); }
.menu-link.active { background:rgba(255,85,50,.12); color:var(--primary); font-weight:700; }
.sidebar-profile {
    margin-top:auto; background:var(--bg); border:1px solid var(--border);
    padding:12px; border-radius:14px; display:flex; align-items:center; gap:10px;
}
.profile-avatar {
    width:36px; height:36px; background:var(--primary-grad); border-radius:50%;
    display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:.9rem;
}

/* ── Workspace ── */
.workspace { margin-left:260px; flex:1; padding:2.2rem; }

/* ── Page Header ── */
.page-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:2rem; }
.page-header h1 { font-family:'Outfit',sans-serif; font-size:1.8rem; font-weight:800; }
.page-header p { font-size:.88rem; color:var(--muted); margin-top:3px; }

/* ── Stat Cards ── */
.stats-row { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-bottom:2rem; }
.stat-card {
    background:var(--card); border:1px solid var(--border); border-radius:18px;
    padding:20px 22px; display:flex; align-items:center; gap:16px;
    box-shadow:0 4px 15px rgba(0,0,0,.02);
}
.stat-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
.si-orange { background:rgba(255,85,50,.1); color:var(--primary); }
.si-green  { background:rgba(16,185,129,.1); color:var(--green); }
.si-red    { background:rgba(239,68,68,.1);  color:var(--red); }
.stat-details h3 { font-family:'Outfit',sans-serif; font-size:1.7rem; font-weight:800; }
.stat-details p  { font-size:.8rem; color:var(--muted); font-weight:500; }

/* ── Filter Bar ── */
.filter-bar {
    background:var(--card); border:1px solid var(--border); border-radius:18px;
    padding:20px 24px; margin-bottom:1.5rem;
    display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;
}
.filter-bar label { font-size:.82rem; font-weight:600; display:block; margin-bottom:5px; }
.filter-input {
    padding:9px 14px; background:var(--bg); border:1.5px solid var(--border);
    border-radius:10px; font-size:.88rem; color:var(--text);
    font-family:inherit; outline:none; transition:.2s;
}
.filter-input:focus { border-color:var(--primary); background:#fff; }
.filter-search { min-width:220px; }
.btn-filter {
    padding:9px 20px; border-radius:10px; font-size:.88rem; font-weight:600;
    cursor:pointer; border:none; transition:.2s; display:inline-flex; align-items:center; gap:7px;
}
.btn-primary-f { background:var(--primary-grad); color:#fff; box-shadow:0 4px 12px rgba(255,85,50,.25); }
.btn-primary-f:hover { opacity:.9; }
.btn-outline-f { background:var(--bg); border:1.5px solid var(--border); color:var(--text); }
.btn-outline-f:hover { border-color:var(--primary); color:var(--primary); }
.btn-csv { background:#ecfdf5; border:1.5px solid #bbf7d0; color:#166534; }
.btn-csv:hover { background:#d1fae5; }

/* ── Data Table Card ── */
.table-card {
    background:var(--card); border:1px solid var(--border); border-radius:20px;
    overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,.03);
}
.table-header {
    display:flex; justify-content:space-between; align-items:center;
    padding:18px 24px; border-bottom:1px solid var(--border); flex-wrap:wrap; gap:10px;
}
.table-header h2 { font-family:'Outfit',sans-serif; font-size:1.1rem; font-weight:700; display:flex; align-items:center; gap:8px; }
.badge-total { background:rgba(255,85,50,.1); color:var(--primary); padding:4px 10px; border-radius:20px; font-size:.75rem; font-weight:700; }

table { width:100%; border-collapse:collapse; }
thead { background:#f8fafc; }
thead th { padding:12px 16px; font-size:.78rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; text-align:left; white-space:nowrap; }
tbody tr { border-bottom:1px solid #f1f5f9; transition:background .15s; }
tbody tr:hover { background:#fafafa; }
tbody tr:last-child { border-bottom:none; }
tbody td { padding:14px 16px; font-size:.88rem; vertical-align:middle; }

.rating-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 12px; border-radius:20px; font-size:.75rem; font-weight:700; white-space:nowrap;
}
.rb-vs  { background:#dcfce7; color:#166534; }
.rb-s   { background:#d1fae5; color:#065f46; }
.rb-n   { background:#f1f5f9; color:#475569; }
.rb-d   { background:#fee2e2; color:#991b1b; }
.rb-vd  { background:#fecaca; color:#b91c1c; }
.rb-e   { background:#ede9fe; color:#5b21b6; }
.rb-g   { background:#dbeafe; color:#1e40af; }
.rb-a   { background:#f1f5f9; color:#475569; }
.rb-p   { background:#ffedd5; color:#9a3412; }

.btn-detail { padding:5px 12px; border-radius:8px; font-size:.78rem; font-weight:600; border:none; cursor:pointer; transition:.15s; }
.btn-view-detail { background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
.btn-view-detail:hover { background:#dbeafe; }
.btn-del { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
.btn-del:hover { background:#fee2e2; }

.courses-pills { display:flex; flex-wrap:wrap; gap:4px; max-width:220px; }
.course-pill { background:rgba(255,85,50,.08); color:var(--primary); border:1px solid rgba(255,85,50,.15); padding:2px 8px; border-radius:10px; font-size:.7rem; font-weight:600; white-space:nowrap; }

/* ── Pagination ── */
.pagination-wrap { padding:16px 24px; border-top:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
.pagination-wrap a, .pagination-wrap span {
    display:inline-flex; align-items:center; justify-content:center;
    width:34px; height:34px; border-radius:8px; font-size:.84rem; font-weight:600;
    text-decoration:none; border:1px solid var(--border); color:var(--text); transition:.15s;
}
.pagination-wrap a:hover { border-color:var(--primary); color:var(--primary); }
.pagination-wrap span.active-page { background:var(--primary-grad); color:#fff; border:none; }

/* ── Alert ── */
.alert { padding:12px 18px; border-radius:12px; margin-bottom:1.5rem; font-size:.9rem; font-weight:500; display:flex; align-items:center; gap:8px; }
.alert-success { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
.alert-error   { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }

/* ── Detail Modal ── */
.modal-overlay {
    position:fixed; inset:0; background:rgba(15,23,42,.55); backdrop-filter:blur(4px);
    z-index:999; display:none; align-items:center; justify-content:center; padding:20px;
}
.modal-box {
    background:#fff; border-radius:22px; width:100%; max-width:680px;
    box-shadow:0 20px 50px rgba(0,0,0,.2); animation:popIn .2s ease-out;
    max-height:90vh; display:flex; flex-direction:column;
}
@keyframes popIn { from { transform:scale(.95); opacity:0; } to { transform:scale(1); opacity:1; } }
.modal-head { padding:18px 24px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; }
.modal-head h3 { font-family:'Outfit',sans-serif; font-size:1.15rem; font-weight:700; }
.modal-close { background:none; border:none; font-size:1.2rem; cursor:pointer; color:var(--muted); transition:.15s; }
.modal-close:hover { color:var(--red); }
.modal-body { padding:24px; overflow-y:auto; }
.detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
@media(max-width:500px){ .detail-grid { grid-template-columns:1fr; } }
.detail-item label { font-size:.76rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; display:block; margin-bottom:4px; }
.detail-item p { font-size:.93rem; color:var(--text); font-weight:500; }
.detail-divider { grid-column:1/-1; border:none; border-top:1px solid var(--border); margin:4px 0; }
.suggestions-box { background:var(--bg); border:1px solid var(--border); border-radius:10px; padding:14px; font-size:.88rem; line-height:1.7; color:var(--text); margin-top:4px; grid-column:1/-1; }

@media(max-width:1024px){ .workspace { margin-left:0; } .sidebar { display:none; } }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-logo">
        <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}" alt="Netcoder Technology" loading="lazy">
    </div>
    <ul class="sidebar-menu">
        <li><a href="{{ admin_url('/dashboard') }}" class="menu-link"><i class="fa-solid fa-square-rss"></i><span>Blog Studio & AI</span></a></li>
        <li><a href="{{ admin_url('/feedback') }}" class="menu-link active"><i class="fa-solid fa-comment-dots"></i><span>Feedback Submissions</span></a></li>
        <li><a href="{{ url('/blog') }}" class="menu-link" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i><span>View Live Website</span></a></li>
        <li><a href="{{ url('/auth/logout') }}" class="menu-link" style="color:#ef4444;"><i class="fa-solid fa-right-from-bracket"></i><span>Log Out</span></a></li>
    </ul>
    <div class="sidebar-profile">
        <div class="profile-avatar">{{ strtoupper(substr(session('admin_username','A'),0,1)) }}</div>
        <div style="overflow:hidden;">
            <h4 style="font-size:.83rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ session('admin_username','Administrator') }}</h4>
            <p style="font-size:.73rem;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ session('admin_email','Active Session') }}</p>
        </div>
    </div>
</div>

<!-- Main Workspace -->
<div class="workspace">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1><i class="fa-solid fa-comment-dots" style="color:var(--primary);"></i> Feedback Submissions</h1>
            <p>All seminar & workshop feedback collected from students – filter, view details, and export.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ url('/feedback') }}" target="_blank" class="btn-filter btn-outline-f" style="text-decoration:none;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Public Form
            </a>
            <a href="{{ admin_url('/feedback?export=csv' . (request('search')? '&search='.urlencode(request('search')):'') . (request('assessment')? '&assessment='.urlencode(request('assessment')):'') ) }}" class="btn-filter btn-csv" style="text-decoration:none;">
                <i class="fa-solid fa-file-csv"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}</div>
    @endif

    <!-- Stat Cards -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon si-orange"><i class="fa-solid fa-comment-dots"></i></div>
            <div class="stat-details">
                <h3>{{ $totalFeedbacks }}</h3>
                <p>Total Submissions</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-green"><i class="fa-solid fa-face-smile"></i></div>
            <div class="stat-details">
                <h3>{{ $satisfiedCount }}</h3>
                <p>Satisfied Responses</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-red"><i class="fa-solid fa-face-frown"></i></div>
            <div class="stat-details">
                <h3>{{ $dissatisfiedCount }}</h3>
                <p>Dissatisfied Responses</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ admin_url('/feedback') }}">
        <div class="filter-bar">
            <div>
                <label>Search</label>
                <input type="text" name="search" class="filter-input filter-search"
                    value="{{ request('search') }}" placeholder="Name, course, contact…">
            </div>
            <div>
                <label>Assessment</label>
                <select name="assessment" class="filter-input">
                    <option value="">All Ratings</option>
                    @foreach(['Very Satisfied','Satisfied','Neutral','Dissatisfied','Very Dissatisfied'] as $r)
                    <option value="{{ $r }}" {{ request('assessment') === $r ? 'selected' : '' }}>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Date From</label>
                <input type="date" name="date_from" class="filter-input" value="{{ request('date_from') }}">
            </div>
            <div>
                <label>Date To</label>
                <input type="date" name="date_to" class="filter-input" value="{{ request('date_to') }}">
            </div>
            <button type="submit" class="btn-filter btn-primary-f">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            @if(request()->hasAny(['search','assessment','date_from','date_to']))
            <a href="{{ admin_url('/feedback') }}" class="btn-filter btn-outline-f" style="text-decoration:none;">
                <i class="fa-solid fa-xmark"></i> Clear
            </a>
            @endif
        </div>
    </form>

    <!-- Data Table -->
    <div class="table-card">
        <div class="table-header">
            <h2>
                <i class="fa-solid fa-table-list" style="color:var(--primary);"></i>
                Feedback Records
                <span class="badge-total">{{ $feedbacks->total() }} records</span>
            </h2>
            <span style="font-size:.82rem;color:var(--muted);">
                Page {{ $feedbacks->currentPage() }} of {{ $feedbacks->lastPage() }}
            </span>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Contact</th>
                        <th>Course / Sem.</th>
                        <th>Overall Rating</th>
                        <th>Heard About</th>
                        <th>Interested Courses</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feedbacks as $fb)
                    @php
                        $ratingClass = match($fb->overall_assessment) {
                            'Very Satisfied'    => 'rb-vs',
                            'Satisfied'         => 'rb-s',
                            'Neutral'           => 'rb-n',
                            'Dissatisfied'      => 'rb-d',
                            'Very Dissatisfied' => 'rb-vd',
                            'Excellent'         => 'rb-e',
                            'Good'              => 'rb-g',
                            'Average'           => 'rb-a',
                            'Poor', 'Very Poor' => 'rb-p',
                            default             => 'rb-n',
                        };
                        $ratingIcon = match($fb->overall_assessment) {
                            'Very Satisfied'    => 'fa-face-grin-stars',
                            'Satisfied'         => 'fa-face-smile',
                            'Neutral'           => 'fa-face-meh',
                            'Dissatisfied'      => 'fa-face-frown',
                            'Very Dissatisfied' => 'fa-face-angry',
                            'Excellent'         => 'fa-trophy',
                            'Good'              => 'fa-star',
                            'Average'           => 'fa-star-half-stroke',
                            'Poor', 'Very Poor' => 'fa-thumbs-down',
                            default             => 'fa-circle-dot',
                        };
                        $courses = is_array($fb->interested_courses) ? $fb->interested_courses : json_decode($fb->interested_courses ?? '[]', true);
                    @endphp
                    <tr>
                        <td style="font-weight:700;color:var(--muted);font-size:.8rem;">{{ $fb->id }}</td>
                        <td>
                            <div style="font-weight:700;font-size:.9rem;">{{ $fb->student_name }}</div>
                            <div style="font-size:.76rem;color:var(--muted);"><i class="fa-regular fa-envelope" style="font-size:.7rem;"></i> {{ $fb->email ?? '—' }}</div>
                        </td>
                        <td>{{ $fb->contact_number }}</td>
                        <td>
                            <div style="font-weight:600;font-size:.88rem;">{{ $fb->course }}</div>
                            <div style="font-size:.76rem;color:var(--muted);">{{ $fb->semester }}</div>
                        </td>
                        <td>
                            <span class="rating-badge {{ $ratingClass }}">
                                <i class="fa-solid {{ $ratingIcon }}"></i>
                                {{ $fb->overall_assessment }}
                            </span>
                        </td>
                        <td style="font-size:.85rem;">{{ $fb->heard_about }}</td>
                        <td>
                            @if($courses && count($courses))
                            <div class="courses-pills">
                                @foreach(array_slice($courses,0,3) as $c)
                                <span class="course-pill">{{ $c }}</span>
                                @endforeach
                                @if(count($courses) > 3)
                                <span class="course-pill" style="background:#f1f5f9;color:var(--muted);">+{{ count($courses)-3 }}</span>
                                @endif
                            </div>
                            @else
                            <span style="color:var(--muted);font-size:.8rem;">—</span>
                            @endif
                        </td>
                        <td style="font-size:.8rem;color:var(--muted);white-space:nowrap;">
                            {{ $fb->created_at ? $fb->created_at->format('d M Y') : '—' }}<br>
                            <span style="font-size:.72rem;">{{ $fb->created_at ? $fb->created_at->format('h:i A') : '' }}</span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:nowrap;">
                                <button class="btn-detail btn-view-detail"
                                    onclick="openDetail({{ $fb->id }},{{ json_encode([
                                        'student_name'       => $fb->student_name,
                                        'contact_number'     => $fb->contact_number,
                                        'email'              => $fb->email,
                                        'course'             => $fb->course,
                                        'semester'           => $fb->semester,
                                        'heard_about'        => $fb->heard_about,
                                        'overall_assessment' => $fb->overall_assessment,
                                        'seminar_length'     => $fb->seminar_length,
                                        'recommend'          => $fb->recommend,
                                        'team_experience'    => $fb->team_experience,
                                        'session_interest'   => $fb->session_interest,
                                        'suggestions'        => $fb->suggestions,
                                        'interested_courses' => $courses,
                                        'submitted_at'       => $fb->created_at ? $fb->created_at->format('d M Y, h:i A') : '—',
                                    ]) }})">
                                    <i class="fa-solid fa-eye"></i> View
                                </button>
                                <form method="POST" action="{{ admin_url('/feedback/delete/'.$fb->id) }}"
                                    onsubmit="return confirm('Delete this feedback record permanently?');" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-detail btn-del">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:48px;color:var(--muted);">
                            <i class="fa-solid fa-inbox fa-2x" style="display:block;margin-bottom:12px;"></i>
                            No feedback records found.
                            @if(request()->hasAny(['search','assessment','date_from','date_to']))
                            <br><a href="{{ admin_url('/feedback') }}" style="color:var(--primary);font-weight:600;">Clear filters</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($feedbacks->hasPages())
        <div class="pagination-wrap">
            <span style="font-size:.82rem;color:var(--muted);">
                Showing {{ $feedbacks->firstItem() }}–{{ $feedbacks->lastItem() }} of {{ $feedbacks->total() }}
            </span>
            <div style="display:flex;gap:4px;">
                {{ $feedbacks->links('vendor.pagination.simple') }}
            </div>
        </div>
        @endif
    </div>

</div>

<!-- Detail Modal -->
<div class="modal-overlay" id="detailModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-comment-dots" style="color:var(--primary);"></i> Feedback Detail</h3>
            <button class="modal-close" onclick="closeDetail()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <div class="detail-grid" id="detailContent">
                <!-- Filled by JS -->
            </div>
        </div>
    </div>
</div>

<script>
function openDetail(id, data) {
    const fields = [
        { label:'Student Name',        key:'student_name' },
        { label:'Contact Number',      key:'contact_number' },
        { label:'Email Address',       key:'email' },
        { label:'Course',              key:'course' },
        { label:'Semester',            key:'semester' },
        { label:'Submitted At',        key:'submitted_at' },
        { label:'Heard About',         key:'heard_about' },
        { label:'Overall Assessment',  key:'overall_assessment' },
        { label:'Seminar Length',      key:'seminar_length' },
        { label:'Recommend',           key:'recommend' },
        { label:'Team Experience',     key:'team_experience' },
        { label:'Session Interest',    key:'session_interest' },
    ];
    let html = '';
    fields.forEach(f => {
        html += `<div class="detail-item"><label>${f.label}</label><p>${data[f.key] || '—'}</p></div>`;
    });
    // Interested courses
    html += '<hr class="detail-divider">';
    html += '<div class="detail-item" style="grid-column:1/-1"><label>Interested Courses</label>';
    if (data.interested_courses && data.interested_courses.length) {
        html += '<div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:4px;">';
        data.interested_courses.forEach(c => {
            html += `<span style="background:rgba(255,85,50,.08);color:#ff5532;border:1px solid rgba(255,85,50,.2);padding:4px 12px;border-radius:20px;font-size:.8rem;font-weight:600;">${c}</span>`;
        });
        html += '</div></div>';
    } else {
        html += '<p>—</p></div>';
    }
    // Suggestions
    html += '<div class="detail-item" style="grid-column:1/-1"><label>Suggestions</label>';
    html += `<div class="suggestions-box">${data.suggestions || '<em style="color:#94a3b8;">No suggestions provided</em>'}</div></div>`;

    document.getElementById('detailContent').innerHTML = html;
    const modal = document.getElementById('detailModal');
    modal.style.display = 'flex';
    requestAnimationFrame(() => { modal.style.opacity = '1'; });
}

function closeDetail() {
    document.getElementById('detailModal').style.display = 'none';
}
document.getElementById('detailModal').addEventListener('click', function(e) {
    if (e.target === this) closeDetail();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDetail(); });
</script>
</body>
</html>
