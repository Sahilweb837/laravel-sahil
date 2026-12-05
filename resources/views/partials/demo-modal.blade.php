<!-- ================= BOOK DEMO & OTP MODAL SYSTEM ================= -->
<div class="book-demo" id="bookDemoModal">
    <div class="book-demo-dialog" role="dialog" aria-modal="true" aria-labelledby="bookDemoTitle">
    <span class="close-btn" onclick="closeForm()" role="button" aria-label="Close Book Demo Modal">&times;</span>
    <h2 id="bookDemoTitle"><span>Book Your Demo class</span></h2>
    <form id="bookDemoForm" action="" onsubmit="return false;" novalidate>
        <div class="main-inputs">
            <div>
                <label for="demo_name">Name</label>
                <input type="text" name="name" id="demo_name" placeholder="Your Name" autocomplete="name" required>
            </div>
            <div>
                <label for="demo_course">Select Course</label>
                <select name="course" id="demo_course" class="demo-courses" required>
                </select>
            </div>
            <div>
                <label for="demo_date">Select Date</label>
                <input type="date" name="date" id="demo_date" required>
            </div>
            <div>
                <label for="demo_number">Phone Number</label>
                <input type="tel" name="number" id="demo_number" placeholder="98765-43210" inputmode="numeric" autocomplete="tel" required>
            </div>
            <div>
                <label for="demo_email">Email</label>
                <input type="email" name="email" id="demo_email" placeholder="your@gmail.com" autocomplete="email" required>
            </div>
            <div>
                <label for="demo_address">Address</label>
                <input type="text" name="address" id="demo_address" placeholder="Your full address" autocomplete="street-address">
            </div>
        </div>

        <div class="book-demo-slot">
            <label>Select Slot</label>
            <div class="book-demo-slot-btn">
                <button type="button" class="btn1" id="morningBtn" onclick="shiftSlot('Morning')">
                    <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.66047 13.5123C11.7878 13.5123 13.5123 11.7878 13.5123 9.66047C13.5123 7.53316 11.7878 5.80863 9.66047 5.80863C7.53315 5.80863 5.80862 7.53316 5.80862 9.66047C5.80862 11.7878 7.53315 13.5123 9.66047 13.5123Z" stroke-width="1.2" stroke-miterlimit="10" />
                        <path d="M9.66043 1.3208V3.80876" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M9.66043 15.5122V18.0002" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M1.32108 9.66036H3.80885" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M15.512 9.66036H17.9998" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M3.76312 15.5573L5.52235 13.7983" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M13.7982 5.52266L15.5574 3.76346" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M15.5574 15.5573L13.7982 13.7983" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M5.52235 5.52266L3.76312 3.76346" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                    </svg>
                    <span> Morning</span>
                </button>
                <button type="button" class="btn2" id="eveningBtn" onclick="shiftSlot('Evening')">
                    <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 8C18 4.13487 14.8661 1 11 1C7.13387 1 4 4.13343 4 7.99855" stroke-width="1.2" stroke-miterlimit="10" />
                        <path d="M1 8H21" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M4 10.5H18" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        <path d="M7.5 13H14.5" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                    </svg>
                    <span> Evening</span>
                </button>
            </div>
            <p id="slotWarning" style="color: #ff5532; font-size: 13px; margin-top: 8px; display: none; text-align: center; font-weight: 600;">
                Morning slot is not available after 12 PM for today.
            </p>
        </div>

        <p class="verify_war" id="verify_war"></p>

        <div class="book-demo-submit">
            <button type="button" class="color-btn" id="demoSubmitBtn" onclick="verify()">Submit Your Details</button>
        </div>
    </form>
    </div>
</div>

<div class="background" id="otpModal">
    <div class="otp split-layout">
        <button type="button" class="close-btn" id="closeOtpBtn" aria-label="Close OTP Modal">&times;</button>
        <div class="otp-left">
            <img src="{{ asset('images/otp-illustration.png') }}" alt="OTP Security Illustration" loading="lazy" decoding="async">
        </div>
        <div class="otp-right">
            <form action="" onsubmit="return false;">
                <h3>Verify Mobile Number</h3>
                <div class="otpNumber">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" disabled>
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" disabled>
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" disabled>
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" disabled>
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" disabled>
                </div>
                <div class="error-msg">
                    <span class="error-msg-span"></span>
                </div>
                <p class="otpPara">Verify Captcha To Get OTP</p>
                <div id="recaptcha-container"></div>
                <button type="button" class="otp-btn-verify">Verify OTP &amp; Book Demo</button>
                <div style="text-align:center; margin-top:8px;">
                    <button type="button" id="demoResendOtpBtn" style="background:none; border:none; color:#FF5532; font-size:13px; font-weight:600; cursor:pointer; text-decoration:underline;">Resend OTP</button>
                </div>
                <div style="text-align:center; margin-top:10px;">
                    <button type="button" id="demoResendOtpBtn" style="background:none; border:none; color:#FF5532; font-size:13px; font-weight:600; cursor:pointer; text-decoration:underline;">Resend OTP</button>
                </div>
                <div style="text-align:center; margin-top:10px;">
                    <button type="button" id="demoResendOtpBtn" style="background:none; border:none; color:#ff5532; font-size:13px; font-weight:600; cursor:pointer; text-decoration:underline; padding:4px 8px;">Resend OTP</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ====== SUCCESS MODAL (ANIMATED CARD) ====== -->
