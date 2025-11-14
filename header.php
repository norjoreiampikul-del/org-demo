<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>สมาคมชีวการแพทย์ไทย — Engineering Better Healthcare</title>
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
      --gray-600:#4B5563;
      --gray-700:#374151;
      --gray-900:#111827;

      --text:#111827;
      --text-light:#6B7280;

      --shadow-sm:0 1px 2px 0 rgba(0,0,0,0.05);
      --shadow-md:0 8px 12px rgba(0,0,0,0.08);
    }

    *{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{
      font-family:'Kanit',system-ui,-apple-system,sans-serif;
      background:var(--white);
      color:var(--text);
      line-height:1.6;
      overflow-x:hidden;
    }
    a{color:inherit;text-decoration:none;transition:all .3s}
    img{max-width:100%;display:block}
    .container{max-width:1800px;margin:0 auto;padding:0 24px}

    /* Header */
    header{
      position:fixed;
      top:0;
      left: 0px;
      right: 0px;
      z-index:100;
      background:rgba(255,255,255,0.95);
      backdrop-filter:blur(20px);
      border-bottom:1px solid var(--gray-200);
      transition:all .3s;
    }
    header .container {
      max-width: 90%;  
      padding: 0 0;  
    }
    header.scrolled{
      box-shadow:var(--shadow-sm);
    }

    .nav{
      height:120px;
      display:flex;
      align-items:center;
      justify-content:space-between;
    }

    .brand{
      display:flex;
      align-items:center;
      gap:12px;
      font-weight:800;
      font-size:20px;
      color:var(--gray-900);
    }
    .logo{
      width:50px;
      height:50px;
      background:linear-gradient(135deg, var(--primary), var(--secondary));
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:24px;
      border-radius:8px;
    }

    .right-nav{
      display:flex;
      align-items:center;
      gap:24px;
    }

    nav ul{
      list-style:none;
      display:flex;
      gap:10px;
    }
    nav li{position:relative;}
    nav a{
      color:var(--gray-600);
      padding:8px 16px;
      border-radius:8px;
      font-size:17px;
      font-weight:600;
      display:flex;
      align-items:center;
      gap:4px;
    }
    nav a:hover,
    nav a.active{
      color:var(--primary);
      background:var(--gray-50);
    }

    .dropdown{position:relative;}
    .dropdown-toggle{cursor:pointer;}
    .dropdown-toggle::after{
      content:'▾';
      font-size:16px;
      transition:transform .3s;
    }
    .dropdown:hover .dropdown-toggle::after{
      transform:rotate(180deg);
    }
    .dropdown-menu{
      position:absolute;
      top:100%;
      left:0;
      min-width:200px;
      background:var(--white);
      border:1px solid var(--gray-200);
      border-radius:12px;
      box-shadow:var(--shadow-md);
      opacity:0;
      visibility:hidden;
      transform:translateY(-10px);
      transition:all .3s;
      margin-top:8px;
      overflow:hidden;
    }
    .dropdown:hover .dropdown-menu{
      opacity:1;
      visibility:visible;
      transform:translateY(0);
    }
    .dropdown-menu a{
      display:block;
      padding:12px 20px;
      font-size:16px;
      color:var(--gray-700);
      border-bottom:1px solid var(--gray-100);
    }
    .dropdown-menu a:last-child{border-bottom:none;}
    .dropdown-menu a:hover{
      background:var(--gray-50);
      color:var(--primary);
    }

    .nav-cta{
      padding:10px 24px;
      border-radius:10px;
      font-weight:700;
      font-size:17px;
      background:var(--primary);
      color:var(--white);
      transition:all .3s;
    }
    .nav-cta:hover{
      background:var(--primary-dark);
      transform:translateY(-2px);
      box-shadow:var(--shadow-md);
    }

    .hamburger{
      display:none;
      width:40px;
      height:40px;
      background:var(--gray-100);
      border:none;
      border-radius:8px;
      cursor:pointer;
      color:var(--gray-900);
      font-size:22px;
    }

    @media (max-width: 768px){
      .container{padding:0 22px}
      .right-nav{display:none}
      .hamburger{display:flex;align-items:center;justify-content:center}
    }
  </style>
</head>
<body>
  <header id="header">
    <div class="container nav">
      <a href="index.php" class="brand">
        <div class="logo">🫀</div>
        <span>สมาคมวิศวกรรมชีวการแพทย์ไทย</span>
      </a>

      <div class="right-nav">
        <nav>
          <ul>
            <li><a href="index.php">หน้าหลัก</a></li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle">เกี่ยวกับเรา</a>
              <div class="dropdown-menu">
                <a href="about_us.php">ประวัติสมาคม</a>
                <a href="committee.php">คณะกรรมการ</a>
              </div>
            </li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle">ประชาสัมพันธ์และกิจกรรม</a>
              <div class="dropdown-menu">
                <a href="news.php">ข่าวสาร</a>
                <a href="activities.php">กิจกรรม</a>
              </div>
            </li>
          </ul>
        </nav>
        <a href="contact_us.php" class="nav-cta">ติดต่อเรา</a>
      </div>

      <button class="hamburger">☰</button>
    </div>
  </header>

  <script>
    // Header scroll effect
    const header = document.getElementById('header');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });

    // Active nav link
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('nav a');

    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (window.scrollY >= sectionTop - 150) {
          current = section.getAttribute('id');
        }
      });

      navLinks.forEach(link => {
        link.classList.remove('active');
        const href = link.getAttribute('href');
        if (href && href.includes('#' + current)) {
          link.classList.add('active');
        }
      });
    });

    // Smooth scroll
    document.querySelectorAll('a[href*="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (!href || href === '#') {
          e.preventDefault();
          return;
        }

        const hashIndex = href.indexOf('#');
        if (hashIndex === -1) return;

        const targetId = href.substring(hashIndex + 1);
        const target = document.getElementById(targetId);

        if (target) {
          e.preventDefault();
          const offsetTop = target.offsetTop - 80;
          window.scrollTo({
            top: offsetTop,
            behavior: 'smooth'
          });
        }
      });
    });
  </script>
</body>
</html>
