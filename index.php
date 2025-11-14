<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>สมาคมชีวการแพทย์ไทย — ThaiBME</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    :root{
      --primary:#22C55E;
      --primary-dark:#16A34A;
      --secondary:#EF4444;
      --accent:#6B7280;
      --white:#FFFFFF;
      --gray-50:#F9FAFB;
      --gray-100:#F3F4F6;
      --gray-200:#E5E7EB;
      --gray-300:#D1D5DB;
      --gray-600:#4B5563;
      --gray-700:#374151;
      --gray-900:#111827;
      --text:#1F2937;
      --container:1500px;
      --radius:12px;
      --radius-lg:16px;
      --radius-xl:24px;
      --shadow-sm:0 1px 2px 0 rgba(0,0,0,0.05);
      --shadow:0 4px 6px -1px rgba(0,0,0,0.1);
      --shadow-md:0 10px 15px -3px rgba(0,0,0,0.1);
      --shadow-lg:0 20px 25px -5px rgba(0,0,0,0.1);
      --shadow-xl:0 25px 50px -12px rgba(0,0,0,0.25);
    }
    
    *{box-sizing:border-box;margin:0;padding:0}
    
    html{
      scroll-behavior:smooth;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }
    
    body{
      font-family:'Kanit',system-ui,-apple-system,sans-serif;
      background:var(--white);
      color:var(--text);
      line-height:1.7;
      overflow-x:hidden;
      font-weight:400;
    }
    
    a{color:inherit;text-decoration:none;transition:all .3s cubic-bezier(0.4, 0, 0.2, 1)}
    img{max-width:100%;display:block}
    
    .container{
      max-width:var(--container);
      margin:0 auto;
      padding:0 32px;
    }

    /* Hero Slideshow */
    .hero-slideshow{
      position:relative;
      height:100vh;
      min-height:600px;
      overflow:hidden;
    }

    .slide{
      position:absolute;
      top:0;
      left:0;
      width:100%;
      height:100%;
      opacity:0;
      transition:opacity 1.5s ease-in-out;
      display:flex;
      align-items:center;
    }

    .slide.active{
      opacity:1;
      z-index:1;
    }

    .slide-bg{
      position:absolute;
      top:0;
      left:0;
      width:100%;
      height:100%;
      background:linear-gradient(135deg, rgba(34,197,94,0.95) 0%, rgba(16,185,129,0.9) 100%);
      z-index:1;
    }

    .slide:nth-child(2) .slide-bg{
      background:linear-gradient(135deg, rgba(239,68,68,0.95) 0%, rgba(220,38,38,0.9) 100%);
    }

    .slide:nth-child(3) .slide-bg{
      background:linear-gradient(135deg, rgba(59,130,246,0.95) 0%, rgba(37,99,235,0.9) 100%);
    }

    .slide-image{
      position:absolute;
      top:0;
      left:0;
      width:100%;
      height:100%;
      font-size:200px;
      display:flex;
      align-items:center;
      justify-content:center;
      opacity:0.15;
    }

    .slide-content{
      position:relative;
      z-index:2;
      max-width:var(--container);
      margin:0 auto;
      padding:0 32px;
      color:var(--white);
    }

    .slide-badge{
      display:inline-flex;
      align-items:center;
      gap:10px;
      padding:10px 24px;
      border-radius:100px;
      background:rgba(255,255,255,0.2);
      border:1px solid rgba(255,255,255,0.3);
      font-size:14px;
      font-weight:600;
      margin-bottom:24px;
      backdrop-filter:blur(10px);
    }

    .slide h1{
      font-size:clamp(48px,6vw,88px);
      line-height:1.08;
      font-weight:900;
      margin-bottom:24px;
      letter-spacing:-0.03em;
      text-shadow:0 4px 20px rgba(0,0,0,0.2);
    }

    .slide p{
      font-size:22px;
      line-height:1.6;
      margin-bottom:40px;
      max-width:60ch;
      opacity:0.95;
    }

    .slide-btns{
      display:flex;
      gap:16px;
      flex-wrap:wrap;
    }

    .btn{
      display:inline-flex;
      align-items:center;
      gap:12px;
      padding:16px 32px;
      border-radius:var(--radius);
      font-weight:600;
      font-size:16px;
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
      cursor:pointer;
      border:none;
    }

    .btn-white{
      background:var(--white);
      color:var(--primary);
      box-shadow:0 8px 24px -4px rgba(0,0,0,0.2);
    }

    .btn-white:hover{
      transform:translateY(-4px);
      box-shadow:0 16px 40px -4px rgba(0,0,0,0.25);
    }

    .btn-outline{
      background:rgba(255,255,255,0.15);
      color:var(--white);
      border:2px solid rgba(255,255,255,0.4);
      backdrop-filter:blur(10px);
    }

    .btn-outline:hover{
      background:rgba(255,255,255,0.25);
      border-color:rgba(255,255,255,0.6);
    }

    .slideshow-dots{
      position:absolute;
      bottom:40px;
      left:50%;
      transform:translateX(-50%);
      display:flex;
      gap:12px;
      z-index:3;
    }

    .dot{
      width:12px;
      height:12px;
      border-radius:50%;
      background:rgba(255,255,255,0.4);
      cursor:pointer;
      transition:all .3s;
    }

    .dot.active{
      background:var(--white);
      transform:scale(1.2);
    }

    .slideshow-nav{
      position:absolute;
      top:50%;
      transform:translateY(-50%);
      z-index:3;
      background:rgba(255,255,255,0.2);
      border:2px solid rgba(255,255,255,0.3);
      width:60px;
      height:60px;
      border-radius:50%;
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      backdrop-filter:blur(10px);
      transition:all .3s;
      font-size:24px;
      color:var(--white);
    }

    .slideshow-nav:hover{
      background:rgba(255,255,255,0.3);
      transform:translateY(-50%) scale(1.1);
    }

    .nav-prev{left:40px}
    .nav-next{right:40px}

    /* About Section */
    .about-section{
      padding:50px 0;
      background:linear-gradient(180deg, var(--white) 0%, var(--gray-50) 100%);
      position:relative;
    }

    .about-grid{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:80px;
      align-items:stretch;
      padding:80px;
      background:var(--white);
      border-radius:var(--radius-xl);
      box-shadow:var(--shadow-lg);
      border:1px solid var(--gray-200);
      max-width:1500px;
      margin:0 auto;
      min-height:600px;
    }

    .about-content{
      display:flex;
      flex-direction:column;
      justify-content:center;
    }

    .about-visual{
      display:flex;
      align-items:center;
    }

    .section-label{
      display:inline-block;
      padding:8px 20px;
      background:linear-gradient(135deg, rgba(34,197,94,0.08), rgba(239,68,68,0.08));
      border:1px solid rgba(34,197,94,0.15);
      border-radius:100px;
      font-size:13px;
      font-weight:700;
      text-transform:uppercase;
      letter-spacing:.08em;
      color:var(--primary);
      margin-bottom:24px;
    }

    .about-content h2{
      font-size:clamp(36px,4.5vw,52px);
      font-weight:800;
      margin-bottom:32px;
      color:var(--gray-900);
      letter-spacing:-0.025em;
      line-height:1.15;
    }

    .about-content p{
      font-size:18px;
      color:var(--gray-600);
      line-height:1.9;
      margin-bottom:24px;
      font-weight:400;
    }

    .btn-primary{
      display:inline-flex;
      align-items:center;
      gap:12px;
      padding:18px 36px;
      border-radius:var(--radius-lg);
      background:linear-gradient(135deg, var(--primary), var(--primary-dark));
      color:var(--white);
      font-weight:700;
      font-size:17px;
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
      cursor:pointer;
      border:none;
      box-shadow:0 8px 24px -4px rgba(34,197,94,0.3);
    }

    .btn-primary:hover{
      transform:translateY(-4px);
      box-shadow:0 16px 40px -4px rgba(34,197,94,0.4);
    }

    .about-image-container{
      display:flex;
      align-items:center;
      justify-content:center;
      height:100%;
    }

    .about-img{
      border-radius:var(--radius-xl);
      width:100%;
      height:100%;
      object-fit:cover;
      min-height:500px;
      box-shadow:var(--shadow-lg);
      border:2px solid var(--gray-200);
      transition:all .5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .about-img:hover{
      transform:translateY(-12px);
      box-shadow:var(--shadow-xl);
      border-color:var(--primary);
    }

    /* Section Styles */
    .section-header{
      text-align:center;
      max-width:900px;
      margin:0 auto 64px;
    }

    .section h2{
      font-size:clamp(36px,4.5vw,56px);
      font-weight:800;
      margin-bottom:20px;
      color:var(--gray-900);
      letter-spacing:-0.025em;
      line-height:1.15;
    }

    .section-desc{
      font-size:19px;
      color:var(--gray-600);
      line-height:1.75;
      font-weight:400;
    }

    .calendar-mini{
      background:var(--white);
      border:1.5px solid var(--gray-200);
      border-radius:var(--radius-xl);
      padding:24px;
      box-shadow:var(--shadow-md);
      position:sticky;
      top:100px;
    }

    .calendar-header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-bottom:20px;
      padding-bottom:16px;
      border-bottom:2px solid var(--gray-200);
    }

    .calendar-title{
      font-size:17px;
      font-weight:800;
      color:var(--gray-900);
      transition:all .3s;
    }

    .calendar-nav-group{
      display:flex;
      gap:8px;
    }

    .calendar-nav{
      width:32px;
      height:32px;
      border-radius:8px;
      border:1.5px solid var(--gray-300);
      background:var(--white);
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:16px;
      cursor:pointer;
      transition:all .3s;
      color:var(--gray-700);
    }

    .calendar-nav:hover{
      border-color:var(--primary);
      background:var(--primary);
      color:var(--white);
    }

    .calendar-grid{
      display:grid;
      grid-template-columns:repeat(7, 1fr);
      gap:2px;
    }

    .calendar-day-header{
      text-align:center;
      font-weight:700;
      font-size:11px;
      color:var(--gray-500);
      padding:6px 2px;
    }

    .calendar-date{
      aspect-ratio:1;
      display:flex;
      align-items:center;
      justify-content:center;
      border-radius:6px;
      font-weight:600;
      font-size:12px;
      color:var(--gray-700);
      cursor:pointer;
      transition:all .3s;
      position:relative;
    }

    .calendar-date:not(.empty):hover{
      background:var(--gray-100);
      color:var(--primary);
    }

    .calendar-date.empty{
      cursor:default;
      color:var(--gray-300);
    }

    .calendar-date.today{
      background:var(--gray-900);
      color:var(--white);
      font-weight:800;
    }

    .calendar-date.event{
      background:linear-gradient(135deg, rgba(34,197,94,0.15), rgba(239,68,68,0.15));
      color:var(--primary-dark);
      font-weight:800;
    }

    .calendar-date.event:hover{
      background:linear-gradient(135deg, rgba(34,197,94,0.25), rgba(239,68,68,0.25));
    }

    .event-dot{
      position:absolute;
      bottom:2px;
      width:3px;
      height:3px;
      border-radius:50%;
      background:var(--primary);
    }

    .upcoming-events{
      display:flex;
      flex-direction:column;
      gap:16px;
      margin-top:24px;
    }

    .upcoming-events h5{
      font-size:14px;
      font-weight:800;
      color:var(--gray-900);
      margin-bottom:4px;
    }

    .mini-event-item{
      display:flex;
      gap:12px;
      padding:12px;
      background:var(--gray-50);
      border-radius:var(--radius);
      border:1px solid var(--gray-200);
      transition:all .3s;
      cursor:pointer;
    }

    .mini-event-item:hover{
      background:var(--white);
      border-color:var(--primary);
      transform:translateX(4px);
    }

    .mini-event-date{
      background:linear-gradient(135deg, var(--primary), var(--secondary));
      color:var(--white);
      padding:8px 12px;
      border-radius:8px;
      font-weight:800;
      font-size:12px;
      text-align:center;
      min-width:50px;
      flex-shrink:0;
      line-height:1.2;
    }

    .mini-event-info{
      flex:1;
    }

    .mini-event-info h6{
      font-size:14px;
      font-weight:700;
      color:var(--gray-900);
      margin-bottom:4px;
      line-height:1.3;
    }

    .mini-event-info p{
      font-size:12px;
      color:var(--gray-600);
      margin:0;
      line-height:1.4;
    }

    /* Activities Section */
    .activities-section{
      padding:100px 0;
      background:linear-gradient(180deg, var(--gray-50) 0%, var(--white) 100%);
    }

    .activities-wrapper{
      display:grid;
      grid-template-columns:1fr 360px;
      gap:40px;
      align-items:start;
    }

    .activities-grid{
      display:grid;
      grid-template-columns:repeat(2, 1fr);
      gap:32px;
    }

    .activity-card{
      background:var(--white);
      border:1.5px solid var(--gray-200);
      border-radius:var(--radius-xl);
      overflow:hidden;
      transition:all .4s cubic-bezier(0.4, 0, 0.2, 1);
      cursor:pointer;
      box-shadow:var(--shadow-md);
    }

    .activity-card:hover{
      border-color:var(--primary);
      box-shadow:var(--shadow-xl);
      transform:translateY(-12px);
    }

    .activity-image{
      aspect-ratio:16/10;
      background:linear-gradient(135deg, var(--gray-100), var(--gray-50));
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:80px;
      position:relative;
      overflow:hidden;
    }

    .activity-image::after{
      content:'';
      position:absolute;
      inset:0;
      background:linear-gradient(135deg, rgba(34,197,94,0.1), rgba(239,68,68,0.1));
      opacity:0;
      transition:opacity .4s;
    }

    .activity-card:hover .activity-image::after{
      opacity:1;
    }

    .activity-content{
      padding:32px;
    }

    .activity-date{
      display:inline-block;
      padding:6px 16px;
      background:linear-gradient(135deg, rgba(34,197,94,0.08), rgba(239,68,68,0.08));
      border-radius:100px;
      font-size:13px;
      font-weight:600;
      color:var(--primary);
      margin-bottom:16px;
    }

    .activity-content h3{
      font-size:22px;
      font-weight:800;
      margin-bottom:12px;
      color:var(--gray-900);
      line-height:1.3;
      transition:color .3s;
    }

    .activity-card:hover .activity-content h3{
      color:var(--primary);
    }

    .activity-content p{
      font-size:15.5px;
      color:var(--gray-600);
      line-height:1.7;
      margin-bottom:20px;
    }

    .activity-link{
      display:inline-flex;
      align-items:center;
      gap:8px;
      color:var(--primary);
      font-weight:700;
      font-size:15px;
      transition:gap .3s;
    }

    .activity-link:hover{
      gap:12px;
    }

    .calendar-sidebar{
      display:flex;
      flex-direction:column;
      gap:24px;
    }

    /* News Section */
    .news-section{
      background:linear-gradient(180deg, var(--white) 0%, var(--gray-50) 100%);
      padding:100px 0;
    }

    .news-grid{
      display:grid;
      grid-template-columns:2fr 1fr;
      gap:32px;
    }

    .featured-news{
      background:var(--white);
      border:1.5px solid var(--gray-200);
      border-radius:var(--radius-xl);
      overflow:hidden;
      transition:all .4s cubic-bezier(0.4, 0, 0.2, 1);
      cursor:pointer;
      position:relative;
    }

    .featured-news::before{
      content:'';
      position:absolute;
      top:0;
      left:0;
      right:0;
      height:5px;
      background:linear-gradient(90deg, var(--primary), var(--secondary));
      transform:scaleX(0);
      transition:transform .4s;
    }

    .featured-news:hover::before{
      transform:scaleX(1);
    }

    .featured-news:hover{
      border-color:var(--primary);
      box-shadow:var(--shadow-xl);
    }

    .featured-image{
      aspect-ratio:16/9;
      background:linear-gradient(135deg, var(--gray-100), var(--gray-50));
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:120px;
      position:relative;
      overflow:hidden;
    }

    .featured-badge{
      position:absolute;
      top:24px;
      right:24px;
      padding:8px 20px;
      background:rgba(34,197,94,0.96);
      color:var(--white);
      border-radius:100px;
      font-size:13px;
      font-weight:700;
      text-transform:uppercase;
      letter-spacing:.06em;
      backdrop-filter:blur(12px);
      box-shadow:0 4px 16px -2px rgba(34,197,94,0.4);
    }

    .featured-content{
      padding:40px;
    }

    .featured-meta{
      display:flex;
      gap:16px;
      align-items:center;
      font-size:14px;
      color:var(--gray-500);
      margin-bottom:16px;
      font-weight:600;
    }

    .featured-content h3{
      font-size:32px;
      font-weight:800;
      margin-bottom:16px;
      color:var(--gray-900);
      line-height:1.25;
    }

    .featured-content p{
      font-size:17px;
      color:var(--gray-600);
      line-height:1.75;
      margin-bottom:24px;
    }

    .news-list{
      display:flex;
      flex-direction:column;
      gap:20px;
    }

    .news-item{
      background:var(--white);
      border:1.5px solid var(--gray-200);
      border-radius:var(--radius-lg);
      padding:24px;
      transition:all .4s cubic-bezier(0.4, 0, 0.2, 1);
      cursor:pointer;
    }

    .news-item:hover{
      border-color:var(--primary);
      box-shadow:var(--shadow-md);
      transform:translateX(8px);
    }

    .news-item-date{
      font-size:13px;
      color:var(--gray-500);
      font-weight:600;
      margin-bottom:8px;
    }

    .news-item h4{
      font-size:17px;
      font-weight:700;
      color:var(--gray-900);
      line-height:1.4;
      margin-bottom:8px;
    }

    .news-item p{
      font-size:14.5px;
      color:var(--gray-600);
      line-height:1.6;
      margin:0;
    }

    /* CTA Section */
    .cta-section{
      background:linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 50%, var(--secondary) 100%);
      border-radius:var(--radius-xl);
      padding:100px 80px;
      text-align:center;
      margin:100px 0;
      position:relative;
      overflow:hidden;
    }

    .cta-section::before{
      content:'';
      position:absolute;
      inset:0;
      background:radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1), transparent 50%);
      pointer-events:none;
    }

    .cta-section h2{
      font-size:clamp(36px,4.5vw,56px);
      font-weight:800;
      margin-bottom:20px;
      color:var(--white);
      letter-spacing:-0.025em;
      position:relative;
      z-index:1;
    }

    .cta-section p{
      font-size:19px;
      color:rgba(255,255,255,0.92);
      max-width:68ch;
      margin:0 auto 48px;
      line-height:1.75;
      position:relative;
      z-index:1;
    }

    /* Responsive */
    @media (max-width: 1024px){
      .about-grid{
        grid-template-columns:1fr;
        gap:60px;
        padding:48px;
        max-width:100%;
      }
      .activities-wrapper{
        grid-template-columns:1fr;
      }
      .activities-grid{
        grid-template-columns:repeat(2, 1fr);
      }
      .news-grid{grid-template-columns:1fr}
    }

    @media (max-width: 768px){
      .container{padding:0 24px}
      .hero-slideshow{min-height:500px}
      .slide h1{font-size:42px}
      .slide p{font-size:18px}
      .slideshow-nav{width:50px;height:50px;font-size:20px}
      .nav-prev{left:20px}
      .nav-next{right:20px}
      .about-section, .activities-section, .news-section{padding:80px 0}
      .about-grid{
        padding:32px 24px;
        gap:48px;
      }
      .about-img{min-height:300px}
      .activities-grid{grid-template-columns:1fr}
      .calendar-grid{gap:4px}
      .calendar-date{font-size:13px}
      .cta-section{padding:80px 40px;margin:80px 0}
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<!-- Hero Slideshow -->
<section class="hero-slideshow">
  <div class="slide active">
    <div class="slide-bg"></div>
    <div class="slide-image">🏥</div>
    <div class="slide-content">
      <div class="slide-badge">
        <span>✨</span>
        นวัตกรรม · มาตรฐาน · พัฒนา
      </div>
      <h1>วิศวกรรมชีวการแพทย์<br>เพื่ออนาคตสุขภาพไทย</h1>
      <p>มุ่งมั่นพัฒนาวิชาชีพและยกระดับมาตรฐานการดูแลสุขภาพด้วยเทคโนโลยีทางการแพทย์ที่ทันสมัย</p>
      <div class="slide-btns">
        <a href="#about" class="btn btn-white">
          เรียนรู้เพิ่มเติม
          <span>→</span>
        </a>
        <a href="#contact" class="btn btn-outline">
          สมัครสมาชิก
        </a>
      </div>
    </div>
  </div>

  <div class="slide">
    <div class="slide-bg"></div>
    <div class="slide-image">🔬</div>
    <div class="slide-content">
      <div class="slide-badge">
        <span>🎓</span>
        การประชุมวิชาการ 2024
      </div>
      <h1>BIOMED Thailand<br>Conference 2024</h1>
      <p>เตรียมพบกับการประชุมวิชาการนานาชาติครั้งยิ่งใหญ่ ร่วมแลกเปลี่ยนความรู้กับผู้เชี่ยวชาญระดับโลก</p>
      <div class="slide-btns">
        <a href="#" class="btn btn-white">
          ลงทะเบียน
          <span>→</span>
        </a>
        <a href="#" class="btn btn-outline">
          รายละเอียดเพิ่มเติม
        </a>
      </div>
    </div>
  </div>

  <div class="slide">
    <div class="slide-bg"></div>
    <div class="slide-image">🏆</div>
    <div class="slide-content">
      <div class="slide-badge">
        <span>🎯</span>
        รางวัลนวัตกรรม 2024
      </div>
      <h1>รางวัลนวัตกรรม<br>ชีวการแพทย์ดีเด่น</h1>
      <p>ขอเชิญส่งผลงานนวัตกรรมเพื่อรับรางวัลและทุนสนับสนุนการวิจัยมูลค่ากว่า 1 ล้านบาท</p>
      <div class="slide-btns">
        <a href="#" class="btn btn-white">
          ส่งผลงาน
          <span>→</span>
        </a>
        <a href="#" class="btn btn-outline">
          ดูรายละเอียด
        </a>
      </div>
    </div>
  </div>

  <button class="slideshow-nav nav-prev" onclick="changeSlide(-1)">‹</button>
  <button class="slideshow-nav nav-next" onclick="changeSlide(1)">›</button>

  <div class="slideshow-dots">
    <span class="dot active" onclick="goToSlide(0)"></span>
    <span class="dot" onclick="goToSlide(1)"></span>
    <span class="dot" onclick="goToSlide(2)"></span>
  </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
  <div class="container">
    <div class="about-grid">
      <div class="about-content">
        <span class="section-label">เกี่ยวกับเรา</span>
        <h2>ประวัติสมาคมชีวการแพทย์ไทย</h2>
        <p>
          สมาคมวิศวกรรมชีวการแพทย์ไทย (Thai Biomedical Engineering Association: ThaiBME) 
          ก่อตั้งขึ้นเมื่อวันที่ 5 มิถุนายน 2560 โดยมีสำนักงานแห่งแรกที่จังหวัดนนทบุรี ก่อนจะย้ายมาที่แพทยสมาคมแห่งประเทศไทยฯ กรุงเทพมหานคร เมื่อวันที่ 20 มิถุนายน 2568
        </p>
        <p>
          สมาคมนี้มีจุดเริ่มต้นจากชมรมวิจัยวิศวกรรมชีวการแพทย์ไทย ซึ่งก่อตั้งขึ้นเมื่อวันที่ 1 พฤศจิกายน 2549 ที่คณะแพทยศาสตร์ มหาวิทยาลัยศรีนครินทรวิโรฒ โดยกลุ่มแพทย์ 
          วิศวกร และนักวิจัยที่ต้องการส่งเสริมความร่วมมือด้านวิชาการและการวิจัยทางวิศวกรรมชีวการแพทย์
        </p>
        <p>
          ปัจจุบัน ThaiBME มีสมาชิกมากกว่า 500 คนจากสถาบันและหน่วยงานทั่วประเทศ มุ่งพัฒนาบุคลากรและงานวิจัยให้สามารถประยุกต์ใช้ได้จริง เสริมศักยภาพประเทศในด้านวิศวกรรมชีวการแพทย์ 
          และสร้างประโยชน์ต่อสังคมไทยอย่างยั่งยืน
        </p>
        <a href="#" class="btn-primary" style="margin-top:20px">
          อ่านเพิ่มเติม
          <span>→</span>
        </a>
      </div>
      <div class="about-visual">
        <div class="about-image-container">
          <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&q=80" alt="Biomedical Engineering" class="about-img">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Activities Section -->
<section id="activities" class="activities-section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">กิจกรรม</span>
      <h2>กิจกรรมและการอบรม</h2>
      <p class="section-desc">
        ร่วมพัฒนาความรู้และทักษะด้านวิศวกรรมชีวการแพทย์กับกิจกรรมของเรา
      </p>
    </div>
    
    <div class="activities-wrapper">
      <div class="activities-grid">
        <div class="activity-card">
          <div class="activity-image">🎯</div>
          <div class="activity-content">
            <div class="activity-date">15 ธันวาคม 2568</div>
            <h3>Workshop: AI in Medical Imaging</h3>
            <p>
              เรียนรู้การประยุกต์ใช้ AI ในการวิเคราะห์ภาพทางการแพทย์ พร้อมลงมือปฏิบัติจริง
            </p>
            <a href="#" class="activity-link">
              ดูรายละเอียด
              <span>→</span>
            </a>
          </div>
        </div>
        <div class="activity-card">
          <div class="activity-image">🔬</div>
          <div class="activity-content">
            <div class="activity-date">20 ธันวาคม 2568</div>
            <h3>สัมมนาเทคโนโลยีชีวการแพทย์</h3>
            <p>
              เทคโนโลยีใหม่ล่าสุดในวงการชีวการแพทย์ โดยวิทยากรผู้เชี่ยวชาญระดับนานาชาติ
            </p>
            <a href="#" class="activity-link">
              ลงทะเบียน
              <span>→</span>
            </a>
          </div>
        </div>
        <div class="activity-card">
          <div class="activity-image">🎓</div>
          <div class="activity-content">
            <div class="activity-date">5 มกราคม 2569</div>
            <h3>หลักสูตร Clinical Engineering</h3>
            <p>
              อบรมเชิงปฏิบัติการ 3 วัน เรียนรู้การบำรุงรักษาเครื่องมือแพทย์อย่างมืออาชีพ
            </p>
            <a href="#" class="activity-link">
              สมัครเลย
              <span>→</span>
            </a>
          </div>
        </div>
        <div class="activity-card">
          <div class="activity-image">💡</div>
          <div class="activity-content">
            <div class="activity-date">12 มกราคม 2569</div>
            <h3>Innovation Challenge 2569</h3>
            <p>
              ประกวดนวัตกรรมด้านชีวการแพทย์ รางวัลรวมมูลค่ากว่า 500,000 บาท
            </p>
            <a href="#" class="activity-link">
              ส่งผลงาน
              <span>→</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Calendar Sidebar -->
      <div class="calendar-sidebar">
        <div class="calendar-mini">
          <div class="calendar-header">
            <h3 class="calendar-title">ธันวาคม 2568</h3>
            <div class="calendar-nav-group">
              <button class="calendar-nav" onclick="changeMonth(-1)">‹</button>
              <button class="calendar-nav" onclick="changeMonth(1)">›</button>
            </div>
          </div>
          <div class="calendar-grid">
            <div class="calendar-day-header">อา</div>
            <div class="calendar-day-header">จ</div>
            <div class="calendar-day-header">อ</div>
            <div class="calendar-day-header">พ</div>
            <div class="calendar-day-header">พฤ</div>
            <div class="calendar-day-header">ศ</div>
            <div class="calendar-day-header">ส</div>
            
            <div class="calendar-date empty"></div>
            <div class="calendar-date empty"></div>
            <div class="calendar-date empty"></div>
            <div class="calendar-date empty"></div>
            <div class="calendar-date empty"></div>
            <div class="calendar-date empty"></div>
            <div class="calendar-date">1</div>
            
            <div class="calendar-date">2</div>
            <div class="calendar-date">3</div>
            <div class="calendar-date">4</div>
            <div class="calendar-date">5</div>
            <div class="calendar-date">6</div>
            <div class="calendar-date">7</div>
            <div class="calendar-date">8</div>
            
            <div class="calendar-date">9</div>
            <div class="calendar-date">10</div>
            <div class="calendar-date">11</div>
            <div class="calendar-date">12</div>
            <div class="calendar-date">13</div>
            <div class="calendar-date today">14</div>
            <div class="calendar-date event">
              15
              <span class="event-dot"></span>
            </div>
            
            <div class="calendar-date">16</div>
            <div class="calendar-date">17</div>
            <div class="calendar-date">18</div>
            <div class="calendar-date">19</div>
            <div class="calendar-date event">
              20
              <span class="event-dot"></span>
            </div>
            <div class="calendar-date">21</div>
            <div class="calendar-date">22</div>
            
            <div class="calendar-date">23</div>
            <div class="calendar-date">24</div>
            <div class="calendar-date">25</div>
            <div class="calendar-date">26</div>
            <div class="calendar-date">27</div>
            <div class="calendar-date">28</div>
            <div class="calendar-date">29</div>
            
            <div class="calendar-date">30</div>
            <div class="calendar-date">31</div>
          </div>

          <div class="upcoming-events">
            <h5>กิจกรรมที่กำลังจะมาถึง</h5>
            <div class="mini-event-item">
              <div class="mini-event-date">15<br>ธ.ค.</div>
              <div class="mini-event-info">
                <h6>Workshop: AI in Medical Imaging</h6>
                <p>09:00 - 16:00 น.</p>
              </div>
            </div>
            <div class="mini-event-item">
              <div class="mini-event-date">20<br>ธ.ค.</div>
              <div class="mini-event-info">
                <h6>สัมมนาเทคโนโลยีชีวการแพทย์</h6>
                <p>13:00 - 17:00 น.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- News Section -->
<section id="news" class="news-section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">ข่าวสาร</span>
      <h2>ข่าวสารและประชาสัมพันธ์</h2>
      <p class="section-desc">
        อัปเดตข่าวสารและกิจกรรมล่าสุดจากสมาคมชีวการแพทย์ไทย
      </p>
    </div>
    <div class="news-grid">
      <div class="featured-news">
        <div class="featured-image">
          <div class="featured-badge">ข่าวเด่น</div>
          🏆
        </div>
        <div class="featured-content">
          <div class="featured-meta">
            <span>📅 8 พฤศจิกายน 2568</span>
            <span>•</span>
            <span>การประชุม</span>
          </div>
          <h3>การประชุมใหญ่สามัญประจำปี 2568</h3>
          <p>
            สมาคมชีวการแพทย์ไทยขอเชิญสมาชิกทุกท่านเข้าร่วมการประชุมใหญ่สามัญประจำปี 2568 
            เพื่อร่วมกำหนดทิศทางการพัฒนาวิชาชีพ รับฟังนโยบายสำคัญ และร่วมตัดสินใจในประเด็นที่สำคัญต่อสมาคม
          </p>
          <a href="#" class="activity-link">
            อ่านต่อ
            <span>→</span>
          </a>
        </div>
      </div>

      <div class="news-list">
        <div class="news-item">
          <div class="news-item-date">📅 25 ตุลาคม 2568</div>
          <h4>สัมมนาเทคโนโลยี AI ในงานชีวการแพทย์</h4>
          <p>เรียนรู้การประยุกต์ใช้ปัญญาประดิษฐ์ในการวินิจฉัยและรักษาโรค</p>
        </div>

        <div class="news-item">
          <div class="news-item-date">🏆 10 ตุลาคม 2568</div>
          <h4>รางวัลนักวิจัยดีเด่นประจำปี 2568</h4>
          <p>ขอแสดงความยินดีกับนักวิจัยที่ได้รับรางวัลจากผลงานวิจัยโดดเด่น</p>
        </div>

        <div class="news-item">
          <div class="news-item-date">🔬 28 กันยายน 2568</div>
          <h4>เปิดรับสมัครทุนวิจัยประจำปี 2569</h4>
          <p>สนับสนุนทุนวิจัยด้านชีวการแพทย์มูลค่ารวมกว่า 5 ล้านบาท</p>
        </div>

        <div class="news-item">
          <div class="news-item-date">🎓 15 กันยายน 2568</div>
          <h4>หลักสูตรอบรมวิศวกรรมคลินิกเปิดรับสมัคร</h4>
          <p>พัฒนาทักษะด้านการบำรุงรักษาเครื่องมือแพทย์อย่างมืออาชีพ</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<div class="container">
  <section id="contact" class="cta-section">
    <h2>ร่วมเป็นส่วนหนึ่งกับเรา</h2>
    <p>
      มาร่วมกันสร้างอนาคตด้านวิศวกรรมชีวการแพทย์ของประเทศไทย<br>
      เข้าร่วมเป็นสมาชิกและรับสิทธิประโยชน์มากมาย
    </p>
    <div class="slide-btns" style="justify-content:center">
      <a href="contact_us.php" class="btn btn-white">
        ติดต่อเรา
        <span>→</span>
      </a>
      <a href="about_us.php" class="btn btn-outline">
        เกี่ยวกับสมาคม
      </a>
    </div>
  </section>
</div>

<?php include 'footer.php'; ?>

<script>
  // Calendar functionality
  function changeMonth(direction) {
    const title = document.querySelector('.calendar-title');
    title.style.transform = `translateX(${direction * 20}px)`;
    title.style.opacity = '0';
    setTimeout(() => {
      title.style.transform = 'translateX(0)';
      title.style.opacity = '1';
    }, 300);
  }

  // Slideshow functionality
  let currentSlide = 0;
  const slides = document.querySelectorAll('.slide');
  const dots = document.querySelectorAll('.dot');
  let slideInterval;

  function showSlide(n) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    currentSlide = (n + slides.length) % slides.length;
    
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
  }

  function changeSlide(n) {
    showSlide(currentSlide + n);
    resetInterval();
  }

  function goToSlide(n) {
    showSlide(n);
    resetInterval();
  }

  function resetInterval() {
    clearInterval(slideInterval);
    slideInterval = setInterval(() => {
      showSlide(currentSlide + 1);
    }, 5000);
  }

  // Auto-advance slides
  slideInterval = setInterval(() => {
    showSlide(currentSlide + 1);
  }, 5000);

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href === '#' || !href) return;
      
      e.preventDefault();
      const target = document.querySelector(href);
      if (target) {
        const offsetTop = target.offsetTop - 80;
        window.scrollTo({
          top: offsetTop,
          behavior: 'smooth'
        });
      }
    });
  });

  // Parallax effect for slideshow
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(() => {
        const scrolled = window.pageYOffset;
        const heroSlideshow = document.querySelector('.hero-slideshow');
        if (heroSlideshow && scrolled < window.innerHeight) {
          heroSlideshow.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
        ticking = false;
      });
      ticking = true;
    }
  });
</script>
</body>
</html>