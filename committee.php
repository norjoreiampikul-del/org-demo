<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>คณะกรรมการ — สมาคมชีวการแพทย์ไทย</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    :root{
      --primary:#0ea5e9;--secondary:#22d3ee;--accent:#22c55e;
      --white:#fff;--gray-50:#f9fafb;--gray-100:#f3f4f6;--gray-200:#e5e7eb;
      --gray-700:#374151;--gray-900:#0f172a;--text-light:#6b7280;
      --radius-sm:10px;--radius-md:14px;--radius-lg:16px;--radius-xl:22px;
      --shadow-lg:0 10px 24px rgba(2,8,23,.08);--shadow-xl:0 18px 40px rgba(2,8,23,.12);
      --transition:.25s ease;--container-max:1200px;--spacing-md:24px;
      --container:1800px;
    }
    *{box-sizing:border-box;margin:0;padding:0}
    body{
      font-family:'Kanit',system-ui,-apple-system,'Segoe UI',sans-serif;
      line-height:1.6;
      color:var(--gray-900);
      background:var(--white);
      overflow-x:hidden
    }

    .container{
      max-width:var(--container-max);
      margin:0 auto;
      padding:0 var(--spacing-md)
    }

    .page-hero{
      padding:140px 0 80px;
      background:linear-gradient(180deg,var(--gray-50) 0%,var(--white) 100%);
      text-align:center
    }

    .page-hero h1{
      font-size:clamp(2.2rem,5vw,4rem);
      font-weight:800;
      letter-spacing:-.02em
    }

    .gradient-text{
      background:linear-gradient(135deg,var(--primary),var(--secondary));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text
    }
    .page-hero p{
      color:var(--text-light);
      margin-top:10px
    }

    .members-section{
      padding:0 0 100px
    }
    .members-grid{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(min(100%,280px),1fr));
      gap:28px}

    .member-card{
      background:var(--white);border:2px solid var(--gray-200);
      border-radius:var(--radius-lg);
      overflow:hidden;
      transition:var(--transition);
      cursor:pointer;box-shadow:var(--shadow-lg)
    }
    .member-card:hover{
      border-color:var(--primary);
      transform:translateY(-8px);
      box-shadow:var(--shadow-xl)
    }

    .member-avatar{
      width:100%;aspect-ratio:1;
      position:relative;
      overflow:hidden;
      background:var(--gray-100)
    }
    .member-avatar img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block
    }

    .member-info{
      padding:20px
    }
    .member-badge{
      display:inline-block;
      padding:4px 10px;
      background:var(--accent);
      color:#fff;
      border-radius:999px;
      font-size:.75rem;
      font-weight:700;
      letter-spacing:.04em;
      margin-bottom:10px}
    .member-name{
      font-size:1.25rem;
      font-weight:800;
      margin-bottom:6px
    }
    .member-title{
      font-size:.95rem;
      color:var(--text-light);
      font-weight:700
    }

    .modal{
      display:none;
      position:fixed;
      inset:0;background:rgba(0,0,0,.7);
      backdrop-filter:blur(6px);
      z-index:1000;
      padding:20px
    }
    .modal.active{
      display:flex;
      align-items:center;
      justify-content:center
    }
    .modal-content{
      background:#fff;
      border-radius:var(--radius-xl);
      max-width:720px;
      width:100%;
      overflow:hidden;
      position:relative
    }
    .modal-close{
      position:absolute;
      top:14px;
      right:14px;
      width:40px;
      height:40px;
      border:0;
      border-radius:50%;
      background:var(--gray-100);
      font-size:1.4rem;
      cursor:pointer
    }
    .modal-header{
      padding:34px;
      text-align:center;
      border-bottom:2px solid var(--gray-100)
    }
    .modal-avatar{
      width:140px;
      height:140px;
      border-radius:50%;
      overflow:hidden;
      margin:0 auto 16px;
      background:var(--gray-100)
    }
    .modal-avatar img{
      width:100%;
      height:100%;
      object-fit:cover
    }
    .modal-body{
      padding:26px
    }
    .sr-only{
      position:absolute;
      width:1px;
      height:1px;
      margin:-1px;
      overflow:hidden;
      clip:rect(0,0,0,0);
      white-space:nowrap;border:0
    }

    @media (max-width:768px){
      .page-hero{padding:110px 0 70px}
      .modal-content{border-radius:var(--radius-md)}
      .modal-header,.modal-body{padding:22px}
      .modal-avatar{width:110px;height:110px}
    }
    @media print{.modal{display:none}}
  </style>