<style>
    @keyframes successFadeIn { from { opacity: 0 } to { opacity: 1 } }
    @keyframes successCardPop { 0% { opacity: 0; transform: scale(.7) translateY(40px) } 60% { transform: scale(1.03) translateY(-5px) } 100% { opacity: 1; transform: scale(1) translateY(0) } }
    @keyframes checkBounce { 0% { transform: scale(0); opacity: 0 } 50% { transform: scale(1.3) } 70% { transform: scale(.9) } 100% { transform: scale(1); opacity: 1 } }
    @keyframes checkRing { 0% { box-shadow: 0 0 0 0 rgba(76, 175, 80, .5) } 70% { box-shadow: 0 0 0 20px rgba(76, 175, 80, 0) } 100% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0) } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px) } to { opacity: 1; transform: translateY(0) } }
    @keyframes shimmer { 0% { background-position: -200% 0 } 100% { background-position: 200% 0 } }
    @keyframes confettiFall { 0% { transform: translateY(-10px) rotate(0); opacity: 1 } 100% { transform: translateY(350px) rotate(720deg); opacity: 0 } }

    .success-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, .55); backdrop-filter: blur(6px); z-index: 99999; align-items: center; justify-content: center; animation: successFadeIn .3s ease }
    .success-card { background: #fff; border-radius: 20px; padding: 40px 35px 35px; max-width: 440px; width: 90%; text-align: center; position: relative; overflow: hidden; animation: successCardPop .6s cubic-bezier(.34, 1.56, .64, 1) forwards; box-shadow: 0 25px 80px rgba(0, 0, 0, .25) }
    .success-card .accent-bar { position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #FF5532, #ff7a5c, #4CAF50, #66BB6A); background-size: 200% 100%; animation: shimmer 3s linear infinite }
    .success-card .check-circle { width: 90px; height: 90px; border-radius: 50%; background: linear-gradient(135deg, #4CAF50, #66BB6A); margin: 0 auto 18px; display: flex; align-items: center; justify-content: center; animation: checkBounce .7s .3s cubic-bezier(.34, 1.56, .64, 1) both, checkRing 1.5s .8s ease both }
    .success-card .check-circle span { font-size: 44px; color: #fff; text-shadow: 0 2px 8px rgba(0, 0, 0, .15) }
    .success-card h3 { font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0 0 6px; animation: slideUp .5s .5s ease both }
    .success-card .user-greeting { font-size: 15px; color: #666; line-height: 1.7; margin: 8px 0 0; animation: slideUp .5s .6s ease both }
    .success-card .user-greeting strong { color: #FF5532; font-size: 17px }
    .success-card .info-card { background: linear-gradient(135deg, #f8f9fa, #fff); border-radius: 14px; padding: 18px 20px; margin: 22px 0; border: 1px solid #eee; text-align: left; animation: slideUp .5s .7s ease both }
    .success-card .info-row { display: flex; align-items: center; gap: 10px; padding: 6px 0 }
    .success-card .info-row:not(:last-child) { border-bottom: 1px solid #f0f0f0; padding-bottom: 10px; margin-bottom: 4px }
    .success-card .info-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0 }
    .success-card .info-label { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: .5px }
    .success-card .info-value { font-size: 14px; font-weight: 600; color: #333 }
    .success-card .team-note { font-size: 12px; color: #bbb; margin-bottom: 20px; animation: slideUp .5s .8s ease both }
    .success-card .ok-btn { display: inline-block; padding: 13px 55px; border-radius: 10px; font-size: 15px; font-weight: 700; background: linear-gradient(135deg, #FF5532, #ff7a5c); border: none; color: #fff; cursor: pointer; box-shadow: 0 6px 20px rgba(255, 85, 50, .35); transition: transform .2s, box-shadow .2s; animation: slideUp .5s .9s ease both; letter-spacing: .5px }
    .success-card .ok-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(255, 85, 50, .45) }
    .success-card .close-x { position: absolute; top: 14px; right: 18px; font-size: 22px; font-weight: bold; cursor: pointer; color: #ccc; transition: color .2s; z-index: 2 }
    .success-card .close-x:hover { color: #FF5532 }
    .confetti { position: absolute; width: 8px; height: 8px; top: -10px; border-radius: 2px; animation: confettiFall 2.5s ease-in forwards }
</style>

<div class="success-overlay" id="successModal">
    <div class="success-card">
        <div class="accent-bar"></div>
        <span class="close-x" id="closeSuccessBtn">&times;</span>
        <div id="confettiContainer"></div>
        <div class="check-circle"><span>&#10004;</span></div>
        <h3>Booking Confirmed!</h3>
        <p class="user-greeting">Thank you <strong id="successUserName"></strong>!<br>Your information was successfully received by <strong>Netcoder Technology</strong>.</p>
        <div class="info-card">
            <div class="info-row">
                <div class="info-icon" style="background:#fff3e0;"><i class="fa-regular fa-clock" style="color: #ff9800;"></i></div>
                <div>
                    <div class="info-label">Slot</div>
                    <div class="info-value" id="successSlotText"></div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#e8f5e9;"><i class="fa-regular fa-calendar-check" style="color: #4CAF50;"></i></div>
                <div>
                    <div class="info-label">Date</div>
                    <div class="info-value" id="successDateText"></div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#e3f2fd;"><i class="fa-solid fa-phone-volume" style="color: #2196F3;"></i></div>
                <div>
                    <div class="info-label">What's Next</div>
                    <div class="info-value" style="font-weight:500;color:#666;">Our team will call you shortly</div>
                </div>
            </div>
        </div>
        <p class="team-note">You will receive a confirmation on your email &amp; phone.</p>
        <button class="ok-btn" id="successOkBtn">Got It!</button>
    </div>
</div>
