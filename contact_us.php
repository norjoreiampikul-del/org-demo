<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ติดต่อเรา — สมาคมวิศวกรรมชีวการแพทย์ไทย</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    :root{
      --primary:#10B981;
      --primary-dark:#059669;
      --secondary:#34D399;
      --accent:#EF4444;
      --white:#FFFFFF;
      --gray-50:#F9FAFB;
      --gray-100:#F3F4F6;
      --gray-200:#E5E7EB;
      --gray-300:#D1D5DB;
      --gray-400:#9CA3AF;
      --gray-500:#6B7280;
      --gray-600:#4B5563;
      --gray-700:#374151;
      --gray-800:#1F2937;
      --gray-900:#111827;
      --text:#111827;
      --text-light:#6B7280;
      --shadow-sm:0 1px 2px 0 rgba(0,0,0,0.05);
      --shadow:0 4px 6px -1px rgba(0,0,0,0.1);
      --shadow-md:0 10px 15px -3px rgba(0,0,0,0.1);
      --shadow-lg:0 20px 25px -5px rgba(0,0,0,0.1);
      --radius-sm:10px;
      --radius-md:14px;
      --radius-lg:18px;
      --container:1800px;
      --header-h:100px;
    }
    *{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{
      font-family:'Kanit',system-ui,-apple-system,sans-serif;
      background:var(--gray-50);
      color:var(--text);
      line-height:1.6;
      overflow-x:hidden;
      padding-top:var(--header-h);
    }
    
    header{position:fixed;top:0;left:0;right:0;z-index:1000}
    a{color:inherit;text-decoration:none;transition:all .25s}
    img{max-width:100%;display:block}
    .container{
      max-width:var(--container);
      margin:0 auto;
      padding:0 24px;
    }

    /* Hero */
    .page-hero{
      padding:80px 0 60px;
      background:linear-gradient(135deg,#ecfdf5,#f0fdf4);
      position:relative;
      overflow:hidden;
    }
    .page-hero::before{
      content:'';
      position:absolute;
      top:-50%;
      right:-20%;
      width:600px;
      height:600px;
      background:radial-gradient(circle,rgba(16,185,129,0.1),transparent);
      border-radius:50%;
    }
    .hero-content{
      position:relative;
      text-align:center;
      max-width:900px;
      margin:0 auto;
    }
    .page-hero .title{
      font-size:clamp(2.5rem,5vw,4rem);
      font-weight:900;
      letter-spacing:-.03em;
      background:linear-gradient(135deg,var(--gray-900),var(--gray-700));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      margin-bottom:16px;
    }
    .page-hero .subtitle{
      color:var(--text-light);
      font-size:1.2rem;
      font-weight:400;
      max-width:700px;
      margin:0 auto;
    }

    /* Content */
    .content-section{
      padding:60px 0 100px;
    }
    .content-grid{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:40px;
      align-items:start;
    }

    /* Contact Form */
    .contact-form{
      background:var(--white);
      border:2px solid var(--gray-200);
      border-radius:20px;
      padding:40px;
      transition:all .3s;
    }
    .contact-form:hover{
      box-shadow:var(--shadow-lg);
      border-color:var(--gray-300);
    }
    .form-header{
      margin-bottom:32px;
    }
    .form-header h2{
      font-size:1.8rem;
      font-weight:800;
      color:var(--gray-900);
      margin-bottom:8px;
    }
    .form-header p{
      color:var(--text-light);
      font-size:1rem;
    }
    .form-group{
      margin-bottom:24px;
    }
    .form-label{
      display:block;
      font-weight:700;
      color:var(--gray-700);
      margin-bottom:10px;
      font-size:1rem;
    }
    .form-label .required{
      color:var(--accent);
    }
    .form-input,
    .form-textarea,
    .form-select{
      width:100%;
      padding:14px 18px;
      border:2px solid var(--gray-200);
      border-radius:12px;
      font-family:'Kanit',sans-serif;
      font-size:1rem;
      color:var(--gray-900);
      background:var(--white);
      transition:all .25s;
    }
    .form-input:focus,
    .form-textarea:focus,
    .form-select:focus{
      outline:none;
      border-color:var(--primary);
      box-shadow:0 0 0 3px rgba(16,185,129,0.1);
    }
    .form-textarea{
      min-height:140px;
      resize:vertical;
    }
    .form-button{
      width:100%;
      padding:16px 32px;
      background:linear-gradient(135deg,var(--primary),var(--secondary));
      color:#fff;
      border:none;
      border-radius:12px;
      font-family:'Kanit',sans-serif;
      font-size:1.1rem;
      font-weight:800;
      cursor:pointer;
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .form-button:hover{
      transform:translateY(-3px);
      box-shadow:0 10px 30px rgba(16,185,129,0.3);
    }
    .form-button:active{
      transform:translateY(-1px);
    }

    /* Contact Info Cards */
    .info-cards{
      display:flex;
      flex-direction:column;
      gap:24px;
    }
    .info-card{
      background:var(--white);
      border:2px solid var(--gray-200);
      border-radius:18px;
      padding:32px;
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
      position:relative;
      overflow:hidden;
    }
    .info-card::before{
      content:'';
      position:absolute;
      top:0;
      left:0;
      width:6px;
      height:100%;
      background:linear-gradient(135deg,var(--primary),var(--secondary));
      transform:scaleY(0);
      transition:transform .3s;
    }
    .info-card:hover{
      transform:translateY(-8px);
      box-shadow:var(--shadow-lg);
      border-color:var(--primary);
    }
    .info-card:hover::before{
      transform:scaleY(1);
    }
    .info-icon{
      width:64px;
      height:64px;
      background:linear-gradient(135deg,var(--primary-dark),var(--primary));
      border-radius:14px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:32px;
      margin-bottom:20px;
      box-shadow:var(--shadow-md);
    }
    .info-card h3{
      font-size:1.4rem;
      font-weight:800;
      color:var(--gray-900);
      margin-bottom:12px;
    }
    .info-card p{
      color:var(--text-light);
      font-size:1rem;
      line-height:1.7;
      margin-bottom:8px;
    }
    .info-card a{
      color:var(--primary);
      font-weight:700;
      display:inline-flex;
      align-items:center;
      gap:6px;
    }
    .info-card a:hover{
      color:var(--primary-dark);
    }

    /* Special Card */
    .special-card{
      background:linear-gradient(135deg,var(--primary),var(--secondary));
      color:#fff;
      position:relative;
      overflow:hidden;
    }
    .special-card::before{
      content:'';
      position:absolute;
      top:-50%;
      right:-50%;
      width:200%;
      height:200%;
      background:radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    }
    .special-card .info-icon{
      background:rgba(255,255,255,0.25);
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }
    .special-card h3{
      color:#fff;
      position:relative;
      z-index:1;
    }
    .special-card p{
      color:rgba(255,255,255,0.95);
      position:relative;
      z-index:1;
    }
    .special-card a{
      color:#fff;
      background:rgba(255,255,255,0.2);
      padding:10px 18px;
      border-radius:8px;
      border:2px solid rgba(255,255,255,0.3);
      font-weight:800;
      position:relative;
      z-index:1;
    }
    .special-card a:hover{
      background:rgba(255,255,255,0.3);
      transform:translateX(5px);
    }

    /* Map Section */
    .map-section{
      margin-top:60px;
      background:var(--white);
      border:2px solid var(--gray-200);
      border-radius:20px;
      overflow:hidden;
      box-shadow:var(--shadow-md);
    }
    .map-header{
      padding:32px 40px;
      border-bottom:2px solid var(--gray-200);
    }
    .map-header h2{
      font-size:1.8rem;
      font-weight:800;
      color:var(--gray-900);
      display:flex;
      align-items:center;
      gap:12px;
    }
    .map-container{
      height:450px;
      background:var(--gray-100);
      position:relative;
    }
    .map-container iframe{
      width:100%;
      height:100%;
      border:none;
    }

    /* Success Message */
    .success-message{
      display:none;
      background:linear-gradient(135deg,#d1fae5,#a7f3d0);
      border:2px solid var(--primary);
      border-radius:12px;
      padding:20px;
      margin-bottom:24px;
      color:var(--primary-dark);
      font-weight:700;
      text-align:center;
    }
    .success-message.show{
      display:block;
      animation:slideDown 0.4s ease-out;
    }
    @keyframes slideDown{
      from{opacity:0;transform:translateY(-10px)}
      to{opacity:1;transform:translateY(0)}
    }

    /* Responsive */
    @media (max-width: 1024px){
      .content-grid{
        grid-template-columns:1fr;
      }
    }
    @media (max-width: 768px){
      .page-hero{
        padding:60px 0 40px;
      }
      .page-hero .title{
        font-size:2rem;
      }
      .contact-form,
      .info-card{
        padding:24px;
      }
      .content-section{
        padding:40px 0 60px;
      }
    }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>

  <main id="main-content">
    <!-- Hero -->
    <section class="page-hero">
      <div class="container">
        <div class="hero-content">
          <h1 class="title">ติดต่อเรา</h1>
          <p class="subtitle">พร้อมให้ข้อมูล ตอบคำถาม และรับฟังความคิดเห็นจากคุณ</p>
        </div>
      </div>
    </section>

    <!-- Content -->
    <section class="content-section">
      <div class="container">
        <div class="content-grid">
          <!-- Contact Form -->
          <div class="contact-form">
            <div class="form-header">
              <h2>ส่งข้อความถึงเรา</h2>
              <p>กรุณากรอกข้อมูลด้านล่าง เราจะตอบกลับโดยเร็วที่สุด</p>
            </div>

            <div class="success-message" id="successMessage">
              ✅ ส่งข้อความสำเร็จ! เราจะติดต่อกลับโดยเร็ว
            </div>

            <form id="contactForm">
              <div class="form-group">
                <label class="form-label" for="name">
                  ชื่อ-นามสกุล <span class="required">*</span>
                </label>
                <input type="text" id="name" class="form-input" placeholder="กรอกชื่อของคุณ" required>
              </div>

              <div class="form-group">
                <label class="form-label" for="email">
                  อีเมล <span class="required">*</span>
                </label>
                <input type="email" id="email" class="form-input" placeholder="example@email.com" required>
              </div>

              <div class="form-group">
                <label class="form-label" for="phone">
                  เบอร์โทรศัพท์
                </label>
                <input type="tel" id="phone" class="form-input" placeholder="0XX-XXX-XXXX">
              </div>

              <div class="form-group">
                <label class="form-label" for="subject">
                  หัวข้อ <span class="required">*</span>
                </label>
                <select id="subject" class="form-select" required>
                  <option value="">-- เลือกหัวข้อ --</option>
                  <option value="membership">สอบถามการสมัครสมาชิก</option>
                  <option value="event">สอบถามกิจกรรม/อบรม</option>
                  <option value="research">ความร่วมมือด้านงานวิจัย</option>
                  <option value="general">สอบถามทั่วไป</option>
                  <option value="other">อื่นๆ</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label" for="message">
                  ข้อความ <span class="required">*</span>
                </label>
                <textarea id="message" class="form-textarea" placeholder="เขียนข้อความของคุณที่นี่..." required></textarea>
              </div>

              <button type="submit" class="form-button">
                ส่งข้อความ
              </button>
            </form>
          </div>

          <!-- Contact Info -->
          <div class="info-cards">
            <div class="info-card">
              <div class="info-icon">📍</div>
              <h3>ที่อยู่สำนักงาน</h3>
              <p>สมาคมวิศวกรรมชีวการแพทย์ไทย</p>
              <p>222/24 หมู่ที่ 3 ถนนบางกรวย-ไทรน้อย</p>
              <p>ตำบลบางรักพัฒนา อำเภอบางบัวทอง</p>
              <p>จังหวัดนนทบุรี 11110</p>
            </div>

            <div class="info-card">
              <div class="info-icon">📞</div>
              <h3>ติดต่อเรา</h3>
              <p><strong>โทรศัพท์:</strong> 02-441-4255</p>
              <p><strong>อีเมล:</strong></p>
              <a href="mailto:info@thaibme.org">info@thaibme.org →</a>
            </div>

            <div class="info-card">
              <div class="info-icon">⏰</div>
              <h3>เวลาทำการ</h3>
              <p><strong>จันทร์ - ศุกร์</strong></p>
              <p>09:00 - 17:00 น.</p>
              <p style="margin-top:12px"><strong>เสาร์ - อาทิตย์</strong></p>
              <p>ปิดทำการ</p>
            </div>

            <div class="info-card special-card">
              <div class="info-icon">💬</div>
              <h3>ติดตามเราบนโซเชียลมีเดีย</h3>
              <p style="margin-bottom:16px">รับข่าวสารและอัปเดตล่าสุดจากสมาคม</p>
              <a href="#">Facebook →</a>
            </div>
          </div>
        </div>

        <!-- Map -->
        <div class="map-section">
          <div class="map-header">
            <h2><span>🗺️</span>แผนที่</h2>
          </div>
          <div class="map-container">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4593.661872685692!2d100.3723009!3d13.9232526!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e28f522c94290f%3A0xd17219f2c96cae03!2sMU%20Plus!5e1!3m2!1sen!2sth!4v1763069321565!5m2!1sen!2sth" 
              width="600" height="450" style="border:0;" 
              allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>

  <script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Show success message
      const successMsg = document.getElementById('successMessage');
      successMsg.classList.add('show');
      
      // Reset form
      this.reset();
      
      // Scroll to success message
      successMsg.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      
      // Hide success message after 5 seconds
      setTimeout(() => {
        successMsg.classList.remove('show');
      }, 5000);
    });
  </script>
</body>
</html>