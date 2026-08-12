@extends('layouts.app')

@section('title', 'Course Assessment Quiz | Netcoder')

@section('content')
<style>
    .quiz-container { max-width: 800px; margin: 50px auto 80px; background: #fff; padding: 40px; border-radius: 24px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .quiz-title { font-size: 1.8rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
    .q-card { background: #f8fafc; padding: 22px; border-radius: 16px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
    .q-text { font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 14px; }
    .opt-label { display: block; padding: 12px 18px; background: #fff; border: 2px solid #cbd5e1; border-radius: 12px; margin-bottom: 8px; cursor: pointer; font-weight: 500; transition: 0.2s ease; }
    .opt-label:hover { border-color: #ff5532; background: #fff9f5; }
    .btn-submit-quiz { background: linear-gradient(135deg, #ff5532 0%, #e04423 100%); color: #fff; border: none; padding: 14px 28px; border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; }
</style>

<div class="container">
    <div class="quiz-container">
        <h1 class="quiz-title"><i class="fa-solid fa-clipboard-question" style="color:#ff5532;"></i> Lesson Assessment Quiz</h1>
        <p style="color:#64748b; margin-bottom:25px;">Answer all questions correctly to test your knowledge and complete the module requirements.</p>

        <form action="{{ url('/student/quiz/' . ($quizId ?? 1) . '/submit') }}" method="POST">
            @csrf
            
            <div class="q-card">
                <div class="q-text">Q1. What is the primary role of Controllers in a web application?</div>
                <label class="opt-label"><input type="radio" name="q1" value="a"> Handle request logic & coordinate data with views</label>
                <label class="opt-label"><input type="radio" name="q1" value="b"> Store raw SQL queries in HTML</label>
                <label class="opt-label"><input type="radio" name="q1" value="c"> Manage CSS styling rules</label>
            </div>

            <div class="q-card">
                <div class="q-text">Q2. Which file contains standard web application route definitions in Laravel?</div>
                <label class="opt-label"><input type="radio" name="q2" value="a"> routes/web.php</label>
                <label class="opt-label"><input type="radio" name="q2" value="b"> config/app.php</label>
                <label class="opt-label"><input type="radio" name="q2" value="c"> public/index.php</label>
            </div>

            <div class="q-card">
                <div class="q-text">Q3. What is Eloquent ORM used for?</div>
                <label class="opt-label"><input type="radio" name="q3" value="a"> Interacting with Database tables as Object-Oriented models</label>
                <label class="opt-label"><input type="radio" name="q3" value="b"> Compiling Sass files</label>
                <label class="opt-label"><input type="radio" name="q3" value="c"> Generating SSL certificates</label>
            </div>

            <button type="submit" class="btn-submit-quiz">Submit Assessment Quiz <i class="fa-solid fa-paper-plane"></i></button>
        </form>
    </div>
</div>
@endsection
