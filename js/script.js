// DOM লোড হওয়ার পর
document.addEventListener('DOMContentLoaded', function() {
    setupFormSubmissions();
    setupAmountOptions();
    setupModalClose();
});

// ফর্ম সাবমিশন সেটআপ
function setupFormSubmissions() {
    const createLinkForm = document.getElementById('createLinkForm');
    if(createLinkForm) {
        createLinkForm.addEventListener('submit', function(e) {
            e.preventDefault();
            createSalamiLink();
        });
    }
    
    const sendSalamiForm = document.getElementById('sendSalamiForm');
    if(sendSalamiForm) {
        sendSalamiForm.addEventListener('submit', function(e) {
            e.preventDefault();
            sendSalami();
        });
    }
    
    const requestForm = document.getElementById('requestForm');
    if(requestForm) {
        requestForm.addEventListener('submit', function(e) {
            e.preventDefault();
            sendRequest();
        });
    }
}

// অ্যামাউন্ট অপশন সেটআপ
function setupAmountOptions() {
    const amountRadios = document.querySelectorAll('input[name="amount"]');
    amountRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const customDiv = document.getElementById('customAmountDiv');
            if(customDiv) {
                customDiv.style.display = this.value === 'custom' ? 'block' : 'none';
            }
        });
    });
    
    const requestRadios = document.querySelectorAll('input[name="request_amount"]');
    requestRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const customDiv = document.getElementById('requestCustomAmountDiv');
            if(customDiv) {
                customDiv.style.display = this.value === 'custom' ? 'block' : 'none';
            }
        });
    });
}

