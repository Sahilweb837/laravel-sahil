<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Certificate of Completion | Netcoder Technology</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Playfair+Display:ital,wght@0,700;1,600&display=swap" rel="stylesheet">
    <style>
        body { margin:0; padding:40px 20px; background:#f1f5f9; font-family:'Outfit', sans-serif; display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .cert-card {
            width: 900px; background:#fff; border: 12px solid #0f172a; padding: 50px; text-align:center; position:relative; box-shadow:0 20px 60px rgba(0,0,0,0.15); border-radius:12px;
        }
        .cert-border-inner { border: 2px solid #ff5532; padding: 40px; }
        .cert-title { font-family:'Playfair Display', serif; font-size:2.8rem; font-weight:700; color:#0f172a; text-transform:uppercase; letter-spacing:2px; margin-bottom:10px; }
        .cert-subtitle { font-size:1rem; color:#64748b; text-transform:uppercase; letter-spacing:3px; margin-bottom:30px; }
        .student-name { font-family:'Playfair Display', serif; font-size:2.5rem; font-weight:700; color:#ff5532; margin:20px 0; font-style:italic; border-bottom:2px dashed #cbd5e1; display:inline-block; padding:0 30px 10px; }
        .cert-text { font-size:1.1rem; color:#334155; max-width:650px; margin:0 auto 30px; line-height:1.7; }
        .course-name { font-size:1.6rem; font-weight:800; color:#0f172a; display:block; margin-top:8px; }
        .cert-footer { display:flex; justify-content:space-between; align-items:flex-end; margin-top:50px; padding-top:20px; border-top:1px solid #e2e8f0; }
        .sig-box { text-align:center; }
        .sig-title { font-size:0.85rem; color:#64748b; font-weight:700; text-transform:uppercase; margin-top:6px; }
        .cert-no { position:absolute; top:25px; right:35px; font-size:0.8rem; color:#94a3b8; font-weight:700; }
        .btn-print { background:#0f172a; color:#fff; padding:12px 24px; border:none; border-radius:8px; font-weight:700; cursor:pointer; margin-top:30px; text-decoration:none; display:inline-block; }
        @media print { .btn-print { display:none; } body { padding:0; background:#fff; } .cert-card { box-shadow:none; border-width:6px; } }
    </style>
    <!-- Website tracking -->
    <script>
    window.AisensyConfig = { baseUrl: 'https://backend.aisensy.com' };
    !function(a,i,s,e){a.Aisensy=a.Aisensy||{q:[],init:function(){this.q.push(['init'].concat([].slice.call(arguments)))},track:function(){this.q.push(['track'].concat([].slice.call(arguments)))}};
    var d=i.createElement(s);d.async=1;d.src=e;var f=i.getElementsByTagName(s)[0];f.parentNode.insertBefore(d,f);
    }(window,document,'script','https://d1fviw7lxswn81.cloudfront.net/system/aisensy.min.js');
    Aisensy.init('SIG-Pfve4Ixf2Z');
    </script>
</head>
<body>

    <div class="cert-card">
        <div class="cert-no">Certificate No: {{ $certificateNo }}</div>
        <div class="cert-border-inner">
            <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}" style="height:50px; margin-bottom:20px;" alt="Netcoder Technology" loading="lazy" decoding="async">
            <h1 class="cert-title">Certificate of Completion</h1>
            <div class="cert-subtitle">This is officially awarded to</div>

            <div class="student-name">{{ $user->name ?? 'Sahil Sandhu' }}</div>

            <p class="cert-text">
                For successfully completing all practical modules, hands-on projects, and final assessment for the professional training course:
                <span class="course-name">{{ $course->title }}</span>
            </p>

            <div class="cert-footer">
                <div class="sig-box">
                    <img height="2000" width="2000" src="{{ asset('images/mission.webp') }}" style="height:35px; opacity:0.8;" alt="Signature" loading="lazy" decoding="async">
                    <div class="sig-title">Training Director</div>
                </div>
                <div style="font-weight:700; color:#ff5532; font-size:0.9rem;">
                    Issued Date: {{ date('M d, Y') }}
                </div>
                <div class="sig-box">
                    <div style="font-family:'Playfair Display', serif; font-weight:700; font-size:1.2rem; color:#0f172a;">Nitin Kapoor</div>
                    <div class="sig-title">Lead Instructor</div>
                </div>
            </div>

            <button onclick="window.print()" class="btn-print">🖨️ Print / Download Certificate PDF</button>
        </div>
    </div>

</body>
</html>
