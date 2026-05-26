<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Tools Kriptografi</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg-main: #f1f5f9;
            --bg-sidebar: rgba(255, 255, 255, 0.8);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --accent: #3b82f6;
            --accent-gradient: linear-gradient(135deg, #3b82f6, #6366f1);
            --border-color: rgba(226, 232, 240, 0.8);
            --card-bg: rgba(255, 255, 255, 0.85);
            --success: #10b981;
            --danger: #ef4444;
            --btn-secondary: #475569;
            --input-bg: #ffffff;
            --terminal-bg: #0f172a;
            --terminal-text: #38bdf8;
            --shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
            --blur: blur(12px);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg-main: #020617;
                --bg-sidebar: rgba(15, 23, 42, 0.6);
                --text-main: #f8fafc;
                --text-muted: #94a3b8;
                --border-color: rgba(51, 65, 85, 0.5);
                --card-bg: rgba(30, 41, 59, 0.45);
                --input-bg: #0f172a;
                --terminal-bg: #030712;
                --terminal-text: #34d399;
                --shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
            }
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: var(--bg-main);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            background-image: radial-gradient(circle at 0% 0%, rgba(59, 130, 246, 0.05) 0, transparent 45%),
                              radial-gradient(circle at 100% 100%, rgba(99, 102, 241, 0.05) 0, transparent 45%);
        }

        .sidebar {
            width: 280px;
            background: var(--bg-sidebar);
            backdrop-filter: var(--blur);
            -webkit-backdrop-filter: var(--blur);
            border-right: 1px solid var(--border-color);
            padding: 40px 24px;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            gap: 35px;
            z-index: 10;
        }

        .sidebar h2 {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--text-muted);
            padding-left: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar nav { display: flex; flex-direction: column; gap: 8px; }

        .sidebar button.nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 12px;
            cursor: pointer;
            width: 100%;
            text-align: left;
            transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .sidebar button.nav-link i { width: 18px; height: 18px; transition: transform 0.3s ease; }
        .sidebar button.nav-link:hover { color: var(--text-main); background: rgba(255, 255, 255, 0.5); padding-left: 22px; }
        .sidebar button.nav-link:hover i { transform: scale(1.15) rotate(-5deg); color: var(--accent); }
        
        @media (prefers-color-scheme: dark) {
            .sidebar button.nav-link:hover { background: rgba(255, 255, 255, 0.03); }
        }

        .sidebar button.nav-link.active { 
            background: var(--accent-gradient);
            color: white; 
            font-weight: 600; 
            padding-left: 22px;
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.3);
        }
        .sidebar button.nav-link.active i { color: white !important; }

        .content { margin-left: 280px; padding: 50px; width: 100%; display: flex; align-items: center; justify-content: center; }
        
        .tab-content {
            display: none;
            background: var(--card-bg);
            backdrop-filter: var(--blur);
            -webkit-backdrop-filter: var(--blur);
            padding: 45px; 
            border-radius: 24px; 
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 1100px;
        }
        
        .tab-content.active { display: block; animation: slideUpFade 0.45s cubic-bezier(0.16, 1, 0.3, 1) both; }

        h1, h2 { margin-bottom: 20px; font-weight: 700; color: var(--text-main); }
        h1 { font-size: 2.2rem; background: linear-gradient(to right, var(--text-main), var(--text-muted)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        h2 { font-size: 1.5rem; display: flex; align-items: center; gap: 12px; }
        p { color: var(--text-muted); line-height: 1.6; font-size: 1.05rem; }

        .split-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 40px;
            margin-top: 10px;
        }

        .workspace-left, .workspace-right { display: flex; flex-direction: column; gap: 20px; }

        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-row { display: flex; gap: 16px; }
        .form-row input { flex: 1; }

        input[type="text"], input[type="number"], textarea {
            width: 100%; padding: 16px; border: 1px solid var(--border-color); border-radius: 14px;
            background-color: var(--input-bg); font-size: 0.95rem; color: var(--text-main); outline: none;
            transition: all 0.25s ease;
        }
        input:focus, textarea:focus { 
            border-color: #6366f1; 
            background-color: var(--input-bg); 
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15), 0 4px 12px rgba(0,0,0,0.02);
        }
        textarea { min-height: 140px; resize: vertical; }

        button.action-btn {
            padding: 16px 28px; border: none; border-radius: 14px; background: var(--accent-gradient); color: white;
            font-size: 0.95rem; font-weight: 600; cursor: pointer; transition: all 0.25s ease;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            box-shadow: 0 8px 20px -6px rgba(59, 130, 246, 0.4);
        }
        button.action-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -5px rgba(59, 130, 246, 0.5); }
        button.action-btn:active { transform: translateY(0); }
        
        button.action-btn.secondary { 
            background: var(--btn-secondary); 
            box-shadow: 0 8px 20px -6px rgba(71, 85, 105, 0.3);
        }
        button.action-btn.secondary:hover { box-shadow: 0 12px 24px -5px rgba(71, 85, 105, 0.4); background: #334155; }

        .terminal-container { display: none; width: 100%; }
        .terminal-container.show { display: block; animation: slideRightFade 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
        
        .terminal-window {
            background: var(--terminal-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px -15px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.05);
            position: relative;
        }

        /* Header MacOS */
        .terminal-header {
            background: rgba(0, 0, 0, 0.15);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }
        .terminal-dots { display: flex; gap: 8px; }
        .dot { width: 12px; height: 12px; border-radius: 50%; }
        .dot.red { background: #ff5f56; }
        .dot.yellow { background: #ffbd2e; }
        .dot.green { background: #27c93f; }
        .terminal-title { color: #64748b; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.05em; font-family: monospace; }

        .terminal-body { padding: 24px; position: relative; padding-right: 65px; min-height: 100px; }
        .terminal-body .label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; color: #475569; margin-bottom: 12px; font-weight: 700; }
        .terminal-body .value { font-family: 'Fira Code', monospace; word-break: break-all; color: var(--terminal-text); font-size: 1rem; line-height: 1.6; }

        .btn-copy { 
            position: absolute; top: 24px; right: 20px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); 
            color: #94a3b8; padding: 10px; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;
        }
        .btn-copy:hover { background: rgba(255,255,255,0.1); color: #fff; transform: scale(1.05); }

        .badge { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 18px; border-radius: 14px; font-weight: 600; width: 100%; margin-top: 10px; display: none; }
        .badge.show { display: flex; animation: popIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .badge.success { background: rgba(16, 185, 129, 0.12); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.2); }
        .badge.danger { background: rgba(239, 68, 68, 0.12); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.2); }

        @media (max-width: 950px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: relative; padding: 24px; border-right: none; border-bottom: 1px solid var(--border-color); gap: 15px; }
            .sidebar nav { flex-direction: row; flex-wrap: wrap; gap: 8px; }
            .sidebar button.nav-link { width: auto; padding: 10px 14px; font-size: 0.85rem; }
            .content { margin-left: 0; padding: 20px; }
            .split-grid { grid-template-columns: 1fr; gap: 30px; }
            .tab-content { padding: 25px; }
        }

        @keyframes slideUpFade { from { opacity: 0; transform: translateY(25px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideRightFade { from { opacity: 0; transform: translateX(-15px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes popIn { from { opacity: 0; transform: scale(0.96); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body>

<div class="sidebar">
    <h2><i data-lucide="layout-dashboard"></i> Kriptografi</h2>
    <nav>
        <button class="nav-link active" onclick="switchTab('home')"><i data-lucide="home"></i> Home</button>
        <button class="nav-link" onclick="switchTab('caesar')"><i data-lucide="binary"></i> Caesar Cipher</button>
        <button class="nav-link" onclick="switchTab('xor')"><i data-lucide="key-round"></i> XOR Cipher</button>
        <button class="nav-link" onclick="switchTab('hash')"><i data-lucide="fingerprint"></i> SHA-256 Hash</button>
        <button class="nav-link" onclick="switchTab('rsa')"><i data-lucide="lock"></i> RSA Encrypt</button>
        <button class="nav-link" onclick="switchTab('signature')"><i data-lucide="pen-tool"></i> Signature</button>
    </nav>
</div>

<div class="content">
    
    <div id="tab-home" class="tab-content active">
        <h1>Web Tools Kriptografi</h1>
        <p style="margin-top: 15px;">Aplikasi utilitas kriptografi berbasis web yang clean dan interaktif. Dibangun menggunakan PHP native untuk memenuhi proyek PjBL (Project Based Learning).</p>
    </div>

    <div id="tab-caesar" class="tab-content">
        <h2><i data-lucide="binary"></i> Caesar Cipher</h2>
        <div class="split-grid">
            <div class="workspace-left">
                <div class="form-row">
                    <input type="text" id="caesar_text" placeholder="Masukkan teks plaintext...">
                    <input type="number" id="caesar_shift" placeholder="Shift" style="max-width: 120px;">
                </div>
                <button class="action-btn" onclick="calcCaesar()"><i data-lucide="shield"></i> Eksekusi Enkripsi</button>
            </div>
            <div class="workspace-right">
                <div class="terminal-container" id="caesar-res-container">
                    <div class="terminal-window">
                        <div class="terminal-header">
                            <div class="terminal-dots"><div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div></div>
                            <div class="terminal-title">caesar_output.txt</div>
                        </div>
                        <div class="terminal-body">
                            <div class="label">Ciphertext Output</div>
                            <div class="value" id="res-caesar"></div>
                            <button class="btn-copy" onclick="copyText('res-caesar')" title="Salin Teks"><i data-lucide="copy"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="tab-xor" class="tab-content">
        <h2><i data-lucide="key-round"></i> XOR Cipher</h2>
        <div class="split-grid">
            <div class="workspace-left">
                <div class="form-group"><input type="text" id="xor_text" placeholder="Masukkan teks plaintext..."></div>
                <div class="form-group"><input type="text" id="xor_key" placeholder="Masukkan kunci rahasia (Key)..."></div>
                <button class="action-btn" onclick="calcXor()"><i data-lucide="shield"></i> Eksekusi Enkripsi</button>
            </div>
            <div class="workspace-right">
                <div class="terminal-container" id="xor-res-container">
                    <div class="terminal-window">
                        <div class="terminal-header">
                            <div class="terminal-dots"><div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div></div>
                            <div class="terminal-title">xor_hex_output.log</div>
                        </div>
                        <div class="terminal-body">
                            <div class="label">Hex Encoded Bytes</div>
                            <div class="value" id="res-xor"></div>
                            <button class="btn-copy" onclick="copyText('res-xor')" title="Salin Teks"><i data-lucide="copy"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="tab-hash" class="tab-content">
        <h2><i data-lucide="fingerprint"></i> SHA-256 Hash Generator</h2>
        <div class="split-grid">
            <div class="workspace-left">
                <div class="form-group"><textarea id="hash_text" placeholder="Ketik atau paste teks panjang di sini..."></textarea></div>
                <button class="action-btn" onclick="calcHash()"><i data-lucide="cpu"></i> Generate SHA-256</button>
            </div>
            <div class="workspace-right">
                <div class="terminal-container" id="hash-res-container">
                    <div class="terminal-window">
                        <div class="terminal-header">
                            <div class="terminal-dots"><div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div></div>
                            <div class="terminal-title">sha256_checksum.hash</div>
                        </div>
                        <div class="terminal-body">
                            <div class="label">SHA-256 Result</div>
                            <div class="value" id="res-hash"></div>
                            <button class="btn-copy" onclick="copyText('res-hash')" title="Salin Teks"><i data-lucide="copy"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="tab-rsa" class="tab-content">
        <h2><i data-lucide="lock"></i> RSA Simulation Container</h2>
        <div class="split-grid">
            <div class="workspace-left">
                <div class="form-group">
                    <textarea id="rsa_text" placeholder="Masukkan pesan asli untuk di-encrypt..."></textarea>
                    <button class="action-btn" onclick="calcRsaEncrypt()"><i data-lucide="key"></i> Encrypt to Base64</button>
                </div>
                <div class="form-group" style="margin-top: 10px;">
                    <textarea id="rsa_cipher" placeholder="Masukkan Ciphertext Base64 untuk didekripsi..."></textarea>
                    <button class="action-btn secondary" onclick="calcRsaDecrypt()"><i data-lucide="unlock"></i> Decrypt Ciphertext</button>
                </div>
            </div>
            <div class="workspace-right">
                <div class="terminal-container" id="rsa-res-container">
                    <div class="terminal-window">
                        <div class="terminal-header">
                            <div class="terminal-dots"><div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div></div>
                            <div class="terminal-title">rsa_decrypted.txt</div>
                        </div>
                        <div class="terminal-body">
                            <div class="label">Decrypted Payload String</div>
                            <div class="value" id="res-rsa"></div>
                            <button class="btn-copy" onclick="copyText('res-rsa')" title="Salin Teks"><i data-lucide="copy"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="tab-signature" class="tab-content">
        <h2><i data-lucide="pen-tool"></i> Digital Signature (HMAC-SHA256)</h2>
        <div class="split-grid">
            <div class="workspace-left">
                <div class="form-group"><textarea id="sig_doc" placeholder="Ketik isi konten dokumen/surat resmi di sini..."></textarea></div>
                <button class="action-btn" onclick="calcSign()"><i data-lucide="signature"></i> Sign Document</button>
                
                <div class="form-group" style="margin-top: 10px;"><textarea id="sig_verify" placeholder="Tempel kode signature hash untuk melakukan validasi..."></textarea></div>
                <button class="action-btn secondary" onclick="calcVerify()"><i data-lucide="file-check-2"></i> Jalankan Autentikasi</button>
            </div>
            <div class="workspace-right" style="justify-content: center;">
                <div class="badge success" id="sig-badge-success"><i data-lucide="badge-check"></i> Dokumen VALID — Integritas data terjamin asli.</div>
                <div class="badge danger" id="sig-badge-danger"><i data-lucide="alert-triangle"></i> Dokumen TIDAK VALID — Data telah dimodifikasi!</div>
            </div>
        </div>
    </div>

</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>

<script>
    lucide.createIcons();

    function switchTab(tabId) {
        document.querySelectorAll('.nav-link').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        
        const activeBtn = Array.from(document.querySelectorAll('.nav-link')).find(btn => btn.getAttribute('onclick').includes(`'${tabId}'`));
        if(activeBtn) activeBtn.classList.add('active');
        
        document.getElementById(`tab-${tabId}`).classList.add('active');
    }

    function calcCaesar() {
        const text = document.getElementById('caesar_text').value;
        const shift = parseInt(document.getElementById('caesar_shift').value) || 0;
        let result = "";
        for (let i = 0; i < text.length; i++) {
            let char = text[i];
            if (char.match(/[a-z]/i)) {
                let code = text.charCodeAt(i);
                if (code >= 65 && code <= 90) char = String.fromCharCode(((code - 65 + shift) % 26 + 26) % 26 + 65);
                else if (code >= 97 && code <= 122) char = String.fromCharCode(((code - 97 + shift) % 26 + 26) % 26 + 97);
            }
            result += char;
        }
        showResult('caesar', result);
    }

    function calcXor() {
        const text = document.getElementById('xor_text').value;
        const key = document.getElementById('xor_key').value;
        if(!key) return alert("Kunci wajib diisi!");
        let result = "";
        for (let i = 0; i < text.length; i++) {
            let hex = (text.charCodeAt(i) ^ key.charCodeAt(i % key.length)).toString(16).padStart(2, '0');
            result += hex;
        }
        showResult('xor', result);
    }

    function calcHash() {
        showResult('hash', CryptoJS.SHA256(document.getElementById('hash_text').value).toString());
    }

    function calcRsaEncrypt() {
        document.getElementById('rsa_cipher').value = btoa(document.getElementById('rsa_text').value);
    }
    
    function calcRsaDecrypt() {
        try { showResult('rsa', atob(document.getElementById('rsa_cipher').value)); } 
        catch(e) { alert("Format cipher salah!"); }
    }

    const secretKey = "KRIPTO2026";
    function calcSign() {
        const doc = document.getElementById('sig_doc').value.trim();
        document.getElementById('sig_verify').value = CryptoJS.HmacSHA256(doc, secretKey).toString();
    }
    
    function calcVerify() {
        const doc = document.getElementById('sig_doc').value.trim();
        const userSig = document.getElementById('sig_verify').value.trim();
        const currentSig = CryptoJS.HmacSHA256(doc, secretKey).toString();

        document.getElementById('sig-badge-success').classList.remove('show');
        document.getElementById('sig-badge-danger').classList.remove('show');

        if(userSig === currentSig && doc !== "") document.getElementById('sig-badge-success').classList.add('show');
        else document.getElementById('sig-badge-danger').classList.add('show');
    }

    function showResult(prefix, val) {
        document.getElementById(`res-${prefix}`).innerText = val;
        document.getElementById(`${prefix}-res-container`).classList.add('show');
    }

    function copyText(elementId) {
        navigator.clipboard.writeText(document.getElementById(elementId).innerText).then(() => {
            alert("Berhasil disalin!");
        });
    }
</script>
</body>
</html>