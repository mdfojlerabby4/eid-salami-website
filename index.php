<?php
// লিংক প্যারামিটার চেক
$linkCode = isset($_GET['link']) ? $_GET['link'] : '';
if($linkCode) {
    echo "<script>localStorage.setItem('linkCode', '$linkCode');</script>";
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ঈদ সালামি - ঈদের সালামি পাঠান ও গ্রহণ করুন</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .developer-badge {
            background: linear-gradient(135deg, #f1c40f, #e67e22);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .notification-item {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            border-left: 4px solid #27ae60;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .notification-item .amount {
            font-size: 1.3rem;
            font-weight: bold;
            color: #27ae60;
        }
        .link-result {
            margin-top: 30px;
            padding: 20px;
            background: #d4edda;
            border-radius: 8px;
            border: 2px solid #28a745;
        }
        .link-box {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .link-box input {
            flex: 1;
            padding: 10px;
            border: 2px solid #28a745;
            border-radius: 5px;
            font-size: 1rem;
        }
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            max-width: 400px;
            position: relative;
        }
        .modal-content .close {
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 1.5rem;
            cursor: pointer;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #27ae60;
            color: white;
        }
        .btn-primary:hover {
            background: #219a52;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: transparent;
            border: 2px solid #27ae60;
            color: #27ae60;
        }
        .btn-secondary:hover {
            background: #27ae60;
            color: white;
        }
        .btn-block {
            width: 100%;
        }
        .btn-small {
            padding: 8px 15px;
            font-size: 0.9rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            border-color: #27ae60;
            outline: none;
        }
        .amount-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 10px;
        }
        .amount-option {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
        }
        .amount-option:hover {
            border-color: #27ae60;
            background: #e8f5e9;
        }
        .header {
            background: linear-gradient(135deg, #27ae60, #f39c12);
            color: white;
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .hero {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-align: center;
            padding: 80px 0;
        }
        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        .section {
            padding: 60px 0;
        }
        .section-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 40px;
            color: #333;
        }
        .bg-light {
            background: #f8f9fa;
        }
        .form-container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 30px 0;
        }
        .payment-instructions {
            background: #f0f7ff;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #27ae60;
        }
        .link-info-card {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .link-info-card h3 {
            color: #27ae60;
            margin-bottom: 10px;
        }
        .link-info-card .name {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .link-info-card .note {
            font-style: italic;
            color: #666;
            margin-top: 10px;
            padding: 10px;
            background: white;
            border-radius: 5px;
        }
        @media (max-width: 768px) {
            .header .container {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            nav ul {
                margin-top: 15px;
                justify-content: center;
                flex-wrap: wrap;
            }
            .hero h2 {
                font-size: 1.8rem;
            }
            .form-container {
                padding: 20px;
            }
            .amount-options {
                grid-template-columns: 1fr 1fr;
            }
        }
        .text-center {
            text-align: center;
        }
        .payment-number {
            font-weight: bold;
            color: #27ae60;
            font-size: 1.1rem;
        }
        .optional-text {
            font-size: 0.8rem;
            color: #999;
            margin-top: 3px;
        }
        .flex-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .flex-row .form-group {
            flex: 1;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-moon" style="font-size: 2rem;"></i>
                <h1>ঈদ সালামি</h1>
            </div>
            <div class="developer-badge">
                <i class="fas fa-code"></i>
                <span>Md. Fojle Rabby</span>
                <i class="fas fa-star"></i>
            </div>
            <nav>
                <ul style="display: flex; list-style: none; gap: 20px;">
                    <li><a href="#home" style="color: white; text-decoration: none;">হোম</a></li>
                    <li><a href="#send" style="color: white; text-decoration: none;">সালামি পাঠান</a></li>
                    <li><a href="#create-link" style="color: white; text-decoration: none;">লিংক তৈরি</a></li>
                    <li><a href="#request" style="color: white; text-decoration: none;">রিকোয়েস্ট</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home" class="hero">
        <div class="container">
            <h2>ঈদ সালামি পাঠান ও গ্রহণ করুন</h2>
            <p>সহজেই বিকাশ/নগদের মাধ্যমে ঈদ সালামি পাঠান এবং আপনার সালামি লিংক তৈরি করুন</p>
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="#create-link" class="btn btn-primary">আপনার লিংক তৈরি করুন</a>
                <a href="#send" class="btn btn-secondary">সালামি পাঠান</a>
            </div>
        </div>
    </section>

    <!-- লিংক তৈরি ফর্ম -->
    <section id="create-link" class="section">
        <div class="container">
            <h2 class="section-title">আপনার সালামি লিংক তৈরি করুন</h2>
            <div class="form-container">
                <form id="createLinkForm">
                    <div class="form-group">
                        <label for="name">আপনার নাম <span style="color: #999;">(ঐচ্ছিক)</span></label>
                        <input type="text" id="name" name="name" placeholder="যেমন: আব্দুর রহমান">
                        <small class="optional-text">যদি নাম দেন, লিংকে দেখাবে</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="mobile">মোবাইল নম্বর *</label>
                        <input type="tel" id="mobile" name="mobile" placeholder="01xxxxxxxxx" required>
                        <small>যে নম্বরে সালামি পেতে চান</small>
                    </div>
                    
                    <div class="form-group">
                        <label>পেমেন্ট নম্বর (কমপক্ষে একটি দিতে হবে) *</label>
                        <div class="flex-row">
                            <div style="flex: 1;">
                                <input type="tel" id="bkash" placeholder="বিকাশ নম্বর (ঐচ্ছিক)">
                            </div>
                            <div style="flex: 1;">
                                <input type="tel" id="nagad" placeholder="নগদ নম্বর (ঐচ্ছিক)">
                            </div>
                        </div>
                        <small>বিকাশ বা নগদ যেকোনো একটি দিলেই হবে, দুটো দিলে দুটোই দেখাবে</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="linkNote">নোট (ঐচ্ছিক)</label>
                        <textarea id="linkNote" name="note" rows="3" placeholder="যেমন: ঈদ মোবারক! আপনার জন্য শুভ কামনা..."></textarea>
                        <small>এই নোটটি আপনার লিংকে ক্লিক করলে সবার দেখাবে</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">সালামি লিংক তৈরি করুন</button>
                </form>
                
                <div id="linkResult" class="link-result" style="display: none;">
                    <h3>🎉 আপনার সালামি লিংক তৈরি হয়েছে!</h3>
                    <div class="link-box">
                        <input type="text" id="generatedLink" readonly>
                        <button onclick="copyLink()" class="btn btn-primary btn-small">কপি</button>
                    </div>
                    <p style="margin-top: 10px;">এই লিংকটি আপনার আত্মীয়-স্বজনকে পাঠিয়ে দিন।</p>
                </div>
            </div>
        </div>
    </section>

    <!-- নোটিফিকেশন সেকশন -->
    <section id="notifications" class="section bg-light" style="display: none;">
        <div class="container">
            <h2 class="section-title">📬 আপনার নোটিফিকেশন</h2>
            <div id="notificationList" style="max-width: 700px; margin: 0 auto;"></div>
        </div>
    </section>

    <!-- সালামি পাঠান ফর্ম -->
    <section id="send" class="section">
        <div class="container">
            <h2 class="section-title">💰 সালামি পাঠান</h2>
            <div class="form-container">
                <div id="linkInfoDisplay" style="display: none;"></div>
                
                <form id="sendSalamiForm">
                    <div class="form-group">
                        <label for="linkCode">সালামি লিংক কোড *</label>
                        <input type="text" id="linkCode" name="link_code" placeholder="লিংক থেকে কোডটি কপি করে এখানে দিন" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="senderName">আপনার নাম <span style="color: #999;">(ঐচ্ছিক)</span></label>
                        <input type="text" id="senderName" placeholder="যেমন: আব্দুল্লাহ">
                    </div>
                    
                    <div class="form-group">
                        <label for="senderMobile">আপনার মোবাইল নম্বর *</label>
                        <input type="tel" id="senderMobile" placeholder="01xxxxxxxxx" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="senderPaymentMethod">পেমেন্ট মেথড *</label>
                        <select id="senderPaymentMethod" required>
                            <option value="">সিলেক্ট করুন</option>
                            <option value="bkash">বিকাশ</option>
                            <option value="nagad">নগদ</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="senderPaymentNumber">যে নম্বর থেকে টাকা পাঠিয়েছেন *</label>
                        <input type="tel" id="senderPaymentNumber" placeholder="01xxxxxxxxx" required>
                    </div>
                    
                    <div class="form-group">
                        <label>সালামির পরিমাণ *</label>
                        <div class="amount-options">
                            <label class="amount-option">
                                <input type="radio" name="amount" value="100"> ১০০ (ছোট)
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="amount" value="200"> ২০০ (মোটামুটি)
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="amount" value="500"> ৫০০ (বড়)
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="amount" value="1000"> ১০০০ (ওয়াও)
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="amount" value="custom"> অন্যান্য
                            </label>
                        </div>
                        <div id="customAmountDiv" style="display: none; margin-top: 10px;">
                            <input type="number" id="customAmount" placeholder="আপনার পরিমাণ লিখুন" min="1">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="senderNote">আপনার নোট <span style="color: #999;">(ঐচ্ছিক)</span></label>
                        <textarea id="senderNote" rows="3" placeholder="যেমন: ঈদ মোবারক! আপনার জন্য শুভ কামনা..."></textarea>
                    </div>
                    
                    <div id="paymentInstructions" class="payment-instructions">
                        <h4>📌 টাকা পাঠানোর নিয়ম:</h4>
                        <ol>
                            <li>আপনার বিকাশ/নগদ মেনু থেকে "সেন্ড মানি" সিলেক্ট করুন</li>
                            <li>নিচে দেখানো নম্বরে টাকা পাঠান</li>
                            <li>পরিমাণ ইনপুট দিন</li>
                            <li>পিন দিয়ে কনফার্ম করুন</li>
                            <li>টাকা পাঠানোর পর নিচের বাটনে ক্লিক করুন</li>
                        </ol>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">✅ সালামি পাঠিয়েছি</button>
                </form>
            </div>
        </div>
    </section>

    <!-- রিকোয়েস্ট ফর্ম -->
    <section id="request" class="section bg-light">
        <div class="container">
            <h2 class="section-title">📢 সালামি রিকোয়েস্ট পাঠান</h2>
            <div class="form-container">
                <form id="requestForm">
                    <div class="form-group">
                        <label for="requesterName">আপনার নাম <span style="color: #999;">(ঐচ্ছিক)</span></label>
                        <input type="text" id="requesterName" placeholder="যেমন: আব্দুর রহমান">
                    </div>
                    
                    <div class="form-group">
                        <label for="requesterMobile">আপনার মোবাইল নম্বর *</label>
                        <input type="tel" id="requesterMobile" placeholder="01xxxxxxxxx" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="targetMobile">যাকে রিকোয়েস্ট করবেন (মোবাইল) *</label>
                        <input type="tel" id="targetMobile" placeholder="01xxxxxxxxx" required>
                    </div>
                    
                    <div class="form-group">
                        <label>পরিমাণ <span style="color: #999;">(ঐচ্ছিক)</span></label>
                        <div class="amount-options">
                            <label class="amount-option">
                                <input type="radio" name="request_amount" value="100"> ১০০
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="request_amount" value="200"> ২০০
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="request_amount" value="500"> ৫০০
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="request_amount" value="1000"> ১০০০
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="request_amount" value="custom"> অন্যান্য
                            </label>
                        </div>
                        <div id="requestCustomAmountDiv" style="display: none; margin-top: 10px;">
                            <input type="number" id="requestCustomAmount" placeholder="পরিমাণ লিখুন">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="requestNote">নোট <span style="color: #999;">(ঐচ্ছিক)</span></label>
                        <textarea id="requestNote" rows="3" placeholder="যেমন: ঈদ মোবারক! একটু সালামি পাঠাবেন?"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">📨 রিকোয়েস্ট পাঠান</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <i class="fas fa-moon" style="font-size: 1.5rem; color: #f1c40f;"></i>
            <p style="margin: 10px 0;">ঈদ সালামি - ঈদের আনন্দ ভাগ করে নিন</p>
            <p>Developed with <i class="fas fa-heart" style="color: #e74c3c;"></i> by Md. Fojle Rabby</p>
        </div>
    </footer>

    <div id="thanksModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <i class="fas fa-check-circle" style="font-size: 4rem; color: #27ae60;"></i>
            <h2>জাজাকাল্লাহ খাইরান!</h2>
            <p>আপনার সালামি পাঠানোর তথ্য সংরক্ষণ করা হয়েছে।</p>
            <p style="font-size: 1.2rem;">ঈদ মোবারক! 🎉</p>
        </div>
    </div>

    <div id="requestSuccessModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeRequestModal()">&times;</span>
            <i class="fas fa-check-circle" style="font-size: 4rem; color: #27ae60;"></i>
            <h2>রিকোয়েস্ট পাঠানো হয়েছে!</h2>
            <p id="requestSuccessMessage"></p>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        function copyLink() {
            const link = document.getElementById('generatedLink');
            link.select();
            document.execCommand('copy');
            alert('✅ লিংক কপি হয়েছে!');
        }
        function closeModal() {
            document.getElementById('thanksModal').style.display = 'none';
        }
        function closeRequestModal() {
            document.getElementById('requestSuccessModal').style.display = 'none';
        }
        
        // কাস্টম অ্যামাউন্ট দেখান/লুকান
        document.querySelectorAll('input[name="amount"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('customAmountDiv').style.display = 
                    this.value === 'custom' ? 'block' : 'none';
            });
        });
        document.querySelectorAll('input[name="request_amount"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('requestCustomAmountDiv').style.display = 
                    this.value === 'custom' ? 'block' : 'none';
            });
        });
        
        // পেজ লোড হলে লিংক চেক
        window.addEventListener('load', function() {
            const linkCode = localStorage.getItem('linkCode');
            if(linkCode) {
                document.getElementById('linkCode').value = linkCode;
                loadLinkInfo(linkCode);
                localStorage.removeItem('linkCode');
            }
            
            const userId = localStorage.getItem('userId');
            if(userId) {
                document.getElementById('notifications').style.display = 'block';
                loadNotifications(userId);
            }
        });
        
        function loadLinkInfo(linkCode) {
            fetch(`php/get-link-info.php?code=${linkCode}`)
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        displayLinkInfo(data.link);
                    }
                });
        }
        
        function displayLinkInfo(link) {
            const infoDiv = document.getElementById('linkInfoDisplay');
            let paymentNumbers = '';
            if(link.bkash_number) paymentNumbers += `<li>বিকাশ: <strong class="payment-number">${link.bkash_number}</strong></li>`;
            if(link.nagad_number) paymentNumbers += `<li>নগদ: <strong class="payment-number">${link.nagad_number}</strong></li>`;
            
            infoDiv.innerHTML = `
                <div class="link-info-card">
                    <h3>📌 প্রাপকের তথ্য</h3>
                    ${link.name ? `<div class="name">👤 ${link.name}</div>` : ''}
                    <div>📱 মোবাইল: ${link.mobile}</div>
                    ${link.note ? `<div class="note">📝 "${link.note}"</div>` : ''}
                    <div style="margin-top: 15px;">
                        <strong>💰 টাকা পাঠানোর নম্বর:</strong>
                        <ul>${paymentNumbers}</ul>
                    </div>
                </div>
            `;
            infoDiv.style.display = 'block';
            
            const instructions = document.getElementById('paymentInstructions');
            if(instructions) {
                instructions.innerHTML = `
                    <h4>📌 টাকা পাঠানোর নিয়ম:</h4>
                    <ol>
                        ${paymentNumbers ? paymentNumbers.split('<li>').map(l => `<li>${l}`).join('') : '<li>উপরে দেখানো নম্বরে টাকা পাঠান</li>'}
                        <li>পরিমাণ ইনপুট দিন</li>
                        <li>পিন দিয়ে কনফার্ম করুন</li>
                        <li>টাকা পাঠানোর পর নিচের "সালামি পাঠিয়েছি" বাটনে ক্লিক করুন</li>
                    </ol>
                `;
            }
        }
        
        function loadNotifications(userId) {
            fetch(`php/get-notifications.php?user_id=${userId}`)
                .then(res => res.json())
                .then(data => {
                    if(data.success && data.notifications.length > 0) {
                        displayNotifications(data.notifications);
                    } else {
                        document.getElementById('notificationList').innerHTML = '<p class="text-center">📭 এখনো কোনো সালামি পাননি</p>';
                    }
                });
        }
        
        function displayNotifications(notifications) {
            const container = document.getElementById('notificationList');
            let html = '';
            notifications.forEach(n => {
                html += `
                    <div class="notification-item">
                        <div class="amount">💰 ${n.amount} টাকা</div>
                        <div>📱 পাঠিয়েছেন: ${n.sender_mobile} ${n.sender_name ? `(${n.sender_name})` : ''}</div>
                        ${n.note ? `<div>📝 নোট: "${n.note}"</div>` : ''}
                        <div style="font-size: 0.8rem; color: #999; margin-top: 10px;">${new Date(n.created_at).toLocaleString('bn-BD')}</div>
                    </div>
                `;
            });
            container.innerHTML = html;
        }
    </script>
</body>
</html>