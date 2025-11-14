<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Footer - สมาคมวิศวกรรมชีวการแพทย์ไทย</title>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Kanit', sans-serif;
      background: #f5f5f5;
    }
    
    .container {
      max-width:90%;
      margin: 0 auto;
      padding: 0 24px;
    }

    footer {
      background: #ffffff;
      border-top: 1px solid #e5e5e5;
      margin-top: 60px;
    }

    .footer-content {
      display: grid;
      grid-template-columns: 1.8fr 1fr 1.2fr;
      gap: 48px;
      padding: 56px 0 48px;
    }

    .footer-brand h3 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 16px;
      color: #1a1a1a;
    }

    .footer-brand p {
      color: #666;
      line-height: 1.6;
      font-size: 16px;
      margin-bottom: 8px;
    }

    .footer-contact {
      margin-top: 16px;
    }

    .footer-contact p {
      display: flex;
      gap: 8px;
      margin-bottom: 8px;
      font-size: 16px;
      color: #666;
    }

    .footer-contact a {
      color: #059669;
      text-decoration: none;
    }

    .footer-contact a:hover {
      text-decoration: underline;
    }

    .footer-section h4 {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 16px;
      color: #1a1a1a;
    }

    .footer-section ul {
      list-style: none;
    }

    .footer-section li {
      margin-bottom: 10px;
    }

    .footer-section a {
      color: #666;
      font-size: 16px;
      text-decoration: none;
    }

    .footer-section a:hover {
      color: #059669;
    }

    .footer-map {
      background: #fff;
      border: 1px solid #e5e5e5;
      border-radius: 12px;
      padding: 0;
      overflow: hidden;
      display: block;
      position: relative;
      aspect-ratio: 16/5;
      width:500px;
    }

    .footer-map iframe {
      width: 100%;
      height: 100%;
      border: 0;
    }

    .footer-map-link {
      margin-top: 12px;
      font-size: 13px;
      color: #059669;
      text-decoration: none;
      display: block;
      text-align: center;
      font-weight: 600;
    }

    .footer-map-link:hover {
      text-decoration: underline;
    }

    .footer-bottom {
      background: linear-gradient(135deg, #059669 0%, #047857 100%);
      color: white;
      padding: 24px 0;
      text-align: center;
    }

    .footer-bottom p {
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .footer-content {
        grid-template-columns: 1fr;
        gap: 32px;
      }
    }
  </style>
</head>
<body>
  <footer>
    <div class="container">
      <div class="footer-content">
        <!-- ข้อมูลติดต่อ -->
        <div class="footer-brand">
          <h3>สมาคมวิศวกรรมชีวการแพทย์ไทย</h3>
          <p style="font-size:13px;color:#999">Thai Biomedical Engineering Association (ThaiBME)</p>
          
          <div class="footer-contact">
            <p>
              <span>📍</span>
              <span>222/24 หมู่ที่ 3 ถนนบางกรวย-ไทรน้อย<br>
              ตำบลบางรักพัฒนา อำเภอบางบัวทอง นนทบุรี</span>
            </p>
            <p>
              <span>📞</span>
              <span><a href="tel:024419009">02-441-9009</a> ต่อ 3399, 3396</span>
            </p>
            <p>
              <span>📧</span>
              <span><a href="mailto:tbea@mahidol.ac.th">bme.g</a></span>
            </p>
          </div>
        </div>

        <!-- เมนูด่วน -->
        <div class="footer-section">
          <h4>เมนูหลัก</h4>
          <ul>
            <li><a href="#about">เกี่ยวกับสมาคม</a></li>
            <li><a href="#members">สมัครสมาชิก</a></li>
            <li><a href="#board">คณะกรรมการ</a></li>
            <li><a href="#contact">ติดต่อเรา</a></li>
          </ul>
        </div>

        <!-- แผนที่ -->
        <div class="footer-section">
          <h4>พบเราที่นี่</h4>
          <a href="https://www.google.com/maps/search/?api=1&query=222%2F24+%E0%B8%AB%E0%B8%A1%E0%B8%B9%E0%B9%88+3+%E0%B8%96.%E0%B8%9A%E0%B8%B2%E0%B8%87%E0%B8%81%E0%B8%A3%E0%B8%A7%E0%B8%A2%E0%B9%84%E0%B8%97%E0%B8%A3%E0%B8%99%E0%B9%89%E0%B8%AD%E0%B8%A2" target="_blank" class="footer-map">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4593.661872685692!2d100.3723009!3d13.9232526!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e28f522c94290f%3A0xd17219f2c96cae03!2sMU%20Plus!5e1!3m2!1sen!2sth!4v1763069321565!5m2!1sen!2sth" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </a>
          <a href="https://www.google.com/maps/search/?api=1&query=222%2F24+%E0%B8%AB%E0%B8%A1%E0%B8%B9%E0%B9%88+3+%E0%B8%96.%E0%B8%9A%E0%B8%B2%E0%B8%87%E0%B8%81%E0%B8%A3%E0%B8%A7%E0%B8%A2%E0%B9%84%E0%B8%97%E0%B8%A3%E0%B8%99%E0%B9%89%E0%B8%AD%E0%B8%A2" target="_blank" class="footer-map-link">
            เปิดใน Google Maps →
          </a>
        </div>
      </div>
    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
      <div class="container">
        <p><strong>สมาคมวิศวกรรมชีวการแพทย์ไทย</strong> | 2016-2025 </p>
      </div>
    </div>
  </footer>

  <script>
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#') return;
        
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  </script>
</body>
</html>