// মডেল ক্লোজ
function setupModalClose() {
    window.closeModal = function() {
        const modal = document.getElementById('thanksModal');
        if(modal) modal.style.display = 'none';
    };
    
    window.closeRequestModal = function() {
        const modal = document.getElementById('requestSuccessModal');
        if(modal) modal.style.display = 'none';
    };
    
    window.addEventListener('click', function(e) {
        if(e.target.classList && e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
    });
}

// সালামি লিংক তৈরি
function createSalamiLink() {
    const name = document.getElementById('name')?.value || '';
    const mobile = document.getElementById('mobile')?.value;
    const bkash = document.getElementById('bkash')?.value;
    const nagad = document.getElementById('nagad')?.value;
    const note = document.getElementById('linkNote')?.value || '';
    
    if(!mobile) {
        alert('মোবাইল নম্বর দিন');
        return;
    }
    
    if(!bkash && !nagad) {
        alert('বিকাশ অথবা নগদ নম্বর দিন');
        return;
    }
    
    if(!validatePhone(mobile)) {
        alert('সঠিক মোবাইল নম্বর দিন');
        return;
    }
    
    const formData = {
        name: name,
        mobile: mobile,
        bkash: bkash || null,
        nagad: nagad || null,
        note: note
    };
    
    fetch('php/create-link.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const linkResult = document.getElementById('linkResult');
            const generatedLink = document.getElementById('generatedLink');
            generatedLink.value = data.link;
            linkResult.style.display = 'block';
            
            document.getElementById('createLinkForm').reset();
            document.getElementById('notifications').style.display = 'block';
            loadNotifications(data.user_id);
            
            alert('✅ লিংক সফলভাবে তৈরি হয়েছে!');
        } else {
            alert('❌ ' + (data.message || 'কিছু সমস্যা হয়েছে'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ নেটওয়ার্ক সমস্যা হয়েছে');
    });
}

// সালামি পাঠান
function sendSalami() {
    let amount = document.querySelector('input[name="amount"]:checked');
    let finalAmount = '';
    
    if(amount) {
        if(amount.value === 'custom') {
            finalAmount = document.getElementById('customAmount')?.value;
            if(!finalAmount) {
                alert('পরিমাণ লিখুন');
                return;
            }
        } else {
            finalAmount = amount.value;
        }
    } else {
        alert('সালামির পরিমাণ সিলেক্ট করুন');
        return;
    }
    
    const linkCode = document.getElementById('linkCode')?.value;
    const senderName = document.getElementById('senderName')?.value || '';
    const senderMobile = document.getElementById('senderMobile')?.value;
    const paymentMethod = document.getElementById('senderPaymentMethod')?.value;
    const paymentNumber = document.getElementById('senderPaymentNumber')?.value;
    const note = document.getElementById('senderNote')?.value || '';
    
    if(!linkCode || !senderMobile || !paymentMethod || !paymentNumber) {
        alert('সব তথ্য দিন');
        return;
    }
    
    const formData = {
        link_code: linkCode,
        sender_name: senderName,
        sender_mobile: senderMobile,
        payment_method: paymentMethod,
        payment_number: paymentNumber,
        amount: finalAmount,
        note: note
    };
    
    fetch('php/send-salami.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showThanksModal();
            document.getElementById('sendSalamiForm').reset();
            
            const userId = localStorage.getItem('userId');
            if(userId) loadNotifications(userId);
        } else {
            alert('❌ ' + (data.message || 'কিছু সমস্যা হয়েছে'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ নেটওয়ার্ক সমস্যা হয়েছে');
    });
}

// রিকোয়েস্ট পাঠান
function sendRequest() {
    let amount = document.querySelector('input[name="request_amount"]:checked');
    let finalAmount = '';
    
    if(amount && amount.value === 'custom') {
        finalAmount = document.getElementById('requestCustomAmount')?.value || '';
    } else if(amount) {
        finalAmount = amount.value;
    }
    
    const requesterName = document.getElementById('requesterName')?.value || '';
    const requesterMobile = document.getElementById('requesterMobile')?.value;
    const targetMobile = document.getElementById('targetMobile')?.value;
    const note = document.getElementById('requestNote')?.value || '';
    
    if(!requesterMobile || !targetMobile) {
        alert('মোবাইল নম্বর দিন');
        return;
    }
    
    const formData = {
        requester_name: requesterName,
        requester_mobile: requesterMobile,
        target_mobile: targetMobile,
        amount: finalAmount,
        note: note
    };
    
    fetch('php/send-request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: 'request', data: formData })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const msg = document.getElementById('requestSuccessMessage');
            if(msg) msg.textContent = `আপনার রিকোয়েস্ট আইডি: ${data.request_id}`;
            document.getElementById('requestSuccessModal').style.display = 'flex';
            document.getElementById('requestForm').reset();
        } else {
            alert('❌ ' + (data.message || 'কিছু সমস্যা হয়েছে'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ নেটওয়ার্ক সমস্যা হয়েছে');
    });
}

// নোটিফিকেশন লোড
function loadNotifications(userId) {
    localStorage.setItem('userId', userId);
    
    fetch(`php/get-notifications.php?user_id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if(data.success && data.notifications && data.notifications.length > 0) {
                displayNotifications(data.notifications);
            } else {
                const container = document.getElementById('notificationList');
                if(container) container.innerHTML = '<p class="text-center">📭 এখনো কোনো সালামি পাননি</p>';
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayNotifications(notifications) {
    const container = document.getElementById('notificationList');
    if(!container) return;
    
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

function showThanksModal() {
    const modal = document.getElementById('thanksModal');
    if(modal) modal.style.display = 'flex';
    setTimeout(() => {
        if(modal) modal.style.display = 'none';
    }, 3000);
}

function validatePhone(phone) {
    const phoneRegex = /^01[3-9]\d{8}$/;
    return phoneRegex.test(phone);
}

function loadLinkInfo(linkCode) {
    fetch(`php/get-link-info.php?code=${linkCode}`)
        .then(res => res.json())
        .then(data => {
            if(data.success && data.link) {
                displayLinkInfo(data.link);
            }
        });
}

function displayLinkInfo(link) {
    const infoDiv = document.getElementById('linkInfoDisplay');
    if(!infoDiv) return;
    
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
                ${paymentNumbers || '<li>উপরে দেখানো নম্বরে টাকা পাঠান</li>'}
                <li>পরিমাণ ইনপুট দিন</li>
                <li>পিন দিয়ে কনফার্ম করুন</li>
                <li>টাকা পাঠানোর পর নিচের "সালামি পাঠিয়েছি" বাটনে ক্লিক করুন</li>
            </ol>
        `;
    }
}

// পেজ লোডে লিংক চেক
window.addEventListener('load', function() {
    const linkCode = localStorage.getItem('linkCode');
    if(linkCode) {
        const linkField = document.getElementById('linkCode');
        if(linkField) linkField.value = linkCode;
        loadLinkInfo(linkCode);
        localStorage.removeItem('linkCode');
    }
    
    const userId = localStorage.getItem('userId');
    if(userId) {
        const notifSection = document.getElementById('notifications');
        if(notifSection) notifSection.style.display = 'block';
        loadNotifications(userId);
    }
});