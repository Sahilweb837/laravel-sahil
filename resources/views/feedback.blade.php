<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Seminar / Workshop Feedback Form</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body{
        background:#f5f5f5;
        padding:30px 15px;
        color:#222;
    }

    .container{
        max-width:900px;
        margin:auto;
        background:#fff;
        padding:35px;
        border:1px solid #ddd;
    }

    .header{
        text-align:center;
        margin-bottom:25px;
    }

    .header h1{
        color:#ff5532;
        font-size:42px;
        margin-bottom:10px;
    }

    .header p{
        font-size:15px;
        line-height:1.6;
        color:#444;
    }

    /* Success / Error banners */
    .alert-success{
        background:#d4edda;
        color:#155724;
        border:1px solid #c3e6cb;
        padding:14px 18px;
        border-radius:6px;
        margin-bottom:20px;
        font-size:15px;
    }
    .alert-error{
        background:#f8d7da;
        color:#721c24;
        border:1px solid #f5c6cb;
        padding:14px 18px;
        border-radius:6px;
        margin-bottom:20px;
        font-size:15px;
    }
    .field-error{
        color:#dc3545;
        font-size:13px;
        margin-top:4px;
        display:block;
    }

    .student-box{
        border:3px solid #ff5532;
        border-radius:25px;
        padding:25px;
        margin:30px 0;
    }

    .row{
        display:flex;
        gap:30px;
        margin-bottom:18px;
    }

    .field{
        flex:1;
        display:flex;
        flex-direction:column;
        gap:4px;
    }

    .field-row{
        display:flex;
        align-items:center;
        gap:10px;
    }

    .field label{
        white-space:nowrap;
        font-size:18px;
        font-weight:500;
    }

    .field input[type="text"],
    .field input[type="tel"]{
        flex:1;
        border:none;
        border-bottom:2px solid #777;
        outline:none;
        padding:5px;
        font-size:15px;
        background:transparent;
    }

    .question{
        margin:28px 0;
    }

    .question h3{
        font-size:24px;
        margin-bottom:18px;
        color:#111;
    }

    .options{
        display:flex;
        flex-wrap:wrap;
        gap:18px 35px;
    }

    .options label{
        font-size:18px;
        display:flex;
        align-items:center;
        gap:8px;
        cursor:pointer;
    }

    input[type="radio"],
    input[type="checkbox"]{
        accent-color:#ff5532;
        width:18px;
        height:18px;
    }

    .suggestion textarea{
        width:100%;
        height:120px;
        border:2px solid #ddd;
        padding:12px;
        resize:none;
        outline:none;
        margin-top:15px;
        font-size:15px;
        font-family:Arial, Helvetica, sans-serif;
    }

    .course-box{
        border:3px solid #ff5532;
        border-radius:20px;
        padding:25px;
        margin-top:35px;
    }

    .course-box h2{
        text-align:center;
        margin-bottom:25px;
        color:#222;
        font-size:32px;
    }

    .course-grid{
        display:grid;
        grid-template-columns:repeat(2,1fr);
        gap:15px 60px;
    }

    .course-grid label{
        display:flex;
        align-items:center;
        gap:10px;
        font-size:20px;
        cursor:pointer;
    }

    .submit-btn{
        text-align:center;
        margin-top:35px;
    }

    button{
        background:#ff5532;
        color:#fff;
        border:none;
        padding:14px 40px;
        border-radius:8px;
        font-size:18px;
        cursor:pointer;
        transition:.3s;
    }

    button:hover{
        background:#e74826;
    }

    @media(max-width:768px){

        .container{
            padding:20px;
        }

        .header h1{
            font-size:30px;
        }

        .row{
            flex-direction:column;
            gap:15px;
        }

        .question h3{
            font-size:20px;
        }

        .options{
            flex-direction:column;
            gap:12px;
        }

        .course-grid{
            grid-template-columns:1fr;
        }
    }
