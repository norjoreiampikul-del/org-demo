<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ประวัติสมาคม — สมาคมชีวการแพทย์ไทย</title>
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
      --container:1800px;
      --shadow-sm:0 1px 3px 0 rgba(0,0,0,0.08);
      --shadow:0 4px 12px -2px rgba(0,0,0,0.12);
      --shadow-md:0 12px 24px -4px rgba(0,0,0,0.12);
      --shadow-lg:0 20px 40px -8px rgba(0,0,0,0.16);
      --shadow-xl:0 32px 64px -12px rgba(0,0,0,0.2);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Kanit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      color: var(--text);
      background: var(--white);
      line-height: 1.6;
    }
    
    .container {
      max-width: 1280px;
      margin: 0px auto;
      padding: 0 32px;
    }

    /* Page Hero - Enhanced */
    .page-hero {
      padding: 200px 0 100px;
      background: linear-gradient(135deg, #F0FDF4 0%, #ECFDF5 50%, #F9FAFB 100%);
      position: relative;
      overflow: hidden;
    }
    .page-hero::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(16,185,129,0.1) 0%, transparent 70%);
      border-radius: 50%;
    }
    .page-hero h1 {
      font-size: clamp(36px, 5vw, 64px);
      font-weight: 800;
      margin-bottom: 24px;
      color: var(--gray-900);
      letter-spacing: -0.02em;
      position: relative;
      z-index: 1;
    }
    .gradient-text {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .page-hero p {
      font-size: 20px;
      color: var(--text-light);
      max-width: 65ch;
      margin: 0 auto;
      line-height: 1.8;
      position: relative;
      z-index: 1;
    }
    .page-hero .container {
      text-align: center;
    }

    /* Section Utilities */
    .section {
      padding: 120px 0;
      position: relative;
    }
    .section-alt {
      background: var(--gray-50);
    }

    /* History Section - Improved Layout */
    .history-section {
      background: var(--white);
    }
    .history-grid {
      display: grid;
      grid-template-columns: 1fr 400px;
      gap: 80px;
      align-items: start;
    }
    .history-content h2 {
      font-size: 42px;
      font-weight: 800;
      margin-bottom: 32px;
      color: var(--gray-900);
      position: relative;
      padding-bottom: 20px;
    }
    .history-content h2::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      border-radius: 2px;
    }
    .history-content p {
      font-size: 18px;
      color: var(--gray-700);
      line-height: 2;
      margin-bottom: 24px;
    }
    .history-content strong {
      color: var(--gray-900);
      font-weight: 600;
    }
    .highlight-box {
      background: linear-gradient(135deg, #F0FDF4 0%, #ECFDF5 100%);
      border-left: 4px solid var(--primary);
      padding: 24px 28px;
      border-radius: 12px;
      margin: 32px 0;
    }
    .highlight-box p {
      margin: 0;
      color: var(--gray-800);
      font-weight: 500;
    }

    /* Timeline Sidebar */
    .timeline-sidebar {
      position: sticky;
      top: 120px;
    }
    .timeline-card {
      background: var(--white);
      border: 2px solid var(--gray-200);
      border-radius: 24px;
      padding: 32px;
      box-shadow: var(--shadow);
      margin-bottom: 24px;
    }
    .timeline-card h3 {
      font-size: 16px;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .timeline-item {
      position: relative;
      padding-left: 28px;
      margin-bottom: 24px;
      padding-bottom: 24px;
      border-left: 2px solid var(--gray-200);
    }
    .timeline-item:last-child {
      border-left-color: transparent;
      margin-bottom: 0;
      padding-bottom: 0;
    }
    .timeline-item::before {
      content: '';
      position: absolute;
      left: -6px;
      top: 0;
      width: 10px;
      height: 10px;
      background: var(--primary);
      border-radius: 50%;
      box-shadow: 0 0 0 4px var(--white);
    }
    .timeline-year {
      font-size: 14px;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 4px;
      display: block;
    }
    .timeline-event {
      font-size: 15px;
      color: var(--gray-700);
      line-height: 1.6;
    }

    /* Visual Cards */
    .visual-cards {
      display: grid;
      gap: 20px;
    }
    .visual-card {
      background: linear-gradient(135deg, #F0FDF4 0%, #FFFFFF 100%);
      border: 2px solid var(--gray-200);
      border-radius: 20px;
      padding: 32px;
      text-align: center;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .visual-card:hover {
      border-color: var(--primary);
      box-shadow: var(--shadow-lg);
      transform: translateY(-4px);
    }
    .visual-icon {
      font-size: 72px;
      margin-bottom: 16px;
      display: block;
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
    }
    .visual-card p {
      font-size: 15px;
      color: var(--gray-700);
      font-weight: 600;
      margin: 0;
      line-height: 1.5;
    }

    /* Mission Grid - Enhanced */
    .mission-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .mission-card {
      background: var(--white);
      border: 2px solid var(--gray-200);
      border-radius: 28px;
      padding: 48px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    .mission-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 6px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      transform: scaleX(0);
      transition: transform 0.4s;
    }
    .mission-card:hover::before {
      transform: scaleX(1);
    }
    .mission-card:hover {
      border-color: var(--primary);
      box-shadow: var(--shadow-xl);
      transform: translateY(-8px);
    }
    .mission-icon {
      font-size: 64px;
      margin-bottom: 28px;
      display: block;
      filter: drop-shadow(0 4px 12px rgba(0,0,0,0.1));
    }
    .mission-card h3 {
      font-size: 32px;
      font-weight: 800;
      margin-bottom: 24px;
      color: var(--gray-900);
    }
    .mission-card > p {
      font-size: 17px;
      color: var(--gray-700);
      line-height: 1.9;
      margin: 0;
    }
    .mission-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .mission-list li {
      display: flex;
      gap: 16px;
      padding: 16px 0;
      font-size: 17px;
      color: var(--gray-700);
      line-height: 1.7;
      border-bottom: 1px solid var(--gray-100);
      transition: all 0.2s;
    }
    .mission-list li:hover {
      padding-left: 8px;
      color: var(--gray-900);
    }
    .mission-list li:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }
    .mission-list li::before {
      content: '✓';
      color: var(--primary);
      font-weight: 800;
      font-size: 20px;
      flex-shrink: 0;
    }

    /* Stats Grid - Enhanced */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 32px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .stat-card {
      background: var(--white);
      border: 2px solid var(--gray-200);
      border-radius: 24px;
      padding: 48px 32px;
      text-align: center;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(16,185,129,0.05) 0%, transparent 100%);
      opacity: 0;
      transition: opacity 0.4s;
    }
    .stat-card:hover::before {
      opacity: 1;
    }
    .stat-card:hover {
      border-color: var(--primary);
      box-shadow: var(--shadow-xl);
      transform: translateY(-12px);
    }
    .stat-number {
      font-size: 64px;
      font-weight: 900;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      line-height: 1;
      margin-bottom: 16px;
      display: block;
      position: relative;
      z-index: 1;
    }
    .stat-label {
      font-size: 20px;
      font-weight: 700;
      color: var(--gray-900);
      margin-bottom: 8px;
      display: block;
      position: relative;
      z-index: 1;
    }
    .stat-card p {
      font-size: 15px;
      color: var(--text-light);
      margin: 0;
      line-height: 1.6;
      position: relative;
      z-index: 1;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .history-grid {
        grid-template-columns: 1fr;
        gap: 60px;
      }
      .timeline-sidebar {
        position: static;
      }
      .mission-grid {
        grid-template-columns: 1fr;
        gap: 32px;
      }
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
      }
    }
    
    @media (max-width: 768px) {
      .page-hero {
        padding: 120px 0 80px;
      }
      .section {
        padding: 80px 0;
      }
      .container {
        padding: 0 20px;
      }
      .history-content h2 {
        font-size: 32px;
      }
      .history-content p {
        font-size: 16px;
      }
      .stats-grid {
        grid-template-columns: 1fr;
      }
      .cta-section {
        padding: 60px 32px;
        margin: 80px 0;
        border-radius: 32px;
      }
      .mission-card {
        padding: 32px;
      }
      .mission-card h3 {
        font-size: 26px;
      }
      .stat-number {
        font-size: 48px;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="page-hero">
  <div class="container">
    <h1>เกี่ยวกับ<span class="gradient-text">สมาคมวิศวกรรมชีวการแพทย์ไทย</span></h1>
    <p>
      ThaiBME - องค์กรความร่วมมือของแพทย์ วิศวกร และนักวิจัย<br>
      เพื่อพัฒนาบุคลากรและนวัตกรรมทางด้านวิศวกรรมชีวการแพทย์ของประเทศไทย
    </p>
  </div>
</section>

<section class="section history-section">
  <div class="container">
    <div style="max-width: 900px; margin: 0 auto;">
      <h2 style="font-size: 42px; font-weight: 700; margin-bottom: 48px; color: var(--gray-900); text-align: center;">ประวัติความเป็นมา</h2>
      
      <p style="font-size: 18px; color: var(--gray-700); line-height: 2; margin-bottom: 24px;">
        สมาคมวิศวกรรมชีวการแพทย์ไทย (Thai Biomedical Engineering Association) หรือเรียกสั้นๆ ว่า ThaiBME เริ่มต้นจากการก่อตั้งชมรมวิศวกรรมการแพทย์ไทย (Thai Medical Engineering Society) หรือ TME เมื่อวันที่ 1 พฤศจิกายน 2549 ณ ศูนย์การแพทย์สมเด็จพระเทพรัตนราชสุดาฯ สยามบรมราชกุมารี คณะแพทยศาสตร์ มหาวิทยาลัยศรีนครินทรวิโรฒ อำเภอองครักษ์ จังหวัดนครนายก
      </p>
      
      <div style="background: linear-gradient(135deg, #F0FDF4 0%, #ECFDF5 100%); border-left: 4px solid var(--primary); padding: 32px; border-radius: 16px; margin: 40px 0;">
        <p style="font-size: 18px; color: var(--gray-700); line-height: 2; margin: 0;">
          ชมรมได้ก่อตั้งขึ้นโดยกลุ่มนักวิจัยที่ประกอบด้วยแพทย์ วิศวกร และนักวิจัยสาขาต่างๆ ที่มีเป้าหมายร่วมกันในการขับเคลื่อนความร่วมมือ วางรากฐานทางวิชาการ พัฒนาบุคลากร และผลักดันให้เกิดการวิจัยทางด้านวิศวกรรมการแพทย์ที่สามารถนำไปใช้งานได้จริง
        </p>
      </div>
      
      <p style="font-size: 18px; color: var(--gray-700); line-height: 2; margin-bottom: 24px;">
        ต่อมาที่ประชุมกรรมการบริหารชมรมฯ ครั้งที่ 1/2549 ในวันพุธที่ 6 ธันวาคม 2549 ณ มหาวิทยาลัยศรีนครินทรวิโรฒ ประสานมิตร ได้มีมติเปลี่ยนชื่อชมรมเป็นชมรมวิจัยวิศวกรรมชีวการแพทย์ไทย (Thai BioMedical Engineering Research Society)
      </p>
      
      <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin: 40px 0;">
        <div style="background: var(--white); border: 2px solid var(--gray-200); border-radius: 16px; padding: 32px; text-align: center;">
          <div style="font-size: 48px; margin-bottom: 12px;">📅</div>
          <p style="font-size: 16px; color: var(--gray-700); line-height: 1.6; margin: 0;">
            5 มิถุนายน 2560<br>จดทะเบียนเป็นสมาคม
          </p>
        </div>
        <div style="background: var(--white); border: 2px solid var(--gray-200); border-radius: 16px; padding: 32px; text-align: center;">
          <div style="font-size: 48px; margin-bottom: 12px;">🏢</div>
          <p style="font-size: 16px; color: var(--gray-700); line-height: 1.6; margin: 0;">
            20 มิถุนายน 2568<br>ย้ายสำนักงานใหญ่
          </p>
        </div>
      </div>
      
      <p style="font-size: 18px; color: var(--gray-700); line-height: 2; margin-bottom: 24px;">
        ชมรมได้พัฒนาจนเติบโตเป็นองค์กรที่มีความพร้อม และได้จดทะเบียนจัดตั้งเป็นสมาคมอย่างเป็นทางการเมื่อวันที่ 5 มิถุนายน 2560 โดยใช้ชื่อว่า สมาคมวิศวกรรมชีวการแพทย์ไทย และตั้งสำนักงานใหญ่ครั้งแรก ณ เลขที่ 222/24 ม.3 ถนนบางกรวย-ไทรน้อย ตำบลบางรักพัฒนา อำเภอบางบัวทอง จังหวัดนนทบุรี 11110
      </p>
      
      <p style="font-size: 18px; color: var(--gray-700); line-height: 2; margin: 0;">
        ต่อมาได้ย้ายสำนักงานใหญ่ของสมาคมมาจัดตั้ง ณ แพทยสมาคมแห่งประเทศไทยฯ อาคารเฉลิมพระบารมี 50 ปี ชั้น 12 เลขที่ 2 ซอยศูนย์วิจัย ถนนเพชรบุรีตัดใหม่ แขวงบางกะปิ เขตห้วยขวาง กรุงเทพฯ 10310 เมื่อวันที่ 20 มิถุนายน 2568
      </p>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div style="text-align: center; margin-bottom: 64px;">
      <h2 style="font-size: 48px; font-weight: 800; color: var(--gray-900); margin-bottom: 16px;">
        พันธกิจและวิสัยทัศน์
      </h2>
      <p style="font-size: 18px; color: var(--text-light);">
        เป้าหมายและทิศทางของสมาคมวิศวกรรมชีวการแพทย์ไทย
      </p>
    </div>
    <div class="mission-grid">
      <div class="mission-card">
        <span class="mission-icon">🎯</span>
        <h3>วัตถุประสงค์</h3>
        <ul class="mission-list">
          <li>ขับเคลื่อนความร่วมมือระหว่างแพทย์ วิศวกร และนักวิจัย</li>
          <li>วางรากฐานทางวิชาการด้านวิศวกรรมชีวการแพทย์</li>
          <li>พัฒนาบุคลากรให้มีศักยภาพสูง</li>
          <li>ผลักดันการวิจัยที่สามารถนำไปใช้งานได้จริง</li>
          <li>สร้างประโยชน์อย่างยั่งยืนต่อการศึกษาและสาธารณสุข</li>
        </ul>
      </div>
      <div class="mission-card">
        <span class="mission-icon">💡</span>
        <h3>วิสัยทัศน์</h3>
        <p>
          พัฒนาชุมชนวิศวกรรมชีวการแพทย์ไทยให้เป็นองค์กรความร่วมมือที่แข็งแกร่ง สามารถพึ่งพาตนเองได้ตามแนวทางเศรษฐกิจพอเพียง นำไปใช้ประโยชน์ได้จริงในทางปฏิบัติ และเพิ่มศักยภาพทางวิชาการให้สามารถแข่งขันกับนานาชาติได้ ก่อให้เกิดประโยชน์ต่อสังคมไทยและเป็นมรดกอันล้ำค่าแก่อนุชนรุ่นหลังสืบไป
        </p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="text-align: center; margin-bottom: 64px;">
      <h2 style="font-size: 48px; font-weight: 800; color: var(--gray-900); margin-bottom: 16px;">
        Our Network
      </h2>
      <p style="font-size: 18px; color: var(--text-light);">
        ตัวเลขที่สะท้อนถึงการเติบโตและพลังของชุมชน ThaiBME
      </p>
    </div>
    <div class="stats-grid">
      <div class="stat-card">
        <span class="stat-number">500+</span>
        <span class="stat-label">สมาชิกทั่วประเทศ</span>
        <p>จากสถาบันการศึกษาและหน่วยงานต่างๆ</p>
      </div>
      <div class="stat-card">
        <span class="stat-number">18+</span>
        <span class="stat-label">ปีของการพัฒนา</span>
        <p>นับตั้งแต่ก่อตั้งชมรมในปี 2549</p>
      </div>
      <div class="stat-card">
        <span class="stat-number">3</span>
        <span class="stat-label">ภาคีหลัก</span>
        <p>แพทย์ วิศวกร และนักวิจัย</p>
      </div>
      <div class="stat-card">
        <span class="stat-number">1</span>
        <span class="stat-label">เป้าหมายร่วม</span>
        <p>สร้างนวัตกรรมเพื่อสังคมไทย</p>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>

<script>
  // Smooth scroll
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
  
  // Intersection Observer for animations
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);
  
  // Apply animations
  document.querySelectorAll('.timeline-item, .mission-card, .stat-card, .visual-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
    observer.observe(el);
  });
  
  // Staggered animation for timeline items
  document.querySelectorAll('.timeline-item').forEach((el, index) => {
    el.style.transitionDelay = `${index * 0.1}s`;
  });
  
  // Staggered animation for mission list items
  document.querySelectorAll('.mission-list li').forEach((el, index) => {
    el.style.opacity = '0';
    el.style.transform = 'translateX(-20px)';
    el.style.transition = `all 0.5s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.1}s`;
    observer.observe(el);
  });
</script>
</body>
</html>