</head>
<body>
  <?php /* ถ้ามี header.php ให้คงไว้ */ include 'header.php'; ?>

  <main id="main-content">
    <section class="page-hero" aria-labelledby="hero-heading">
      <div class="container">
        <h1 id="hero-heading"><span class="gradient-text">สมาชิกองค์กร</span></h1>
        <p>คณะกรรมการและที่ปรึกษา</p>
      </div>
    </section>

    <section class="members-section">
      <div class="container">
        <div class="members-grid" id="membersGrid"></div>
        <div class="empty-state sr-only" id="emptyState">ไม่พบข้อมูล</div>
      </div>
    </section>
  </main>

  <!-- Modal -->
  <div class="modal" id="memberModal" role="dialog" aria-labelledby="modalTitle" aria-modal="true">
    <div class="modal-content">
      <button class="modal-close" aria-label="ปิด" onclick="closeModal()">×</button>
      <div class="modal-header">
        <div class="modal-avatar" id="modalAvatar"></div>
        <div>
          <span class="member-badge" id="modalBadge"></span>
          <h2 class="member-name" id="modalTitle"></h2>
          <p class="member-title" id="modalPosition"></p>
        </div>
      </div>
      <div class="modal-body" id="modalBody">
        <!-- ไม่มีรายละเอียดอื่น ตามคำขอ -->
      </div>
    </div>
  </div>

  <?php include 'footer.php'; ?>

  <script>
  const membersData = [
    { id: 1,  name: "นายสมเกียรติ วัฒนศิริชัยกุล", position: "นายกสมาคม", role: "president", avatarUrl: "assets/members/01.jpg" },
    { id: 2,  name: "นายชูชาติ ปิ่นทวีรุจน์", position: "อุปนายกสมาคม คนที่ 1", role: "committee", avatarUrl: "assets/members/02.jpg" },
    { id: 3,  name: "นายบวรชัย ทองเนิน", position: "อุปนายกสมาคม คนที่ 2", role: "committee", avatarUrl: "assets/members/03.jpg" },
    { id: 4,  name: "นายภรังค์พัสส์ เสมวรรณ์", position: "อุปนายกสมาคม คนที่ 3", role: "committee", avatarUrl: "assets/members/04.jpg" },
    { id: 5,  name: "นายชาญไทย ไทยนิยม", position: "เลขาธิการสมาคม", role: "committee", avatarUrl: "assets/members/05.jpg" },
    { id: 6,  name: "นางสาวปิยมพร วงศ์ทรัพย์กุล", position: "เหรัญญิก", role: "committee", avatarUrl: "assets/members/06.jpg" },
    { id: 7,  name: "นายสัจจัดศักดิ์ เพ็ชร์ประสาน", position: "วิเทศสัมพันธ์", role: "committee", avatarUrl: "assets/members/07.jpg" },
    { id: 8,  name: "นายพิพัฒน์ ศักดิ์โสภา", position: "วิเทศสัมพันธ์", role: "committee", avatarUrl: "assets/members/08.jpg" },
    { id: 9,  name: "นายชัยวัฒน์ ฤกษ์ถิ่นแสนดี", position: "ประชาสัมพันธ์", role: "committee", avatarUrl: "assets/members/09.jpg" },
    { id: 10, name: "อดิศร ลีลาศิลป์ธรรม", position: "สาราณียกร", role: "committee", avatarUrl: "assets/members/10.jpg" },
    { id: 11, name: "นายณัฐวุฒิ เสือสังข์", position: "นายทะเบียน", role: "committee", avatarUrl: "assets/members/11.jpg" },
    { id: 12, name: "นายอาทิตย์ ดาวสว่าง", position: "กรรมการกลาง", role: "committee", avatarUrl: "assets/members/12.jpg" },
    { id: 13, name: "นายจุมพล ปิยะอนันตา", position: "กรรมการกลาง", role: "committee", avatarUrl: "assets/members/13.jpg" },
    { id: 14, name: "นางสาวไตรรัตน์ กมลพานทอง", position: "กรรมการกลาง", role: "committee", avatarUrl: "assets/members/14.jpg" },
    { id: 15, name: "นายอมรเทพ จันรสสมบัติ", position: "กรรมการกลาง", role: "committee", avatarUrl: "assets/members/15.jpg" },
    { id: 16, name: "นายบุญส่ง เจตจรูญ", position: "กรรมการกลาง", role: "committee", avatarUrl: "assets/members/16.jpg" },
    { id: 17, name: "นายพรหมา น้อยวงศ์", position: "ที่ปรึกษา", role: "advisor", avatarUrl: "assets/members/17.jpg" },
    { id: 18, name: "นางสาวกฤตมล จันศิริ", position: "ที่ปรึกษา", role: "advisor", avatarUrl: "assets/members/18.jpg" },
    { id: 19, name: "นางสาวไกฐมณี จันศิริ", position: "ที่ปรึกษา", role: "advisor", avatarUrl: "assets/members/19.jpg" }
];

    /* ====== ไม่ต้องแก้อะไรด้านล่างนี้ ====== */
    let currentFilter = 'all';
    let searchTerm = '';

    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', init) : init();

    function init(){
      renderMembers();
      setupEventListeners();
    }

    function badgeText(role){
      if(role === 'president') return 'ประธาน';
      if(role === 'advisor') return 'ที่ปรึกษา';
      if(role === 'committee') return 'คณะกรรมการ';
      return 'สมาชิก';
    }
    function badgeClass(role){
      if(role === 'advisor') return 'advisor';
      if(role === 'committee') return 'committee';
      return '';
    }

    function renderMembers(){
      const grid = document.getElementById('membersGrid');
      const emptyState = document.getElementById('emptyState');
      if(!grid) return;

      let filtered = membersData;
      if(currentFilter !== 'all') filtered = filtered.filter(m => m.role === currentFilter);
      if(searchTerm){
        const s = searchTerm.toLowerCase();
        filtered = filtered.filter(m => m.name.toLowerCase().includes(s) || m.position.toLowerCase().includes(s));
      }

      if(filtered.length === 0){
        grid.innerHTML = '';
        emptyState.classList.remove('sr-only');
        return;
      }
      emptyState.classList.add('sr-only');

      grid.innerHTML = filtered.map(m => `
        <article class="member-card" data-id="${m.id}">
          <div class="member-avatar">
            <img src="${m.avatarUrl || 'assets/members/placeholder.jpg'}" alt="${m.name}">
          </div>
          <div class="member-info">
            <span class="member-badge ${badgeClass(m.role)}">${badgeText(m.role)}</span>
            <h3 class="member-name">${m.name}</h3>
            <p class="member-title">${m.position}</p>
          </div>
        </article>
      `).join('');

      document.querySelectorAll('.member-card').forEach(card=>{
        card.addEventListener('click',()=>{
          const id = parseInt(card.dataset.id,10);
          openModal(id);
        });
      });
    }

    function setupEventListeners(){
      const modal = document.getElementById('memberModal');
      if(modal){
        modal.addEventListener('click',(e)=>{ if(e.target.id==='memberModal') closeModal(); });
      }
      document.addEventListener('keydown',(e)=>{ if(e.key==='Escape') closeModal(); });
    }

    function openModal(id){
      const m = membersData.find(x=>x.id===id);
      if(!m) return;
      document.getElementById('modalAvatar').innerHTML =
        `<img src="${m.avatarUrl || 'assets/members/placeholder.jpg'}" alt="${m.name}">`;
      const badge = document.getElementById('modalBadge');
      badge.textContent = badgeText(m.role);
      badge.className = `member-badge ${badgeClass(m.role)}`;
      document.getElementById('modalTitle').textContent = m.name;
      document.getElementById('modalPosition').textContent = m.position;
      document.getElementById('memberModal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }
    function closeModal(){
      const modal = document.getElementById('memberModal');
      if(modal){ modal.classList.remove('active'); document.body.style.overflow=''; }
    }
  </script>
</body>
</html>