</style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Seminar/Workshop Feedback Form</h1>
        <p>
            It was wonderful meeting you at our seminar. We hope it was everything you wished for.
            We would love it if you could fill out this seminar evaluation form and let us know
            your honest thoughts about the seminar.
        </p>
    </div>

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="alert-success">✔ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">✘ {{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('feedback.store') }}">
        @csrf

        <!-- Student Details -->
        <div class="student-box">

            <div class="row">
                <div class="field">
                    <div class="field-row">
                        <label for="student_name">Name of Student</label>
                        <input type="text" id="student_name" name="student_name" value="{{ old('student_name') }}" required>
                    </div>
                    @error('student_name')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <div class="field-row">
                        <label for="contact_number">Contact Number</label>
                        <input type="tel" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" required>
                    </div>
                    @error('contact_number')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <div class="field-row">
                        <label for="course">Course</label>
                        <input type="text" id="course" name="course" value="{{ old('course') }}" required>
                    </div>
                    @error('course')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <div class="field-row">
                        <label for="semester">Semester</label>
                        <input type="text" id="semester" name="semester" value="{{ old('semester') }}" required>
                    </div>
                    @error('semester')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

        </div>

        <!-- Question 1 -->
        <div class="question">
            <h3>How did you hear about the seminar?</h3>
            <div class="options">
                @foreach(['Social Media','Search Engine','Advertisement','Word of Mouth','Other'] as $opt)
                <label>
                    <input type="radio" name="heard_about" value="{{ $opt }}" {{ old('heard_about') === $opt ? 'checked' : '' }} required>
                    {{ $opt }}
                </label>
                @endforeach
            </div>
            @error('heard_about')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <!-- Question 2 -->
        <div class="question">
            <h3>What is your overall assessment of the seminar?</h3>
            <div class="options">
                @foreach(['Very Satisfied','Satisfied','Neutral','Dissatisfied','Very Dissatisfied'] as $opt)
                <label>
                    <input type="radio" name="overall_assessment" value="{{ $opt }}" {{ old('overall_assessment') === $opt ? 'checked' : '' }} required>
                    {{ $opt }}
                </label>
                @endforeach
            </div>
            @error('overall_assessment')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <!-- Question 3 -->
        <div class="question">
            <h3>The length of this seminar was satisfactory?</h3>
            <div class="options">
                @foreach(['Very Satisfied','Satisfied','Neutral','Dissatisfied','Very Dissatisfied'] as $opt)
                <label>
                    <input type="radio" name="seminar_length" value="{{ $opt }}" {{ old('seminar_length') === $opt ? 'checked' : '' }} required>
                    {{ $opt }}
                </label>
                @endforeach
            </div>
            @error('seminar_length')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <!-- Question 4 -->
        <div class="question">
            <h3>How likely are you to recommend our service to a friend or colleague?</h3>
            <div class="options">
                @foreach(['Very Likely','Likely','Neutral','Unlikely','Very Unlikely'] as $opt)
                <label>
                    <input type="radio" name="recommend" value="{{ $opt }}" {{ old('recommend') === $opt ? 'checked' : '' }} required>
                    {{ $opt }}
                </label>
                @endforeach
            </div>
            @error('recommend')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <!-- Question 5 -->
        <div class="question">
            <h3>How was your experience with our team?</h3>
            <div class="options">
                @foreach(['Excellent','Good','Average','Poor','Very Poor'] as $opt)
                <label>
                    <input type="radio" name="team_experience" value="{{ $opt }}" {{ old('team_experience') === $opt ? 'checked' : '' }} required>
                    {{ $opt }}
                </label>
                @endforeach
            </div>
            @error('team_experience')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <!-- Question 6 -->
        <div class="question">
            <h3>How interesting was this session for you?</h3>
            <div class="options">
                @foreach(['Excellent','Good','Average','Poor','Very Poor'] as $opt)
                <label>
                    <input type="radio" name="session_interest" value="{{ $opt }}" {{ old('session_interest') === $opt ? 'checked' : '' }} required>
                    {{ $opt }}
                </label>
                @endforeach
            </div>
            @error('session_interest')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <!-- Suggestion -->
        <div class="question suggestion">
            <h3>Do you have any suggestions for improvement?</h3>
            <textarea name="suggestions" placeholder="Write your suggestions here...">{{ old('suggestions') }}</textarea>
        </div>

        <!-- Courses -->
        <div class="course-box">

            <h2>Which course aligns best with your interests?</h2>

            <div class="course-grid">
                @php
                $courses = [
                    'Data Science AI & ML', 'Web Design',
                    'Data Analytics',       'Graphic Design',
                    'Programming in Python','UI/UX Design',
                    'Full-Stack Development','Digital Marketing',
                    'Cyber Security',       '2D, 3D Animation',
                ];
                $oldCourses = old('interested_courses', []);
                @endphp

                @foreach($courses as $c)
                <label>
                    <input type="checkbox" name="interested_courses[]" value="{{ $c }}"
                        {{ in_array($c, $oldCourses) ? 'checked' : '' }}>
                    {{ $c }}
                </label>
                @endforeach
            </div>

        </div>

        <div class="submit-btn">
            <button type="submit">Submit Feedback</button>
        </div>

    </form>

</div>

</body>
</html>
