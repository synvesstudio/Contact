<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | Synves Studio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --bg-color: #090d16;
      --card-bg: rgba(255, 255, 255, 0.04);
      --input-bg: rgba(15, 23, 42, 0.6);
      --border-color: rgba(255, 255, 255, 0.1);
      --accent-web: #38bdf8;
      --accent-wa: #25d366;
      --accent-mail: #a78bfa;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    body {
      background-color: var(--bg-color);
      background-image: 
        radial-gradient(circle at 15% 15%, rgba(56, 189, 248, 0.12) 0%, transparent 45%),
        radial-gradient(circle at 85% 85%, rgba(167, 139, 250, 0.12) 0%, transparent 45%);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Navbar */
    header {
      width: 100%;
      border-bottom: 1px solid var(--border-color);
      background: rgba(9, 13, 22, 0.8);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .nav-container {
      max-width: 1040px;
      margin: 0 auto;
      padding: 16px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: var(--text-main);
    }

    .brand img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #ffffff;
      object-fit: contain;
      padding: 5px;
      border: 2px solid rgba(56, 189, 248, 0.4);
    }

    .brand-title {
      font-weight: 700;
      font-size: 18px;
      letter-spacing: 0.3px;
    }

    .brand-title span {
      display: block;
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 3px;
      color: var(--accent-web);
      text-transform: uppercase;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 500;
      color: var(--text-muted);
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 10px;
      border: 1px solid var(--border-color);
      background: var(--card-bg);
      transition: all 0.2s ease;
    }

    .back-btn:hover {
      color: var(--text-main);
      border-color: var(--accent-web);
    }

    /* Main Content */
    main {
      flex: 1;
      width: 100%;
      max-width: 1040px;
      margin: 0 auto;
      padding: 56px 24px;
      animation: fadeIn 0.7s ease-out;
    }

    .page-header {
      text-align: center;
      max-width: 580px;
      margin: 0 auto 48px;
    }

    .badge {
      display: inline-block;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--accent-web);
      background: rgba(56, 189, 248, 0.12);
      border: 1px solid rgba(56, 189, 248, 0.3);
      padding: 6px 14px;
      border-radius: 99px;
      margin-bottom: 14px;
    }

    .page-header h1 {
      font-size: 34px;
      font-weight: 700;
      margin-bottom: 12px;
      line-height: 1.2;
    }

    .page-header p {
      font-size: 15px;
      color: var(--text-muted);
      line-height: 1.6;
    }

    /* Grid 2 Kolom */
    .contact-grid {
      display: grid;
      grid-template-columns: 1fr 1.25fr;
      gap: 28px;
      align-items: start;
    }

    /* Kolom Kiri: Info Kontak */
    .info-column {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .info-card {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 20px;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 18px;
      text-decoration: none;
      color: var(--text-main);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      transition: all 0.25s ease;
    }

    .info-card:hover {
      transform: translateY(-3px);
    }

    .info-card.wa:hover {
      border-color: var(--accent-wa);
      background: rgba(37, 211, 102, 0.08);
      box-shadow: 0 10px 25px -5px rgba(37, 211, 102, 0.2);
    }
    .info-card.wa .icon-box { color: var(--accent-wa); }

    .info-card.mail:hover {
      border-color: var(--accent-mail);
      background: rgba(167, 139, 250, 0.08);
      box-shadow: 0 10px 25px -5px rgba(167, 139, 250, 0.2);
    }
    .info-card.mail .icon-box { color: var(--accent-mail); }

    .info-card.web:hover {
      border-color: var(--accent-web);
      background: rgba(56, 189, 248, 0.08);
      box-shadow: 0 10px 25px -5px rgba(56, 189, 248, 0.2);
    }
    .info-card.web .icon-box { color: var(--accent-web); }

    .icon-box {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.06);
      display: flex;
      justify-content: center;
      align-items: center;
      flex-shrink: 0;
    }

    .info-text span {
      display: block;
      font-size: 12px;
      color: var(--text-muted);
      margin-bottom: 3px;
    }

    .info-text strong {
      font-size: 15px;
      font-weight: 600;
    }

    .hours-box {
      padding: 20px;
      border-radius: 18px;
      background: linear-gradient(135deg, rgba(56, 189, 248, 0.08), rgba(129, 140, 248, 0.08));
      border: 1px solid rgba(56, 189, 248, 0.25);
      font-size: 13px;
      color: var(--text-muted);
      line-height: 1.6;
    }

    .hours-box strong {
      display: block;
      color: var(--text-main);
      font-size: 14px;
      margin-bottom: 4px;
    }

    /* Kolom Kanan: Form Kontak */
    .form-card {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 22px;
      padding: 32px;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
    }

    .form-card h2 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 6px;
    }

    .form-card > p {
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 24px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      color: var(--text-main);
      margin-bottom: 8px;
    }

    .form-control {
      width: 100%;
      padding: 13px 16px;
      border-radius: 12px;
      background: var(--input-bg);
      border: 1px solid var(--border-color);
      color: var(--text-main);
      font-size: 14px;
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control::placeholder {
      color: #64748b;
    }

    .form-control:focus {
      border-color: var(--accent-web);
      box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
    }

    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }

    .submit-btn {
      width: 100%;
      padding: 14px 20px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, #38bdf8, #818cf8);
      color: #090d16;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px -5px rgba(56, 189, 248, 0.45);
    }

    footer {
      text-align: center;
      padding: 28px 20px;
      font-size: 12px;
      color: var(--text-muted);
      border-top: 1px solid var(--border-color);
      opacity: 0.8;
    }

    /* Responsif Mobile */
    @media (max-width: 768px) {
      .contact-grid {
        grid-template-columns: 1fr;
      }
      .page-header h1 {
        font-size: 28px;
      }
      .form-card {
        padding: 24px 20px;
      }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <!-- Header / Navigasi -->
  <header>
    <div class="nav-container">
      <a href="https://synves.site" class="brand">
        <img src="SAVE_20261117_112821.jpg" alt="Synves Studio Logo">
        <div class="brand-title">
          Synves
          <span>Studio</span>
        </div>
      </a>

      <a href="https://synves.site" class="back-btn">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Kembali ke Beranda
      </a>
    </div>
  </header>

  <!-- Konten Utama -->
  <main>
    <div class="page-header">
      <div class="badge">Get In Touch</div>
      <h1>Hubungi Synves Studio</h1>
      <p>Punya ide proyek, pertanyaan layanan, atau ingin berkolaborasi? Pilih saluran kontak langsung atau kirim pesan melalui formulir di bawah ini.</p>
    </div>

    <div class="contact-grid">
      
      <!-- Kolom Kiri: Saluran Kontak Langsung -->
      <div class="info-column">
        
        <a href="https://wa.me/6282246861747?text=Halo%20Synves%20Studio,%20saya%20ingin%20berdiskusi" target="_blank" rel="noopener noreferrer" class="info-card wa">
          <div class="icon-box">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
            </svg>
          </div>
          <div class="info-text">
            <span>WhatsApp (Respon Cepat)</span>
            <strong>+62 822-4686-1747</strong>
          </div>
        </a>

        <a href="mailto:synves.studio@gmail.com?subject=Pertanyaan%20-%20Synves%20Studio" class="info-card mail">
          <div class="icon-box">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
          </div>
          <div class="info-text">
            <span>Email Resmi</span>
            <strong>synves.studio@gmail.com</strong>
          </div>
        </a>

        <a href="https://synves.site" target="_blank" rel="noopener noreferrer" class="info-card web">
          <div class="icon-box">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="2" y1="12" x2="22" y2="12"></line>
              <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
            </svg>
          </div>
          <div class="info-text">
            <span>Website Utama</span>
            <strong>synves.site</strong>
          </div>
        </a>

        <div class="hours-box">
          <strong>Jam Operasional</strong>
          Senin – Sabtu: 09.00 – 18.00 WIB<br>
          Pesan di luar jam kerja akan dibalas pada hari kerja berikutnya.
        </div>

      </div>

      <!-- Kolom Kanan: Formulir Pesan -->
      <div class="form-card">
        <h2>Kirim Pesan Langsung</h2>
        <p>Isi detail di bawah ini untuk memulai percakapan dengan tim kami.</p>

        <form action="mailto:synves.studio@gmail.com" method="post" enctype="text/plain">
          <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="Nama" class="form-control" placeholder="Masukkan nama Anda" required>
          </div>

          <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="Email" class="form-control" placeholder="nama@email.com" required>
          </div>

          <div class="form-group">
            <label for="subject">Topik / Keperluan</label>
            <select id="subject" name="Topik" class="form-control">
              <option value="Konsultasi Proyek">Konsultasi Proyek</option>
              <option value="Kerja Sama / Kolaborasi">Kerja Sama / Kolaborasi</option>
              <option value="Pertanyaan Layanan">Pertanyaan Layanan</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>

          <div class="form-group">
            <label for="message">Detail Pesan</label>
            <textarea id="message" name="Pesan" class="form-control" placeholder="Ceritakan kebutuhan atau pertanyaan Anda..." required></textarea>
          </div>

          <button type="submit" class="submit-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            Kirim Pesan
          </button>
        </form>
      </div>

    </div>
  </main>

  <footer>
    &copy; 2026 Synves Studio. All rights reserved.
  </footer>

</body>
</html>
